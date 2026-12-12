<?php
namespace App\Payments;
class KBZPayPaymentGateway extends AbstractUnavailableGateway { public function capabilities():array{return ['provider'=>'kbzpay','supports_qr'=>true,'supports_webhooks'=>false,'requires_official_merchant_configuration'=>true,'enabled'=>false];} }
