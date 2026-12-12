<?php
namespace App\Payments;
class WavePayPaymentGateway extends AbstractUnavailableGateway { public function capabilities():array{return ['provider'=>'wavepay','requires_official_merchant_configuration'=>true,'enabled'=>false];} }
