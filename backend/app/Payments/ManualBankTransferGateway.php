<?php
namespace App\Payments;
class ManualBankTransferGateway extends AbstractUnavailableGateway { public function capabilities():array{return ['provider'=>'manual_bank_transfer','supports_proof_upload'=>true,'supports_webhooks'=>false,'enabled'=>true];} }
