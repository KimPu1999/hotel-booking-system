<?php
namespace App\Payments;
class StripePaymentGateway extends AbstractUnavailableGateway { public function capabilities():array{return ['provider'=>'stripe','supports_authorization'=>true,'supports_capture'=>true,'supports_partial_refund'=>true,'supports_webhooks'=>true,'enabled'=>false];} }
