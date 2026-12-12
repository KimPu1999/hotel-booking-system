<?php
namespace App\Payments;
interface PaymentGatewayInterface { public function capabilities():array; public function createPaymentIntent(array $request):array; public function verifyWebhook(string $payload,array $headers):array; public function createRefund(array $request):array; }
