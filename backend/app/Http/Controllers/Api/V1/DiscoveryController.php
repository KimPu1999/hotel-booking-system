<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DiscoveryController extends Controller
{
    private function response(string $message, mixed $data = [], mixed $meta = []): JsonResponse
    {
        return response()->json(['success' => true, 'message' => $message, 'data' => $data, 'meta' => $meta]);
    }

    private function visibleHotels(): Builder
    {
        return DB::table('hotels as h')->join('organizations as o', 'o.id', '=', 'h.organization_id')
            ->where('h.publication_status', 'published')->where('h.approval_status', 'approved')
            ->where('h.booking_status', 'open')->where('h.operational_status', 'active')
            ->where('o.status', 'active')->whereNull('h.deleted_at')->whereNull('o.deleted_at');
    }

    private function hotelFields(Builder $query): Builder
    {
        $fields = ['h.id', 'h.slug', 'h.name', 'h.short_description', 'h.city', 'h.country_code', 'h.star_classification', 'h.cover_image_id'];
        if (Schema::hasColumn('hotels', 'property_type')) $fields[] = 'h.property_type';
        return $query->select($fields);
    }

    public function home(Request $request): JsonResponse
    {
        $locale = $request->string('locale')->lower()->value() ?: 'en';
        if (! in_array($locale, ['en', 'my'], true)) $locale = 'en';
        $key = 'luxora:public:home:v1:'.$locale;
        $data = Cache::remember($key, now()->addMinutes((int) config('cache.luxora_home_ttl', 5)), function () use ($locale) {
            $version = DB::table('home_page_versions')->where('status', 'published')->latest('published_at')->first();
            if (! $version) return ['version' => null, 'locale' => $locale, 'sections' => []];
            $sections = DB::table('home_sections')->where('home_page_version_id', $version->id)->where('is_enabled', true)->orderBy('sort_order')->limit(20)->get()
                ->map(fn ($section) => ['id' => $section->id, 'type' => $section->section_type, 'title' => $section->title, 'subtitle' => $section->subtitle, 'layout' => $section->layout, 'items' => []])->values();
            return ['version' => $version->version_number, 'locale' => $locale, 'sections' => $sections];
        });
        return $this->response('Home content loaded', $data, ['content_version' => $data['version'] ?? null]);
    }

    public function hotels(Request $request): JsonResponse
    {
        $allowedSorts = ['name', 'created_at', 'star_classification'];
        $sort = in_array($request->input('sort'), $allowedSorts, true) ? $request->input('sort') : 'name';
        $query = $this->hotelFields($this->visibleHotels());
        if ($request->filled('keyword')) {
            $keyword = addcslashes((string) $request->input('keyword'), '%_');
            $query->where(function (Builder $builder) use ($keyword): void { $builder->where('h.name', 'ilike', '%'.$keyword.'%')->orWhere('h.city', 'ilike', '%'.$keyword.'%'); });
        }
        if ($request->filled('destination')) $query->where('h.city', $request->input('destination'));
        if ($request->filled('property_type') && Schema::hasColumn('hotels', 'property_type')) $query->where('h.property_type', $request->input('property_type'));
        if ($request->filled('star_classification')) $query->where('h.star_classification', (int) $request->input('star_classification'));
        if ($request->filled('category')) {
            $query->whereExists(function ($subquery) use ($request): void {
                $subquery->selectRaw('1')->from('hotel_category_assignments as hca')->join('hotel_categories as hc', 'hc.id', '=', 'hca.category_id')->whereColumn('hca.hotel_id', 'h.id')->where('hc.slug', $request->input('category'))->where('hc.is_active', true)->whereNull('hc.deleted_at');
            });
        }
        if ($request->filled('amenity')) {
            $query->whereExists(function ($subquery) use ($request): void {
                $subquery->selectRaw('1')->from('hotel_amenities as ha')->join('amenities as a', 'a.id', '=', 'ha.amenity_id')->whereColumn('ha.hotel_id', 'h.id')->where('a.slug', $request->input('amenity'))->where('a.is_active', true)->whereNull('a.deleted_at');
            });
        }
        $items = $query->orderBy('h.'.$sort)->orderBy('h.id')->paginate(min(max((int) $request->input('per_page', 12), 1), 48));
        return $this->response('Hotels loaded', $items->items(), ['current_page' => $items->currentPage(), 'last_page' => $items->lastPage(), 'per_page' => $items->perPage(), 'total' => $items->total()]);
    }

    public function hotel(string $slug): JsonResponse
    {
        $fields = ['h.id', 'h.slug', 'h.name', 'h.short_description', 'h.description', 'h.address', 'h.city', 'h.country_code', 'h.star_classification', 'h.cover_image_id', 'h.timezone', 'h.currency'];
        if (Schema::hasColumn('hotels', 'property_type')) $fields[] = 'h.property_type';
        $hotel = $this->visibleHotels()->select($fields)->where('h.slug', $slug)->first();
        abort_if(! $hotel, 404, 'Hotel not found.');
        return $this->response('Hotel loaded', ['hotel' => $hotel]);
    }

    public function hotelDetails(string $slug): JsonResponse
    {
        $hotel = $this->visibleHotels()->select(['h.id', 'h.slug', 'h.name', 'h.short_description', 'h.description', 'h.address', 'h.city', 'h.country_code', 'h.star_classification', 'h.cover_image_id', 'h.latitude', 'h.longitude', 'h.timezone', 'h.currency'])->where('h.slug', $slug)->first();
        abort_if(! $hotel, 404, 'Hotel not found.');
        $categories = DB::table('hotel_category_assignments as hca')->join('hotel_categories as c', 'c.id', '=', 'hca.category_id')->where('hca.hotel_id', $hotel->id)->where('c.is_active', true)->whereNull('c.deleted_at')->orderBy('c.sort_order')->get(['c.id', 'c.name', 'c.slug']);
        $amenities = DB::table('hotel_amenities as ha')->join('amenities as a', 'a.id', '=', 'ha.amenity_id')->where('ha.hotel_id', $hotel->id)->where('a.is_active', true)->orderBy('a.sort_order')->get(['a.id', 'a.name', 'a.slug', 'a.category']);
        $policies = Schema::hasTable('hotel_policies') ? DB::table('hotel_policies')->where('hotel_id', $hotel->id)->where('publication_status', 'published')->where(function ($query): void { $query->whereNull('effective_from')->orWhereDate('effective_from', '<=', now()); })->where(function ($query): void { $query->whereNull('effective_until')->orWhereDate('effective_until', '>=', now()); })->orderBy('policy_type')->get(['policy_type', 'title', 'description']) : collect();
        $rooms = $this->publishedRooms($hotel->id);
        return $this->response('Hotel details loaded', ['hotel' => $hotel, 'categories' => $categories, 'amenities' => $amenities, 'policies' => $policies, 'rooms' => $rooms], ['rooms_are_advisory' => true]);
    }

    public function hotelRooms(string $slug): JsonResponse
    {
        $hotel = $this->visibleHotels()->where('h.slug', $slug)->first(['h.id']);
        abort_if(! $hotel, 404, 'Hotel not found.');
        return $this->response('Hotel rooms loaded', $this->publishedRooms($hotel->id));
    }

    private function publishedRooms(string $hotelId): mixed
    {
        return DB::table('room_types as rt')->leftJoin('room_categories as rc', 'rc.id', '=', 'rt.room_category_id')->where('rt.hotel_id', $hotelId)->where('rt.publication_status', 'published')->where('rt.operational_status', 'active')->whereNull('rt.deleted_at')->orderBy('rt.sort_order')->orderBy('rt.name')->get(['rt.id', 'rt.slug', 'rt.code', 'rt.name', 'rt.short_description', 'rt.description', 'rt.room_size', 'rt.room_size_unit', 'rt.maximum_adults', 'rt.maximum_children', 'rt.maximum_guests', 'rt.base_price_minor', 'rt.currency', 'rt.cover_image_id', 'rt.view_type', 'rt.smoking_policy', 'rt.extra_bed_allowed', 'rc.name as category_name']);
    }

    public function categories(): JsonResponse
    {
        $categories = DB::table('hotel_categories as c')->select(['c.id', 'c.name', 'c.slug', 'c.icon_key', 'c.sort_order'])
            ->selectSub(function ($query): void { $query->from('hotel_category_assignments as hca')->join('hotels as h', 'h.id', '=', 'hca.hotel_id')->join('organizations as o', 'o.id', '=', 'h.organization_id')->whereColumn('hca.category_id', 'c.id')->where('h.publication_status', 'published')->where('h.approval_status', 'approved')->where('h.booking_status', 'open')->where('h.operational_status', 'active')->where('o.status', 'active')->whereNull('h.deleted_at')->whereNull('o.deleted_at')->selectRaw('count(*)'); }, 'published_hotel_count')
            ->where('c.is_active', true)->whereNull('c.deleted_at')->orderBy('c.sort_order')->get();
        return $this->response('Categories loaded', $categories);
    }

    public function propertyTypes(): JsonResponse
    {
        $types = Schema::hasColumn('hotels', 'property_type') ? $this->visibleHotels()->whereNotNull('h.property_type')->where('h.property_type', '<>', '')->distinct()->orderBy('h.property_type')->pluck('h.property_type')->values() : collect();
        return $this->response('Property types loaded', $types);
    }

    public function destinations(): JsonResponse
    {
        return $this->response('Destinations loaded', DB::table('destinations')->where('is_active', true)->whereNull('deleted_at')->orderBy('sort_order')->get());
    }

    public function destination(string $slug): JsonResponse
    {
        $destination = DB::table('destinations')->where('slug', $slug)->where('is_active', true)->whereNull('deleted_at')->first();
        abort_if(! $destination, 404, 'Destination not found.');
        $items = $this->hotelFields($this->visibleHotels())->where('h.city', $destination->name)->orderBy('h.name')->paginate(12);
        return $this->response('Destination loaded', ['destination' => $destination, 'hotels' => $items->items()], ['current_page' => $items->currentPage(), 'last_page' => $items->lastPage(), 'total' => $items->total()]);
    }

    public function amenities(): JsonResponse
    {
        return $this->response('Amenities loaded', DB::table('amenities')->where('is_active', true)->whereNull('deleted_at')->orderBy('sort_order')->get());
    }

    public function offers(): JsonResponse
    {
        return $this->response('Offers loaded', DB::table('offers')->where('publication_status', 'published')->where(function ($query): void { $query->whereNull('starts_at')->orWhere('starts_at', '<=', now()); })->where(function ($query): void { $query->whereNull('ends_at')->orWhere('ends_at', '>=', now()); })->orderBy('sort_order')->paginate(12));
    }
    public function offer(string $slug): JsonResponse
    {
        $offer = DB::table('offers as f')->leftJoin('hotels as h', 'h.id', '=', 'f.hotel_id')
            ->where('f.slug', $slug)->where('f.publication_status', 'published')
            ->where(function ($query): void { $query->whereNull('f.starts_at')->orWhere('f.starts_at', '<=', now()); })
            ->where(function ($query): void { $query->whereNull('f.ends_at')->orWhere('f.ends_at', '>=', now()); })
            ->where(function ($query): void { $query->whereNull('h.id')->orWhere(function ($hotel): void { $hotel->where('h.publication_status', 'published')->where('h.approval_status', 'approved')->where('h.booking_status', 'open')->where('h.operational_status', 'active')->whereNull('h.deleted_at'); }); })
            ->first(['f.id', 'f.slug', 'f.title', 'f.short_description', 'f.description', 'f.starts_at', 'f.ends_at', 'f.hotel_id', 'h.name as hotel_name', 'h.slug as hotel_slug']);
        abort_if(! $offer, 404, 'Offer not found.');
        return $this->response('Offer loaded', ['offer' => $offer]);
    }
}
