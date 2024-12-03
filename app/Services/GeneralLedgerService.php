<?php

namespace App\Services;

use App\Models\Ledger;

class GeneralLedgerService
{
    /**
     * Update the ledger for an account.
     *
     * @param int $accountId
     * @param float $amount
     * @param string $type
     */
    public function updateLedger(int $accountId, float $amount, string $type)
    {
        $ledger = Ledger::firstOrCreate(['account_id' => $accountId]);

        if ($type === 'debit') {
            $ledger->balance -= $amount;
        } elseif ($type === 'credit') {
            $ledger->balance += $amount;
        }

        $ledger->save();
    }
}
