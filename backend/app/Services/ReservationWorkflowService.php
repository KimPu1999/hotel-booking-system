<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ReservationWorkflowService
{
    /**
     * Cancel a customer-owned reservation and release its reserved inventory.
     * Payment/refund policy is intentionally not inferred here; callers must
     * use the payment/refund workflow separately when a paid reservation is
     * cancelled.
     */
    public function cancelForCustomer(string $reservationId, string $customerId, ?string $reason = null): array
    {
        return DB::transaction(function () use ($reservationId, $customerId, $reason): array {
            $reservation = DB::table('reservations')
                ->where('id', $reservationId)
                ->where('customer_id', $customerId)
                ->lockForUpdate()
                ->first();

            if (!$reservation) {
                throw new RuntimeException('Reservation not found.');
            }

            if (!in_array($reservation->status, ['pending_payment', 'confirmed'], true)) {
                throw new RuntimeException('Reservation cannot be cancelled from its current state.');
            }

            $rooms = DB::table('reservation_rooms')
                ->where('reservation_id', $reservation->id)
                ->lockForUpdate()
                ->get(['room_type_id', 'room_quantity', 'check_in_date', 'check_out_date']);

            foreach ($rooms as $room) {
                $date = CarbonImmutable::parse($room->check_in_date);
                $checkout = CarbonImmutable::parse($room->check_out_date);
                while ($date->lessThan($checkout)) {
                    DB::table('room_type_daily_inventory')
                        ->where('room_type_id', $room->room_type_id)
                        ->whereDate('inventory_date', $date->toDateString())
                        ->update([
                            'reserved_quantity' => DB::raw('GREATEST(reserved_quantity - '.max(1, (int) $room->room_quantity).', 0)'),
                            'inventory_version' => DB::raw('inventory_version + 1'),
                            'updated_at' => now(),
                        ]);
                    $date = $date->addDay();
                }
            }

            DB::table('reservations')->where('id', $reservation->id)->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
                'version' => ((int) $reservation->version) + 1,
                'updated_at' => now(),
            ]);
            DB::table('reservation_status_histories')->insert([
                'id' => (string) str()->uuid(),
                'reservation_id' => $reservation->id,
                'previous_status' => $reservation->status,
                'new_status' => 'cancelled',
                'actor_type' => 'customer',
                'actor_id' => $customerId,
                'reason' => $reason,
                'source' => 'api',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return ['reservation_id' => $reservation->id, 'status' => 'cancelled'];
        });
    }
}
