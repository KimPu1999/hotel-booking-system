<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    private function ok(string $message, mixed $data = [], mixed $meta = []): JsonResponse
    {
        return response()->json(['success' => true, 'message' => $message, 'data' => $data, 'meta' => $meta]);
    }

    private function ownedReservation(Request $request, string $reservationId): object
    {
        $reservation = DB::table('reservations')->where('id', $reservationId)->where('customer_id', $request->user()->id)->first();
        abort_if(! $reservation, 404, 'Reservation not found.');
        return $reservation;
    }

    public function methods(Request $request, string $reservationId): JsonResponse
    {
        $reservation = $this->ownedReservation($request, $reservationId);
        $methods = DB::table('hotel_payment_methods as hpm')->join('payment_methods as pm', 'pm.id', '=', 'hpm.payment_method_id')
            ->where('hpm.hotel_id', $reservation->hotel_id)->where('hpm.is_enabled', true)->get(['pm.code', 'pm.name', 'pm.method_type']);
        return $this->ok('Payment methods loaded', $methods);
    }

    public function intent(Request $request, string $reservationId): JsonResponse
    {
        $data = $request->validate(['payment_method_code' => ['required', 'string', 'max:80'], 'idempotency_key' => ['required', 'string', 'max:120']]);
        $reservation = $this->ownedReservation($request, $reservationId);
        if ($reservation->payment_status === 'paid') return response()->json(['success' => false, 'message' => 'Reservation is already paid.', 'code' => 'PAYMENT_ALREADY_COMPLETE', 'errors' => []], 409);
        $existing = DB::table('payment_intents')->where('reservation_id', $reservation->id)->where('idempotency_key', $data['idempotency_key'])->first();
        if ($existing) return $this->ok('Payment intent loaded', ['payment_intent_id' => $existing->id, 'status' => $existing->status, 'amount_minor' => $existing->amount_minor, 'currency' => $existing->currency, 'provider_enabled' => false]);
        $method = DB::table('payment_methods as pm')->join('hotel_payment_methods as hpm', 'hpm.payment_method_id', '=', 'pm.id')->where('pm.code', $data['payment_method_code'])->where('hpm.hotel_id', $reservation->hotel_id)->where('hpm.is_enabled', true)->first(['pm.id', 'pm.code']);
        if (! $method) return response()->json(['success' => false, 'message' => 'Payment method is unavailable for this hotel.', 'code' => 'PAYMENT_METHOD_UNAVAILABLE', 'errors' => []], 422);
        $id = (string) Str::uuid();
        DB::table('payment_intents')->insert(['id' => $id, 'organization_id' => $reservation->organization_id, 'hotel_id' => $reservation->hotel_id, 'reservation_id' => $reservation->id, 'customer_id' => $request->user()->id, 'payment_method_id' => $method->id, 'amount_minor' => $reservation->grand_total_minor, 'currency' => $reservation->currency, 'status' => 'created', 'idempotency_key' => $data['idempotency_key'], 'expires_at' => $reservation->payment_deadline_at, 'created_at' => now(), 'updated_at' => now()]);
        return $this->ok('Payment intent created', ['payment_intent_id' => $id, 'status' => 'created', 'amount_minor' => $reservation->grand_total_minor, 'currency' => $reservation->currency, 'next_action' => 'provider_configuration_required', 'provider_enabled' => false]);
    }

    public function history(Request $request): JsonResponse
    {
        $items = DB::table('payment_transactions as pt')->join('reservations as r', 'r.id', '=', 'pt.reservation_id')->where('r.customer_id', $request->user()->id)->latest('pt.created_at')->paginate(20);
        return $this->ok('Payment history loaded', $items);
    }

    public function invoices(Request $request): JsonResponse
    {
        $items = DB::table('invoices as i')->join('reservations as r', 'r.id', '=', 'i.reservation_id')->where('r.customer_id', $request->user()->id)->latest('i.created_at')->paginate(20, ['i.id', 'i.invoice_number', 'i.reservation_id', 'i.currency', 'i.total_minor', 'i.status', 'i.created_at']);
        return $this->ok('Invoices loaded', $items);
    }

    public function invoice(Request $request, string $id): JsonResponse
    {
        $invoice = DB::table('invoices as i')->join('reservations as r', 'r.id', '=', 'i.reservation_id')->where('i.id', $id)->where('r.customer_id', $request->user()->id)->first(['i.*']);
        abort_if(! $invoice, 404, 'Invoice not found.');
        return $this->ok('Invoice loaded', ['invoice' => $invoice]);
    }

    public function receipts(Request $request): JsonResponse
    {
        $items = DB::table('receipts as rc')->join('reservations as r', 'r.id', '=', 'rc.reservation_id')->where('r.customer_id', $request->user()->id)->latest('rc.created_at')->paginate(20, ['rc.id', 'rc.receipt_number', 'rc.reservation_id', 'rc.currency', 'rc.total_minor', 'rc.created_at']);
        return $this->ok('Receipts loaded', $items);
    }

    public function refunds(Request $request): JsonResponse
    {
        $items = DB::table('payment_refunds as pr')->join('reservations as r', 'r.id', '=', 'pr.reservation_id')->where('r.customer_id', $request->user()->id)->latest('pr.created_at')->paginate(20, ['pr.id', 'pr.reservation_id', 'pr.amount_minor', 'pr.currency', 'pr.reason', 'pr.status', 'pr.provider_refund_id', 'pr.created_at']);
        return $this->ok('Refunds loaded', $items);
    }
}
