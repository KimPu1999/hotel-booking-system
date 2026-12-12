<?php
namespace App\Payments;
class AYAPayPaymentGateway extends AbstractUnavailableGateway { public function capabilities():array{return ['provider'=>'ayapay','supports_qr'=>true,'requires_official_merchant_configuration'=>true,'enabled'=>false];} }
