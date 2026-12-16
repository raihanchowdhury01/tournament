<?php

use App\Models\Payment;

if (! function_exists('generateAccountId')) {

    function generateAccountId(): string
    {
        do {
            $accountId = (string) random_int(100000, 999999);

        } while (
            Payment::where('account_id', $accountId)->exists()
        );

        return $accountId;
    }
}