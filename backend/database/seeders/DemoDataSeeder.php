<?php

namespace Database\Seeders;

use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Synthetic catalog/inventory fixture for local and automated testing only.
 * It is deliberately not called by the normal production seeder.
 */
final class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $destinations = ['Yangon', 'Mandalay', 'Bagan', 'Inle Lake', 'Ngapali', 'Naypyidaw'];
        $destinationIds = [];
        foreach ($destinations as $index => $name) {
            $slug = Str::slug($name);
            $existing = DB::table('destinations')->where('slug', $slug)->first();
            $id = $existing->id ?? (string) Str::uuid();
            DB::table('destinations')->updateOrInsert(['slug' => $slug], ['id' => $id, 'name' => $name.' (Demo)', 'destination_type' => 'city', 'country_code' => 'MM', 'description' => 'Synthetic LUXORA development destination.', 'is_featured' => $index < 3, 'is_active' => true, 'sort_order' => $index, 'updated_at' => now(), 'created_at' => $existing->created_at ?? now()]);
            $destinationIds[$name] = $id;
        }

        $amenityIds = [];
        foreach (['Wi-Fi', 'Breakfast', 'Pool', 'Spa', 'Gym', 'Airport transfer', 'Restaurant', 'Bar', 'Room service', 'Parking', 'Air conditioning', 'Ocean view', 'Lake view', 'City view', 'Workspace', 'Laundry', 'Concierge', '24-hour reception', 'Accessible room', 'Family rooms'] as $name) {
            $slug = Str::slug($name);
            $existing = DB::table('amenities')->where('slug', $slug)->first();
            $id = $existing->id ?? (string) Str::uuid();
            DB::table('amenities')->updateOrInsert(['slug' => $slug], ['id' => $id, 'name' => $name, 'category' => 'demo', 'is_active' => true, 'sort_order' => count($amenityIds), 'updated_at' => now(), 'created_at' => $existing->created_at ?? now()]);
            $amenityIds[] = $id;
        }

        $categoryIds = [];
        foreach (['Deluxe', 'Suite', 'Villa', 'Family', 'Accessible'] as $name) {
            $slug = Str::slug($name);
            $existing = DB::table('room_categories')->whereNull('hotel_id')->where('slug', $slug)->first();
            $id = $existing->id ?? (string) Str::uuid();
            DB::table('room_categories')->updateOrInsert(['id' => $id], ['hotel_id' => null, 'name' => $name.' (Demo)', 'slug' => $slug, 'is_active' => true, 'sort_order' => count($categoryIds), 'updated_at' => now(), 'created_at' => $existing->created_at ?? now()]);
            $categoryIds[] = $id;
        }

        $orgIds = [];
        for ($orgIndex = 1; $orgIndex <= 3; $orgIndex++) {
            $slug = 'luxora-demo-group-'.$orgIndex;
            $existing = DB::table('organizations')->where('slug', $slug)->first();
            $orgId = $existing->id ?? (string) Str::uuid();
            DB::table('organizations')->updateOrInsert(['slug' => $slug], ['id' => $orgId, 'name' => 'LUXORA Demo Hospitality Group '.$orgIndex, 'currency' => 'MMK', 'timezone' => 'Asia/Yangon', 'status' => 'active', 'activated_at' => now(), 'updated_at' => now(), 'created_at' => $existing->created_at ?? now()]);
            $orgIds[] = $orgId;
        }

        $hotelNames = ['Yangon Grand Residence', 'Mandalay Heritage House', 'Bagan Sunset Retreat', 'Inle Lake Serenity Resort', 'Ngapali Bay Escape', 'Naypyidaw Garden Hotel'];
        $cities = array_keys($destinationIds);
        $hotelIds = [];
        $roomTypes = [];
        $platformAdminId = DB::table('users')->whereIn('platform_role', ['super_admin', 'platform_admin'])->value('id');
        foreach ($hotelNames as $hotelIndex => $hotelName) {
            $orgId = $orgIds[intdiv($hotelIndex, 2)];
            $slug = Str::slug($hotelName);
            $existing = DB::table('hotels')->where('organization_id', $orgId)->where('slug', $slug)->first();
            $hotelId = $existing->id ?? (string) Str::uuid();
            DB::table('hotels')->updateOrInsert(['organization_id' => $orgId, 'slug' => $slug], ['id' => $hotelId, 'name' => $hotelName.' (Demo)', 'timezone' => 'Asia/Yangon', 'currency' => 'MMK', 'short_description' => 'Synthetic LUXORA property for local workflow testing.', 'description' => 'This fictional property is clearly marked as demo data.', 'address' => ($hotelIndex + 1).' Demo Avenue', 'city' => $cities[$hotelIndex], 'country_code' => 'MM', 'star_classification' => '5', 'publication_status' => 'published', 'published_at' => now(), 'operational_status' => 'active', 'booking_status' => 'open', 'approval_status' => 'approved', 'approved_at' => now(), 'approved_by' => $platformAdminId, 'updated_at' => now(), 'created_at' => $existing->created_at ?? now()]);
            $hotelIds[] = $hotelId;
            foreach ($amenityIds as $amenityId) DB::table('hotel_amenities')->insertOrIgnore(['hotel_id' => $hotelId, 'amenity_id' => $amenityId]);

            $building = DB::table('buildings')->where('hotel_id', $hotelId)->where('code', 'MAIN')->first();
            $buildingId = $building->id ?? (string) Str::uuid();
            DB::table('buildings')->updateOrInsert(['hotel_id' => $hotelId, 'code' => 'MAIN'], ['id' => $buildingId, 'name' => 'Main Building', 'is_active' => true, 'updated_at' => now(), 'created_at' => $building->created_at ?? now()]);
            $floor = DB::table('floors')->where('building_id', $buildingId)->where('code', 'G')->first();
            $floorId = $floor->id ?? (string) Str::uuid();
            DB::table('floors')->updateOrInsert(['building_id' => $buildingId, 'code' => 'G'], ['id' => $floorId, 'hotel_id' => $hotelId, 'name' => 'Ground Floor', 'floor_number' => 0, 'is_active' => true, 'updated_at' => now(), 'created_at' => $floor->created_at ?? now()]);

            for ($typeIndex = 0; $typeIndex < 4; $typeIndex++) {
                $code = 'DEMO-'.($typeIndex + 1);
                $existingType = DB::table('room_types')->where('hotel_id', $hotelId)->where('code', $code)->first();
                $typeId = $existingType->id ?? (string) Str::uuid();
                $categoryId = $categoryIds[($hotelIndex + $typeIndex) % count($categoryIds)];
                DB::table('room_types')->updateOrInsert(['hotel_id' => $hotelId, 'code' => $code], ['id' => $typeId, 'room_category_id' => $categoryId, 'name' => ['Deluxe King', 'Deluxe Twin', 'Garden Suite', 'Family Villa'][$typeIndex].' (Demo)', 'slug' => Str::slug($code), 'short_description' => 'Published synthetic room type.', 'description' => 'Synthetic room type for search and availability testing.', 'room_size' => 36 + ($typeIndex * 12), 'maximum_adults' => $typeIndex === 3 ? 3 : 2, 'maximum_children' => $typeIndex === 3 ? 2 : 1, 'maximum_guests' => $typeIndex === 3 ? 5 : 3, 'standard_occupancy' => 2, 'base_price_minor' => 180000 + ($typeIndex * 80000), 'currency' => 'MMK', 'publication_status' => 'published', 'operational_status' => 'active', 'published_at' => now(), 'updated_at' => now(), 'created_at' => $existingType->created_at ?? now()]);
                $roomTypes[] = ['id' => $typeId, 'hotel_id' => $hotelId, 'organization_id' => $orgId, 'building_id' => $buildingId, 'floor_id' => $floorId];
                foreach ($amenityIds as $amenityId) DB::table('room_type_amenities')->insertOrIgnore(['room_type_id' => $typeId, 'amenity_id' => $amenityId]);
                $plan = DB::table('rate_plans')->where('hotel_id', $hotelId)->where('code', 'DEMO-BAR')->first();
                $planId = $plan->id ?? (string) Str::uuid();
                DB::table('rate_plans')->updateOrInsert(['hotel_id' => $hotelId, 'code' => 'DEMO-BAR'], ['id' => $planId, 'name' => 'Best Available Rate (Demo)', 'description' => 'Synthetic refundable demo rate.', 'meal_plan' => 'room_only', 'adjustment_type' => 'fixed_price', 'adjustment_value' => 0, 'minimum_stay' => 1, 'publication_status' => 'published', 'is_active' => true, 'updated_at' => now(), 'created_at' => $plan->created_at ?? now()]);
                DB::table('room_type_rate_plans')->insertOrIgnore(['room_type_id' => $typeId, 'rate_plan_id' => $planId]);
                for ($roomIndex = 1; $roomIndex <= 5; $roomIndex++) {
                    $roomNumber = (($typeIndex + 1) * 100) + $roomIndex;
                    DB::table('rooms')->updateOrInsert(['hotel_id' => $hotelId, 'room_number' => (string) $roomNumber], ['id' => (string) (DB::table('rooms')->where('hotel_id', $hotelId)->where('room_number', (string) $roomNumber)->value('id') ?? Str::uuid()), 'room_type_id' => $typeId, 'building_id' => $buildingId, 'floor_id' => $floorId, 'room_code' => 'DEMO-'.$roomNumber, 'operational_status' => 'active', 'housekeeping_status' => 'clean', 'is_active' => true, 'updated_at' => now(), 'created_at' => now()]);
                }
            }
        }

        foreach ($roomTypes as $roomType) {
            $capacity = DB::table('rooms')->where('room_type_id', $roomType['id'])->whereNull('deleted_at')->count();
            for ($day = CarbonImmutable::today(); $day->lt(CarbonImmutable::today()->addDays(120)); $day = $day->addDay()) {
                DB::table('room_type_daily_inventory')->updateOrInsert(['room_type_id' => $roomType['id'], 'inventory_date' => $day->toDateString()], ['id' => (string) (DB::table('room_type_daily_inventory')->where('room_type_id', $roomType['id'])->whereDate('inventory_date', $day)->value('id') ?? Str::uuid()), 'organization_id' => $roomType['organization_id'], 'hotel_id' => $roomType['hotel_id'], 'physical_capacity' => $capacity, 'maintenance_quantity' => 0, 'blocked_quantity' => 0, 'sales_limit' => $capacity, 'inventory_version' => 1, 'updated_at' => now(), 'created_at' => now()]);
            }
        }

        for ($customerIndex = 1; $customerIndex <= 30; $customerIndex++) {
            $email = 'demo.customer.'.str_pad((string) $customerIndex, 2, '0', STR_PAD_LEFT).'@example.test';
            $existing = DB::table('users')->where('email', $email)->first();
            $userId = $existing->id ?? (string) Str::uuid();
            DB::table('users')->updateOrInsert(['email' => $email], ['id' => $userId, 'name' => 'Demo Customer '.$customerIndex, 'password' => Hash::make('Demo#2026'), 'email_verified_at' => now(), 'platform_role' => 'customer', 'status' => 'active', 'preferred_locale' => 'en', 'preferred_theme' => 'system', 'updated_at' => now(), 'created_at' => $existing->created_at ?? now()]);
            DB::table('customer_profiles')->updateOrInsert(['user_id' => $userId], ['id' => (string) (DB::table('customer_profiles')->where('user_id', $userId)->value('id') ?? Str::uuid()), 'first_name' => 'Demo', 'last_name' => 'Customer '.$customerIndex, 'display_name' => 'Demo Customer '.$customerIndex, 'preferred_locale' => 'en', 'preferred_currency' => 'MMK', 'updated_at' => now(), 'created_at' => now()]);
        }

        $customerIds = DB::table('users')->where('email', 'like', 'demo.customer.%@example.test')->orderBy('email')->pluck('id')->values();
        foreach (range(1, 40) as $reservationNumber) {
            $reference = 'DEMO-'.now()->format('Y').'-'.str_pad((string) $reservationNumber, 6, '0', STR_PAD_LEFT);
            if (DB::table('reservations')->where('booking_reference', $reference)->exists()) continue;
            $roomType = $roomTypes[($reservationNumber - 1) % count($roomTypes)];
            $customerId = $customerIds[($reservationNumber - 1) % max(1, $customerIds->count())];
            $checkIn = CarbonImmutable::today()->addDays(20 + ($reservationNumber % 20));
            $checkOut = $checkIn->addDays(2);
            $roomTypeRow = DB::table('room_types')->where('id', $roomType['id'])->first();
            $total = (int) $roomTypeRow->base_price_minor * 2;
            $reservationId = (string) Str::uuid();
            $confirmed = $reservationNumber % 3 !== 0;
            DB::transaction(function () use ($reference, $roomType, $customerId, $checkIn, $checkOut, $roomTypeRow, $total, $reservationId, $confirmed): void {
                DB::table('reservations')->insert(['id' => $reservationId, 'booking_reference' => $reference, 'organization_id' => $roomType['organization_id'], 'hotel_id' => $roomType['hotel_id'], 'customer_id' => $customerId, 'source' => 'web_demo', 'status' => $confirmed ? 'confirmed' : 'pending_confirmation', 'payment_status' => 'unpaid', 'check_in_date' => $checkIn->toDateString(), 'check_out_date' => $checkOut->toDateString(), 'number_of_nights' => 2, 'room_count' => 1, 'adult_count' => 2, 'child_count' => 0, 'currency' => $roomTypeRow->currency, 'room_subtotal_minor' => $total, 'services_subtotal_minor' => 0, 'grand_total_minor' => $total, 'confirmed_at' => $confirmed ? now() : null, 'payment_deadline_at' => now()->addDays(2), 'version' => 1, 'created_by' => $customerId, 'created_at' => now(), 'updated_at' => now()]);
                DB::table('reservation_rooms')->insert(['id' => (string) Str::uuid(), 'reservation_id' => $reservationId, 'hotel_id' => $roomType['hotel_id'], 'room_type_id' => $roomType['id'], 'check_in_date' => $checkIn->toDateString(), 'check_out_date' => $checkOut->toDateString(), 'room_quantity' => 1, 'adults' => 2, 'children' => 0, 'extra_bed_quantity' => 0, 'room_status' => 'pending', 'currency' => $roomTypeRow->currency, 'subtotal_minor' => $total, 'total_minor' => $total, 'created_at' => now(), 'updated_at' => now()]);
                DB::table('reservation_contacts')->insert(['id' => (string) Str::uuid(), 'reservation_id' => $reservationId, 'first_name' => 'Demo', 'last_name' => 'Customer', 'email' => DB::table('users')->where('id', $customerId)->value('email'), 'created_at' => now(), 'updated_at' => now()]);
                DB::table('reservation_price_snapshots')->insert(['id' => (string) Str::uuid(), 'reservation_id' => $reservationId, 'pricing_version' => 'demo-fixture-v1', 'currency' => $roomTypeRow->currency, 'room_subtotal_minor' => $total, 'services_subtotal_minor' => 0, 'grand_total_minor' => $total, 'lines' => json_encode([['room_type_id' => $roomType['id'], 'nights' => 2, 'amount_minor' => $total]]), 'created_at' => now(), 'updated_at' => now()]);
                DB::table('reservation_status_histories')->insert(['id' => (string) Str::uuid(), 'reservation_id' => $reservationId, 'new_status' => $confirmed ? 'confirmed' : 'pending_confirmation', 'actor_type' => 'system', 'source' => 'demo_seeder', 'created_at' => now(), 'updated_at' => now()]);
                for ($date = $checkIn; $date->lt($checkOut); $date = $date->addDay()) DB::table('room_type_daily_inventory')->where('room_type_id', $roomType['id'])->whereDate('inventory_date', $date)->increment('reserved_quantity', 1, ['updated_at' => now()]);
            });
        }

        $this->command?->info('Demo data seeded idempotently: 3 organizations, 6 hotels, 24 room types, 120 rooms, 120-day inventory, 30 customers and 40 reservations.');
    }
}
