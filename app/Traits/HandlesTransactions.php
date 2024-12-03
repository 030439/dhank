<?php

namespace App\Traits;

use App\Models\Transaction;
use App\Models\Ledger;
use Illuminate\Support\Facades\DB;

trait HandlesTransactions
{
    /**
     * Create a transaction and update the ledger.
     *
     * @param int $accountId
     * @param float $amount
     * @param string $type
     * @param string $description
     * @return Transaction
     */
    public function createTransaction(int $accountId, float $amount, string $type, string $description = '')
    {
        return DB::transaction(function () use ($accountId, $amount, $type, $description) {
            $transaction = Transaction::create([
                'account_id'  => $accountId,
                'amount'      => $amount,
                'type'        => $type,
                'description' => $description,
            ]);

            $this->updateLedger($accountId, $amount, $type);

            return $transaction;
        });
    }

    /**
     * Update ledger balance for an account.
     *
     * @param int $accountId
     * @param float $amount
     * @param string $type
     * @return void
     */
    private function updateLedger(int $accountId, float $amount, string $type)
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
