<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\AvailabilityService;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SearchController extends Controller
{
    private function ok(string $message, mixed $data = [], mixed $meta = []): JsonResponse
    {
        return response()->json(['success' => true, 'message' => $message, 'data' => $data, 'meta' => $meta]);
    }

    public function suggestions(Request $request): JsonResponse
    {
        $q = trim((string) $request->input('q'));
        if (mb_strlen($q) < 2) return $this->ok('Suggestions loaded', []);
        $limit = min(max((int) $request->input('limit', 8), 1), 20);
        $term = '%'.addcslashes($q, '%_').'%';
        $hotels = DB::table('hotels as h')->join('organizations as o', 'o.id', '=', 'h.organization_id')
            ->where('o.status', 'active')->whereNull('o.deleted_at')->where('h.approval_status', 'approved')
            ->where('h.booking_status', 'open')->where('h.publication_status', 'published')->where('h.operational_status', 'active')
            ->whereNull('h.deleted_at')->where(function ($query) use ($term): void {
                $query->where('h.name', 'ilike', $term)->orWhere('h.city', 'ilike', $term);
            })->limit($limit)->get(['h.id', 'h.name', 'h.slug', 'h.city']);
        $destinations = DB::table('destinations')->where('is_active', true)->whereNull('deleted_at')
            ->where(function ($query) use ($term): void { $query->where('name', 'ilike', $term)->orWhere('slug', 'ilike', $term); })
            ->limit($limit)->get(['id', 'name', 'slug', 'destination_type', 'country_code']);
        $items = $destinations->map(fn ($d) => ['id' => $d->id, 'type' => 'destination', 'display_name' => $d->name, 'secondary_label' => $d->destination_type, 'country_code' => $d->country_code, 'destination_slug' => $d->slug])
            ->merge($hotels->map(fn ($h) => ['id' => $h->id, 'type' => 'hotel', 'display_name' => $h->name, 'secondary_label' => $h->city, 'hotel_slug' => $h->slug]))->take($limit)->values();
        return $this->ok('Suggestions loaded', $items, ['locale' => $request->input('locale', 'en')]);
    }

    public function filters(): JsonResponse
    {
        $types = Schema::hasColumn('hotels', 'property_type') ? DB::table('hotels')->whereNotNull('property_type')->where('property_type', '<>', '')->distinct()->orderBy('property_type')->pluck('property_type')->values() : collect();
        return $this->ok('Search filters loaded', [
            'property_types' => $types,
            'categories' => DB::table('hotel_categories')->where('is_active', true)->whereNull('deleted_at')->orderBy('sort_order')->get(['id', 'name', 'slug']),
            'amenities' => DB::table('amenities')->where('is_active', true)->whereNull('deleted_at')->orderBy('sort_order')->get(['id', 'name', 'slug']),
            'classifications' => DB::table('hotels')->whereNotNull('star_classification')->distinct()->orderBy('star_classification')->pluck('star_classification')->values(),
        ]);
    }

    public function hotels(Request $request, AvailabilityService $availability): JsonResponse
    {
        $data = $request->validate([
            'check_in' => ['required', 'date', 'after_or_equal:today'], 'check_out' => ['required', 'date', 'after:check_in'],
            'rooms' => ['required', 'array', 'min:1', 'max:5'], 'rooms.*.adults' => ['required', 'integer', 'min:1', 'max:12'],
            'rooms.*.children' => ['nullable', 'array', 'max:8'], 'rooms.*.children.*.age' => ['required', 'integer', 'min:0', 'max:17'],
            'sort' => ['nullable', 'in:recommended,price_low_to_high,price_high_to_low,name'], 'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
            'page' => ['nullable', 'integer', 'min:1'], 'locale' => ['nullable', 'in:en,my'], 'destination_id' => ['nullable', 'string', 'max:120'],
            'property_type' => ['nullable', 'string', 'max:80'], 'category' => ['nullable', 'string', 'max:120'],
        ]);
        $start = CarbonImmutable::parse($data['check_in']); $nights = $start->diffInDays(CarbonImmutable::parse($data['check_out']));
        if ($nights > 30) return response()->json(['success' => false, 'message' => 'Stay may not exceed 30 nights.', 'code' => 'STAY_TOO_LONG', 'errors' => []], 422);
        $query = DB::table('room_types as rt')->join('hotels as h', 'h.id', '=', 'rt.hotel_id')->join('organizations as o', 'o.id', '=', 'h.organization_id')
            ->select(['h.id as hotel_id', 'h.name as hotel_name', 'h.slug as hotel_slug', 'h.city', 'h.cover_image_id', 'rt.id as room_type_id', 'rt.name as room_type_name', 'rt.base_price_minor', 'rt.currency', 'rt.maximum_adults', 'rt.maximum_children', 'rt.maximum_guests'])
            ->where('o.status', 'active')->whereNull('o.deleted_at')->where('h.publication_status', 'published')->where('h.approval_status', 'approved')->where('h.booking_status', 'open')->where('h.operational_status', 'active')->whereNull('h.deleted_at')->where('rt.publication_status', 'published')->where('rt.operational_status', 'active')->whereNull('rt.deleted_at');
        if ($request->filled('destination_id')) {
            $destination = DB::table('destinations')->where('id', $request->input('destination_id'))->orWhere('slug', $request->input('destination_id'))->first();
            $query->where('h.city', $destination?->name ?? $request->input('destination_id'));
        }
        if ($request->filled('property_type') && Schema::hasColumn('hotels', 'property_type')) $query->where('h.property_type', $request->input('property_type'));
        if ($request->filled('category')) $query->whereExists(function ($subquery) use ($request): void { $subquery->selectRaw('1')->from('hotel_category_assignments as hca')->join('hotel_categories as hc', 'hc.id', '=', 'hca.category_id')->whereColumn('hca.hotel_id', 'h.id')->where('hc.slug', $request->input('category'))->where('hc.is_active', true); });
        $results = [];
        foreach ($query->limit(200)->get() as $candidate) {
            $eligible = collect($data['rooms'])->every(function (array $allocation) use ($candidate): bool {
                $children = count($allocation['children'] ?? []);
                return $allocation['adults'] <= $candidate->maximum_adults && $children <= $candidate->maximum_children && $allocation['adults'] + $children <= $candidate->maximum_guests;
            });
            if (! $eligible) continue;
            $roomQuantity = count($data['rooms']); $availabilityResult = $availability->forStay($candidate->room_type_id, $data['check_in'], $data['check_out'], $roomQuantity);
            if ($availabilityResult['status'] !== 'available') continue;
            $nightly = (int) $candidate->base_price_minor; $total = $nightly * $nights * $roomQuantity;
            $results[] = ['hotel' => ['id' => $candidate->hotel_id, 'name' => $candidate->hotel_name, 'slug' => $candidate->hotel_slug, 'city' => $candidate->city, 'cover_image_id' => $candidate->cover_image_id], 'eligible_room_options' => [['room_type_id' => $candidate->room_type_id, 'name' => $candidate->room_type_name, 'base_price_minor' => $nightly, 'currency' => $candidate->currency, 'room_quantity' => $roomQuantity, 'total_stay_price_minor' => $total]], 'availability_status' => 'available', 'inventory_checked_at' => $availabilityResult['checked_at'], 'pricing_version' => 'base-room-price-v1', 'price_basis' => 'base room price before taxes, fees and rate-plan adjustments', 'nights' => $nights];
        }
        if (($data['sort'] ?? 'recommended') === 'price_low_to_high') usort($results, fn ($a, $b) => $a['eligible_room_options'][0]['total_stay_price_minor'] <=> $b['eligible_room_options'][0]['total_stay_price_minor']);
        if (($data['sort'] ?? 'recommended') === 'price_high_to_low') usort($results, fn ($a, $b) => $b['eligible_room_options'][0]['total_stay_price_minor'] <=> $a['eligible_room_options'][0]['total_stay_price_minor']);
        if (($data['sort'] ?? 'recommended') === 'name') usort($results, fn ($a, $b) => strcasecmp($a['hotel']['name'], $b['hotel']['name']));
        $page = (int) ($data['page'] ?? 1); $perPage = (int) ($data['per_page'] ?? 20); $total = count($results);
        return $this->ok('Search results loaded', ['search_id' => (string) Str::uuid(), 'criteria' => $data, 'hotels' => array_slice($results, ($page - 1) * $perPage, $perPage), 'facets' => [], 'pagination' => ['page' => $page, 'per_page' => $perPage, 'total' => $total, 'last_page' => max(1, (int) ceil($total / $perPage))]], ['locale' => $data['locale'] ?? 'en', 'availability_is_guaranteed' => false]);
    }
}
