<?php

namespace App\Services;

use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

class TransactionService
{
    protected $generalLedgerService;

    /**
     * Inject GeneralLedgerService into TransactionService.
     */
    public function __construct(GeneralLedgerService $generalLedgerService)
    {
        $this->generalLedgerService = $generalLedgerService;
    }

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
            // Create transaction
            $transaction = Transaction::create([
                'account_id'  => $accountId,
                'amount'      => $amount,
                'type'        => $type,
                'description' => $description,
            ]);

            // Update ledger using GeneralLedgerService
            $this->generalLedgerService->updateLedger($accountId, $amount, $type);

            return $transaction;
        });
    }
}
