<?php
namespace App\Payments;
class PayPalPaymentGateway extends AbstractUnavailableGateway { public function capabilities():array{return ['provider'=>'paypal','supports_authorization'=>true,'supports_capture'=>true,'supports_partial_refund'=>true,'supports_webhooks'=>true,'enabled'=>false];} }
