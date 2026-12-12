<?php
namespace App\Jobs;
use App\Services\BookingHoldService; use Illuminate\Bus\Queueable; use Illuminate\Contracts\Queue\ShouldQueue; use Illuminate\Foundation\Bus\Dispatchable; use Illuminate\Queue\InteractsWithQueue; use Illuminate\Queue\SerializesModels; use Illuminate\Support\Facades\DB;
class ExpireBookingHoldJob implements ShouldQueue { use Dispatchable,InteractsWithQueue,Queueable,SerializesModels; public function __construct(public string $holdId){} public function handle(BookingHoldService $holds):void{$hold=DB::table('booking_holds')->where('id',$this->holdId)->first();if($hold&&$hold->status==='active'&&now()->greaterThanOrEqualTo($hold->expires_at))$holds->release($hold->id,$hold->customer_id,'hold_expired');} }
