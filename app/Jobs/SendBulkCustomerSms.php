<?php

namespace App\Jobs;

use App\Models\Customer;
use App\Services\CustomerService;
use App\Support\BangladeshPhone;
use Illuminate\Contracts\Queue\ShouldBeEncrypted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendBulkCustomerSms implements ShouldQueue, ShouldBeEncrypted
{
    use Queueable;

    public int $tries = 1;
    public int $timeout = 30;

    public function __construct(
        public int $customerId,
        public int $userId,
        public string $phone,
        public string $message,
        public string $token,
    ) {}

    public function handle(CustomerService $service): void
    {
        $customer = Customer::find($this->customerId);
        if (!$customer || BangladeshPhone::normalize($customer->mobile ?? '') !== $this->phone) {
            return;
        }

        $service->sendSms($customer, ['message' => $this->message, 'request_token' => $this->token], $this->userId);
    }
}
