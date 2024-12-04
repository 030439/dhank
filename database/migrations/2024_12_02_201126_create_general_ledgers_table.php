<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Schema::create('general_ledgers', function (Blueprint $table) {
        //     $table->id();
        //     $table->integer('account_id')->nullable(); // Foreign key column
        //     $table->unsignedBigInteger('transaction_id')->nullable(); // Foreign key column
        //     $table->decimal('debit',10,2);
        //     $table->decimal('credit',10,2);
        //     $table->timestamps();
        //     $table->date('tdate');
        //     $table->softDeletes();

            // $table->foreign('account_id')
            // ->references('account_id')
            // ->on('chart_of_accounts')
            // ->onDelete('cascade'); // Cascade delete

        //     $table->foreign('transaction_id')
        //     ->references('id')
        //     ->on('transactions')
        //     ->onDelete('cascade'); // Cascade delete
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('general_ledgers');
    }
};
