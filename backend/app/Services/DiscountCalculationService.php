<?php
namespace App\Services;
class DiscountCalculationService { public function calculate(int $eligibleMinor,string $type,float $value,?int $maximumMinor=null):int{$discount=match($type){'percentage'=>(int)round($eligibleMinor*$value/100),'fixed_amount'=>(int)round($value),'fixed_nightly_amount'=>(int)round($value),'free_night'=>$eligibleMinor,'package_price'=>max(0,$eligibleMinor-(int)round($value)),default=>0};$discount=min($eligibleMinor,$discount);if($maximumMinor!==null)$discount=min($discount,$maximumMinor);return max(0,$discount);} }
