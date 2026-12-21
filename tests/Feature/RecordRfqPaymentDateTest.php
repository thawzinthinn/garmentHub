<?php

namespace Tests\Feature;

use App\Http\Requests\RecordRfqPaymentRequest;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class RecordRfqPaymentDateTest extends TestCase
{
    public function test_payment_date_must_be_today_or_later(): void
    {
        $rules = ['paid_at' => (new RecordRfqPaymentRequest())->rules()['paid_at']];
        $today = now()->toDateString();

        $this->assertTrue(Validator::make(['paid_at' => $today], $rules)->passes());
        $this->assertTrue(Validator::make(['paid_at' => now()->addDay()->toDateString()], $rules)->passes());
        $this->assertTrue(Validator::make(['paid_at' => now()->subDay()->toDateString()], $rules)->fails());
    }
}
