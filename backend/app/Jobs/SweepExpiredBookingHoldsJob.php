<?php
namespace App\Jobs;
use Illuminate\Bus\Queueable; use Illuminate\Contracts\Queue\ShouldQueue; use Illuminate\Foundation\Bus\Dispatchable; use Illuminate\Queue\InteractsWithQueue; use Illuminate\Queue\SerializesModels; use Illuminate\Support\Facades\DB;
class SweepExpiredBookingHoldsJob implements ShouldQueue { use Dispatchable,InteractsWithQueue,Queueable,SerializesModels; public function handle():void{DB::table('booking_holds')->where('status','active')->where('expires_at','<=',now())->orderBy('expires_at')->limit(100)->pluck('id')->each(fn($id)=>ExpireBookingHoldJob::dispatch($id));} }
