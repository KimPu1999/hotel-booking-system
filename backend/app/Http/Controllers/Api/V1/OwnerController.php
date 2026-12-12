<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class OwnerController extends Controller
{
    private function ok(string $message, mixed $data = [], array $meta = []): JsonResponse { return response()->json(['success' => true, 'message' => $message, 'data' => $data, 'meta' => $meta]); }
    private function orgContext(Request $request): object { return $request->attributes->get('owner.organization'); }
    private function hotelIds(Request $request): array { $org = $this->orgContext($request); $hotel = $request->attributes->get('owner.hotel'); return $hotel ? [$hotel->id] : DB::table('hotels')->where('organization_id', $org->id)->whereNull('deleted_at')->pluck('id')->all(); }
    private function audit(Request $request, string $action, string $type, ?string $id = null, array $metadata = []): void { DB::table('audit_logs')->insert(['id' => (string) Str::uuid(), 'actor_id' => $request->user()->id, 'organization_id' => $this->orgContext($request)->id, 'hotel_id' => $request->attributes->get('owner.hotel')?->id, 'action' => $action, 'resource_type' => $type, 'resource_id' => $id, 'request_id' => $request->header('X-Request-ID'), 'metadata' => json_encode($metadata), 'created_at' => now(), 'updated_at' => now()]); }

    public function context(Request $request): JsonResponse
    {
        $org = $this->orgContext($request);
        return $this->ok('Owner context loaded', ['organization' => $org, 'selected_hotel' => $request->attributes->get('owner.hotel'), 'hotels' => DB::table('hotels')->where('organization_id', $org->id)->whereNull('deleted_at')->orderBy('name')->get(), 'legal_entities' => DB::table('legal_entities')->where('organization_id', $org->id)->orderBy('name')->get(), 'roles' => $request->attributes->get('owner.role_names', [])]);
    }

    public function dashboard(Request $request): JsonResponse
    {
        $ids = $this->hotelIds($request); $org = $this->organization(); $today = now()->toDateString();
        $roomTypes = DB::table('room_types')->whereIn('hotel_id', $ids)->whereNull('deleted_at');
        $rooms = DB::table('rooms')->whereIn('hotel_id', $ids)->whereNull('deleted_at');
        $reservations = DB::table('reservations')->whereIn('hotel_id', $ids);
        $inventory = DB::table('room_type_daily_inventory')->whereIn('hotel_id', $ids)->where('inventory_date', $today);
        $sellable = (int) (clone $inventory)->sum(DB::raw('GREATEST(0, COALESCE(sales_limit, physical_capacity) - maintenance_quantity - blocked_quantity)'));
        $occupied = (int) (clone $inventory)->sum('reserved_quantity');
        $revenue = DB::table('journal_lines as l')->join('journal_entries as e', 'e.id', '=', 'l.journal_entry_id')->join('chart_accounts as a', 'a.id', '=', 'l.chart_account_id')->where('e.status', 'posted')->where('a.account_type', 'revenue')->whereIn('l.hotel_id', $ids)->sum(DB::raw('l.credit_minor - l.debit_minor'));
        $expenses = DB::table('journal_lines as l')->join('journal_entries as e', 'e.id', '=', 'l.journal_entry_id')->join('chart_accounts as a', 'a.id', '=', 'l.chart_account_id')->where('e.status', 'posted')->whereIn('a.account_type', ['expense', 'cost_of_sales'])->whereIn('l.hotel_id', $ids)->sum(DB::raw('l.debit_minor - l.credit_minor'));
        $employeeCount = Schema::hasTable('employees') ? DB::table('employees')->whereIn('hotel_id', $ids)->whereIn('status', ['active', 'employed'])->count() : null;
        return $this->ok('Owner dashboard loaded', ['context' => ['organization_id' => $org->id, 'hotel_ids' => $ids, 'date' => $today], 'hotels' => ['total' => count($ids), 'active' => DB::table('hotels')->whereIn('id', $ids)->where('operational_status', 'active')->count(), 'published' => DB::table('hotels')->whereIn('id', $ids)->where('publication_status', 'published')->count()], 'rooms' => ['room_types' => (clone $roomTypes)->count(), 'physical_rooms' => (clone $rooms)->count(), 'sellable_rooms' => $sellable, 'available_rooms' => max(0, $sellable - $occupied), 'occupied_rooms' => $occupied, 'maintenance_rooms' => (int) (clone $inventory)->sum('maintenance_quantity')], 'arrivals' => $reservations->where('check_in_date', $today)->whereIn('status', ['confirmed', 'checked_in'])->count(), 'departures' => (clone $reservations)->where('check_out_date', $today)->whereIn('status', ['confirmed', 'checked_in'])->count(), 'reservations' => ['total' => (clone $reservations)->count(), 'confirmed' => (clone $reservations)->where('status', 'confirmed')->count(), 'cancelled' => (clone $reservations)->where('status', 'cancelled')->count()], 'occupancy' => ['occupied_sellable_room_nights' => $occupied, 'sellable_room_nights' => $sellable, 'rate' => $sellable > 0 ? round($occupied / $sellable * 100, 2) : null], 'finance' => ['recognized_revenue_minor' => (int) $revenue, 'operating_expenses_minor' => (int) $expenses, 'net_profit_loss_minor' => (int) $revenue - (int) $expenses], 'employees' => ['active' => $employeeCount], 'data_status' => ['revenue' => 'posted_ledger_only', 'employees' => $employeeCount === null ? 'unavailable' : 'database']]);
    }

    public function organization(Request $request): JsonResponse { return $this->ok('Organization profile loaded', $this->orgContext($request)); }
    public function updateOrganization(Request $request): JsonResponse
    {
        $data = $request->validate(['name' => ['sometimes', 'string', 'max:160'], 'legal_business_name' => ['nullable', 'string', 'max:160'], 'business_registration_reference' => ['nullable', 'string', 'max:120'], 'tax_registration_reference' => ['nullable', 'string', 'max:120'], 'business_type' => ['nullable', 'string', 'max:80'], 'contact_email' => ['nullable', 'email'], 'contact_phone' => ['nullable', 'string', 'max:40'], 'website' => ['nullable', 'url'], 'timezone' => ['sometimes', 'timezone'], 'currency' => ['sometimes', 'size:3'], 'default_language' => ['sometimes', 'in:en,my'], 'business_description' => ['nullable', 'string', 'max:5000'], 'business_address' => ['nullable', 'array']]);
        DB::table('organizations')->where('id', $this->orgContext($request)->id)->update(array_merge($data, ['updated_at' => now()])); $this->audit($request, 'owner.organization_updated', 'organization', $this->orgContext($request)->id, ['fields' => array_keys($data)]); return $this->ok('Organization profile updated');
    }

    public function hotels(Request $request): JsonResponse
    {
        $query = DB::table('hotels as h')->leftJoin('legal_entities as e', 'e.id', '=', 'h.legal_entity_id')->where('h.organization_id', $this->orgContext($request)->id)->whereNull('h.deleted_at')->select(['h.*', 'e.name as legal_entity_name']);
        if ($request->filled('search')) $query->where('h.name', 'ilike', '%'.$request->input('search').'%');
        if ($request->filled('status')) $query->where('h.operational_status', $request->input('status'));
        return $this->ok('Owner hotels loaded', $query->orderBy('h.name')->paginate(min(max((int) $request->input('per_page', 25), 1), 100)));
    }

    public function createHotel(Request $request): JsonResponse
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:160'], 'slug' => ['required', 'alpha_dash', 'max:120'], 'timezone' => ['required', 'timezone'], 'currency' => ['required', 'size:3'], 'property_type' => ['nullable', 'string', 'max:80'], 'city' => ['nullable', 'string', 'max:120'], 'country_code' => ['nullable', 'size:2'], 'legal_entity_id' => ['nullable', 'uuid']]);
        $org = $this->organization(); abort_unless(! $data['legal_entity_id'] || DB::table('legal_entities')->where('id', $data['legal_entity_id'])->where('organization_id', $org->id)->exists(), 422, 'Legal entity is outside the organization.'); abort_unless(! DB::table('hotels')->where('organization_id', $org->id)->where('slug', $data['slug'])->exists(), 422, 'Hotel slug is already in use.');
        $id = (string) Str::uuid(); DB::transaction(function () use ($data, $id, $org, $request): void { DB::table('hotels')->insert(array_merge($data, ['id' => $id, 'organization_id' => $org->id, 'operational_status' => 'draft', 'booking_status' => 'closed', 'approval_status' => 'pending', 'created_at' => now(), 'updated_at' => now()])); $this->audit($request, 'owner.hotel_created', 'hotel', $id); }); return $this->ok('Hotel draft created; platform approval is required before publication.', ['id' => $id, 'approval_status' => 'pending']);
    }

    public function legalEntities(Request $request): JsonResponse { return $this->ok('Legal entities loaded', DB::table('legal_entities')->where('organization_id', $this->orgContext($request)->id)->orderBy('name')->get()); }
    public function createLegalEntity(Request $request): JsonResponse { $data = $request->validate(['code' => ['required', 'alpha_dash', 'max:40'], 'name' => ['required', 'string', 'max:160'], 'functional_currency' => ['required', 'size:3'], 'country_code' => ['nullable', 'size:2'], 'registration_reference' => ['nullable', 'string', 'max:120'], 'tax_registration' => ['nullable', 'string', 'max:120'], 'registered_address' => ['nullable', 'array']]); $id = (string) Str::uuid(); DB::table('legal_entities')->insert(array_merge($data, ['id' => $id, 'organization_id' => $this->orgContext($request)->id, 'status' => 'draft', 'created_at' => now(), 'updated_at' => now()])); $this->audit($request, 'owner.legal_entity_created', 'legal_entity', $id); return $this->ok('Legal entity created', ['id' => $id]); }

    public function inventory(Request $request): JsonResponse { $from = $request->date('from')?->toDateString() ?: now()->toDateString(); $to = $request->date('to')?->toDateString() ?: now()->addDays(6)->toDateString(); abort_unless($to >= $from && now()->parse($from)->diffInDays(now()->parse($to)) <= 30, 422, 'Inventory range must be between 1 and 30 days.'); $query = DB::table('room_type_daily_inventory as i')->join('room_types as rt', 'rt.id', '=', 'i.room_type_id')->whereIn('i.hotel_id', $this->hotelIds($request))->whereBetween('i.inventory_date', [$from, $to])->select(['i.hotel_id', 'i.room_type_id', 'rt.name as room_type_name', 'i.inventory_date', 'i.physical_capacity', 'i.blocked_quantity', 'i.held_quantity', 'i.reserved_quantity', DB::raw('GREATEST(0, COALESCE(i.sales_limit, i.physical_capacity) - i.maintenance_quantity - i.blocked_quantity - i.held_quantity - i.reserved_quantity) as available_capacity')])->orderBy('i.inventory_date'); return $this->ok('Owner inventory loaded', $query->paginate(min(max((int) $request->input('per_page', 100), 1), 500))); }
    public function reservations(Request $request): JsonResponse { $query = DB::table('reservations as r')->join('hotels as h', 'h.id', '=', 'r.hotel_id')->whereIn('r.hotel_id', $this->hotelIds($request))->select(['r.*', 'h.name as hotel_name']); foreach (['status', 'payment_status', 'source'] as $filter) if ($request->filled($filter)) $query->where('r.'.$filter, $request->input($filter)); if ($request->filled('search')) $query->where('r.booking_reference', 'ilike', '%'.$request->input('search').'%'); return $this->ok('Owner reservations loaded', $query->latest('r.created_at')->paginate(min(max((int) $request->input('per_page', 25), 1), 100))); }
    public function analytics(Request $request): JsonResponse { $from = $request->date('from')?->toDateString() ?: now()->subDays(29)->toDateString(); $to = $request->date('to')?->toDateString() ?: now()->toDateString(); $rows = DB::table('reservations')->whereIn('hotel_id', $this->hotelIds($request))->whereBetween('check_in_date', [$from, $to])->select('check_in_date', DB::raw('count(*) as reservation_count'), DB::raw('sum(room_subtotal_minor) as room_revenue_minor'), DB::raw('sum(room_count) as sold_rooms'))->groupBy('check_in_date')->orderBy('check_in_date')->get(); return $this->ok('Owner analytics loaded', ['period' => ['from' => $from, 'to' => $to], 'daily' => $rows, 'definitions' => ['occupancy' => 'occupied sellable room nights / sellable room nights', 'adr' => 'eligible room revenue / revenue-generating sold room nights', 'revpar' => 'eligible room revenue / available sellable room nights']]); }
    public function subscription(Request $request): JsonResponse { $subscription = DB::table('subscriptions as s')->join('subscription_plan_versions as v', 'v.id', '=', 's.subscription_plan_version_id')->join('subscription_plans as p', 'p.id', '=', 'v.subscription_plan_id')->where('s.organization_id', $this->orgContext($request)->id)->latest('s.created_at')->first(['s.*', 'p.name as plan_name', 'p.code as plan_code', 'v.version', 'v.billing_interval', 'v.currency', 'v.price_minor', 'v.limits', 'v.entitlements']); return $this->ok('Owner subscription loaded', ['subscription' => $subscription, 'usage' => ['hotels' => count($this->hotelIds($request)), 'room_types' => DB::table('room_types')->whereIn('hotel_id', $this->hotelIds($request))->count(), 'physical_rooms' => DB::table('rooms')->whereIn('hotel_id', $this->hotelIds($request))->count()]]); }
    public function auditLogs(Request $request): JsonResponse { return $this->ok('Owner audit logs loaded', DB::table('audit_logs')->where('organization_id', $this->orgContext($request)->id)->latest()->paginate(min(max((int) $request->input('per_page', 25), 1), 100))); }
    public function settings(Request $request): JsonResponse { return $this->ok('Owner settings loaded', DB::table('organization_settings')->where('organization_id', $this->orgContext($request)->id)->orderBy('setting_key')->get()); }
}
