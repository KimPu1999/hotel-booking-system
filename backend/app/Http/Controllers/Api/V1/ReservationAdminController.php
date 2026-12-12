<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Support\AdminAccess;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

final class ReservationAdminController extends Controller
{
    private function ok(string $message, mixed $data = [], mixed $meta = []): JsonResponse
    {
        return response()->json(['success' => true, 'message' => $message, 'data' => $data, 'meta' => $meta]);
    }

    private function query(Request $request)
    {
        $query = DB::table('reservations as r')
            ->leftJoin('hotels as h', 'h.id', '=', 'r.hotel_id')
            ->leftJoin('reservation_contacts as c', 'c.reservation_id', '=', 'r.id')
            ->whereNull('h.deleted_at')
            ->select(['r.*', 'h.name as hotel_name', 'h.slug as hotel_slug', 'c.first_name', 'c.last_name', 'c.email as guest_email', 'c.phone as guest_phone']);

        if (! AdminAccess::isPlatformAdmin($request->user())) {
            $query->whereIn('r.hotel_id', AdminAccess::hotels($request->user())->pluck('id'));
        }

        return $query;
    }

    public function index(Request $request): JsonResponse
    {
        $query = $this->query($request);
        if ($request->filled('search')) {
            $term = '%'.str_replace(['%', '_'], ['\\%', '\\_'], (string) $request->input('search')).'%';
            $query->where(function ($scope) use ($term): void {
                $scope->where('r.booking_reference', 'ilike', $term)
                    ->orWhere('c.first_name', 'ilike', $term)
                    ->orWhere('c.last_name', 'ilike', $term)
                    ->orWhere('c.email', 'ilike', $term);
            });
        }
        foreach (['status', 'payment_status', 'hotel_id'] as $filter) {
            if ($request->filled($filter)) $query->where('r.'.$filter, $request->input($filter));
        }
        if ($request->filled('check_in_from')) $query->whereDate('r.check_in_date', '>=', $request->input('check_in_from'));
        if ($request->filled('check_out_to')) $query->whereDate('r.check_out_date', '<=', $request->input('check_out_to'));

        return $this->ok('Reservations loaded', $query->latest('r.created_at')->paginate(min(max((int) $request->input('per_page', 25), 1), 100)));
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $reservation = $this->query($request)->where('r.id', $id)->first();
        abort_if(! $reservation, 404, 'Reservation not found.');

        return $this->ok('Reservation loaded', [
            'reservation' => $reservation,
            'rooms' => DB::table('reservation_rooms')->where('reservation_id', $id)->get(),
            'timeline' => DB::table('reservation_status_histories')->where('reservation_id', $id)->oldest()->get(),
            'payments' => DB::table('payment_transactions')->where('reservation_id', $id)->latest()->get(),
        ]);
    }

    public function confirm(Request $request, string $id): JsonResponse
    {
        $reservation = $this->query($request)->where('r.id', $id)->lockForUpdate()->first();
        abort_if(! $reservation, 404, 'Reservation not found.');
        abort_unless(in_array($reservation->status, ['pending_payment', 'pending_confirmation'], true), 409, 'Reservation is not awaiting confirmation.');
        abort_if($reservation->payment_status !== 'unpaid' && $reservation->payment_status !== 'paid', 409, 'Reservation payment state is invalid.');

        DB::transaction(function () use ($reservation, $request): void {
            DB::table('reservations')->where('id', $reservation->id)->update(['status' => 'confirmed', 'confirmed_at' => now(), 'version' => $reservation->version + 1, 'updated_at' => now()]);
            DB::table('reservation_status_histories')->insert(['id' => (string) Str::uuid(), 'reservation_id' => $reservation->id, 'previous_status' => $reservation->status, 'new_status' => 'confirmed', 'actor_type' => 'administrator', 'actor_id' => $request->user()->id, 'source' => 'admin', 'created_at' => now(), 'updated_at' => now()]);
            DB::table('audit_logs')->insert(['id' => (string) Str::uuid(), 'actor_id' => $request->user()->id, 'organization_id' => $reservation->organization_id, 'hotel_id' => $reservation->hotel_id, 'action' => 'reservation.confirmed', 'resource_type' => 'reservation', 'resource_id' => $reservation->id, 'metadata' => json_encode(['booking_reference' => $reservation->booking_reference]), 'created_at' => now(), 'updated_at' => now()]);
        });

        return $this->ok('Reservation confirmed', ['reservation_id' => $reservation->id, 'status' => 'confirmed']);
    }

    public function reject(Request $request, string $id): JsonResponse
    {
        $data = $request->validate(['reason' => ['required', 'string', 'max:1000']]);
        $reservation = $this->query($request)->where('r.id', $id)->lockForUpdate()->first();
        abort_if(! $reservation, 404, 'Reservation not found.');
        abort_unless(in_array($reservation->status, ['pending_payment', 'pending_confirmation'], true), 409, 'Reservation cannot be rejected in its current state.');

        DB::transaction(function () use ($reservation, $request, $data): void {
            $rooms = DB::table('reservation_rooms')->where('reservation_id', $reservation->id)->get();
            foreach ($rooms as $room) {
                $date = \Carbon\CarbonImmutable::parse($room->check_in_date);
                $end = \Carbon\CarbonImmutable::parse($room->check_out_date);
                while ($date->lt($end)) {
                    $row = DB::table('room_type_daily_inventory')->where('room_type_id', $room->room_type_id)->whereDate('inventory_date', $date->toDateString())->lockForUpdate()->first();
                    if ($row) DB::table('room_type_daily_inventory')->where('id', $row->id)->update(['reserved_quantity' => max(0, $row->reserved_quantity - $room->room_quantity), 'inventory_version' => $row->inventory_version + 1, 'updated_at' => now()]);
                    $date = $date->addDay();
                }
            }
            DB::table('reservations')->where('id', $reservation->id)->update(['status' => 'rejected', 'cancelled_at' => now(), 'version' => $reservation->version + 1, 'updated_at' => now()]);
            DB::table('reservation_status_histories')->insert(['id' => (string) Str::uuid(), 'reservation_id' => $reservation->id, 'previous_status' => $reservation->status, 'new_status' => 'rejected', 'actor_type' => 'administrator', 'actor_id' => $request->user()->id, 'reason' => $data['reason'], 'source' => 'admin', 'created_at' => now(), 'updated_at' => now()]);
            DB::table('audit_logs')->insert(['id' => (string) Str::uuid(), 'actor_id' => $request->user()->id, 'organization_id' => $reservation->organization_id, 'hotel_id' => $reservation->hotel_id, 'action' => 'reservation.rejected', 'resource_type' => 'reservation', 'resource_id' => $reservation->id, 'metadata' => json_encode(['booking_reference' => $reservation->booking_reference, 'reason' => $data['reason']]), 'created_at' => now(), 'updated_at' => now()]);
        });

        return $this->ok('Reservation rejected', ['reservation_id' => $reservation->id, 'status' => 'rejected', 'payment_status' => $reservation->payment_status, 'refund_required' => $reservation->payment_status === 'paid']);
    }
}
