<?php
namespace App\Payments;
use RuntimeException;
abstract class AbstractUnavailableGateway implements PaymentGatewayInterface { public function createPaymentIntent(array $request):array{throw new RuntimeException('Payment provider is not enabled or verified.');} public function verifyWebhook(string $payload,array $headers):array{throw new RuntimeException('Webhook verification is not configured.');} public function createRefund(array $request):array{throw new RuntimeException('Refund capability is not enabled.');} }
