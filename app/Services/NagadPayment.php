<?php

namespace App\Services;

use App\Contracts\PaymentGateway;

class NagadPayment implements PaymentGateway
{
    public function pay(int $amount): string
    {
        return "Paid {$amount} via Nagad";
    }
}
