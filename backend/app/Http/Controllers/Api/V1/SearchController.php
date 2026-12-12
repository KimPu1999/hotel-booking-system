<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\AvailabilityService;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SearchController extends Controller
{
    private function ok(string $message, mixed $data = [], mixed $meta = []): JsonResponse { return response()->json(['success' => true, 'message' => $message, 'data' => $data, 'meta' => $meta]); }

    public function suggestions(Request $request): JsonResponse
    {
        $q = trim((string) $request->input('q')); if (mb_strlen($q) < 2) return $this->ok('Suggestions loaded', []);
        $limit = min(max((int) $request->input('limit', 8), 1), 20);
        $hotels = DB::table('hotels as h')->join('organizations as o', 'o.id', '=', 'h.organization_id')->where('o.status', 'active')->where('h.approval_status', 'approved')->where('h.booking_status', 'open')->where('h.publication_status', 'published')->where('h.operational_status', 'active')->where('h.name', 'ilike', $q.'%')->limit($limit)->get(['h.id', 'h.name', 'h.slug', 'h.city']);
        $destinations = DB::table('destinations')->where('is_active', true)->where('name', 'ilike', $q.'%')->limit($limit)->get(['id', 'name', 'slug', 'destination_type']);
        $items = $destinations->map(fn ($d) => ['id' => $d->id, 'type' => 'destination', 'display_name' => $d->name, 'secondary_label' => $d->destination_type, 'destination_slug' => $d->slug])->merge($hotels->map(fn ($h) => ['id' => $h->id, 'type' => 'hotel', 'display_name' => $h->name, 'secondary_label' => $h->city, 'hotel_slug' => $h->slug]))->take($limit)->values();
        return $this->ok('Suggestions loaded', $items, ['locale' => $request->input('locale', 'en')]);
    }

    public function hotels(Request $request, AvailabilityService $availability): JsonResponse
    {
        $data = $request->validate(['check_in' => ['required', 'date', 'after_or_equal:today'], 'check_out' => ['required', 'date', 'after:check_in'], 'rooms' => ['required', 'array', 'min:1', 'max:5'], 'rooms.*.adults' => ['required', 'integer', 'min:1'], 'rooms.*.children' => ['nullable', 'array'], 'rooms.*.children.*.age' => ['required', 'integer', 'min:0', 'max:17'], 'sort' => ['nullable', 'in:recommended,price_low_to_high,price_high_to_low,name'], 'per_page' => ['nullable', 'integer', 'min:1', 'max:50'], 'page' => ['nullable', 'integer', 'min:1'], 'locale' => ['nullable', 'in:en,my']]);
        $start = CarbonImmutable::parse($data['check_in']); $nights = $start->diffInDays(CarbonImmutable::parse($data['check_out']));
        if ($nights > 30) return response()->json(['success' => false, 'message' => 'Stay may not exceed 30 nights.', 'code' => 'STAY_TOO_LONG', 'errors' => []], 422);
        $query = DB::table('room_types as rt')->join('hotels as h', 'h.id', '=', 'rt.hotel_id')->join('organizations as o', 'o.id', '=', 'h.organization_id')->select(['h.id as hotel_id', 'h.name as hotel_name', 'h.slug as hotel_slug', 'h.city', 'h.cover_image_id', 'rt.id as room_type_id', 'rt.name as room_type_name', 'rt.base_price_minor', 'rt.currency', 'rt.maximum_adults', 'rt.maximum_children', 'rt.maximum_guests'])->where('o.status', 'active')->where('h.publication_status', 'published')->where('h.approval_status', 'approved')->where('h.booking_status', 'open')->where('h.operational_status', 'active')->where('rt.publication_status', 'published')->where('rt.operational_status', 'active')->whereNull('h.deleted_at')->whereNull('rt.deleted_at');
        if ($request->filled('destination_id')) $query->where('h.city', $request->input('destination_id'));
        $results = [];
        foreach ($query->limit(200)->get() as $candidate) {
            $eligible = true;
            foreach ($data['rooms'] as $allocation) { $children = count($allocation['children'] ?? []); if ($allocation['adults'] > $candidate->maximum_adults || $children > $candidate->maximum_children || $allocation['adults'] + $children > $candidate->maximum_guests) { $eligible = false; break; } }
            if (! $eligible) continue;
            $availabilityResult = $availability->forStay($candidate->room_type_id, $data['check_in'], $data['check_out'], count($data['rooms']));
            if ($availabilityResult['status'] !== 'available') continue;
            $results[] = ['hotel' => ['id' => $candidate->hotel_id, 'name' => $candidate->hotel_name, 'slug' => $candidate->hotel_slug, 'city' => $candidate->city, 'cover_image_id' => $candidate->cover_image_id], 'eligible_room_options' => [['room_type_id' => $candidate->room_type_id, 'name' => $candidate->room_type_name, 'base_price_minor' => $candidate->base_price_minor, 'currency' => $candidate->currency]], 'availability_status' => 'available', 'inventory_checked_at' => $availabilityResult['checked_at'], 'pricing_version' => 'phase-07-v1', 'nights' => $nights];
        }
        if (($data['sort'] ?? 'recommended') === 'price_low_to_high') usort($results, fn ($a, $b) => $a['eligible_room_options'][0]['base_price_minor'] <=> $b['eligible_room_options'][0]['base_price_minor']);
        $page = (int) ($data['page'] ?? 1); $perPage = (int) ($data['per_page'] ?? 20); $slice = array_slice($results, ($page - 1) * $perPage, $perPage);
        return $this->ok('Search results loaded', ['search_id' => (string) Str::uuid(), 'criteria' => $data, 'hotels' => $slice, 'facets' => [], 'pagination' => ['page' => $page, 'per_page' => $perPage, 'total' => count($results), 'last_page' => max(1, (int) ceil(count($results) / $perPage))]], ['locale' => $data['locale'] ?? 'en', 'availability_is_guaranteed' => false]);
    }
}
