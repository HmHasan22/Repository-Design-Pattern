<?php

namespace App\Services;

use App\Contracts\PaymentGateway;

class BkashPayment implements PaymentGateway
{
    public function pay(int $amount): string
    {
        return "Paid {$amount} via Nagad";
    }
}
