<?php
namespace App\Payments;
class PayAtHotelGateway extends AbstractUnavailableGateway { public function capabilities():array{return ['provider'=>'pay_at_hotel','supports_authorization'=>false,'requires_hotel_approval'=>true,'enabled'=>true];} }
