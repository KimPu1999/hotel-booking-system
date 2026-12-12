<?php
namespace App\Services;
use Carbon\CarbonImmutable; use Illuminate\Support\Facades\DB;
class AvailabilityService
{
    public function forStay(string $roomTypeId,string $checkIn,string $checkOut,int $rooms=1):array { $start=CarbonImmutable::parse($checkIn);$end=CarbonImmutable::parse($checkOut);$nights=$start->diffInDays($end);$nightly=[];$minimum=null;$initialized=true;for($i=0;$i<$nights;$i++){ $date=$start->addDays($i)->toDateString();$row=DB::table('room_type_daily_inventory')->where('room_type_id',$roomTypeId)->whereDate('inventory_date',$date)->first();if(!$row){$initialized=false;$available=0;}else{$gross=$row->sales_limit===null?$row->physical_capacity:min($row->physical_capacity,$row->sales_limit);$available=max(0,$gross-$row->maintenance_quantity-$row->blocked_quantity-$row->reserved_quantity-$row->held_quantity);} $minimum=$minimum===null?$available:min($minimum,$available);$nightly[]=['date'=>$date,'available_quantity'=>$available,'inventory_initialized'=>(bool)$row];}return ['status'=>!$initialized?'inventory_not_initialized':($minimum>=$rooms?'available':'unavailable'),'available_quantity'=>$minimum??0,'nightly'=>$nightly,'requested_rooms'=>$rooms,'checked_at'=>now()->toIso8601String()]; }
}
