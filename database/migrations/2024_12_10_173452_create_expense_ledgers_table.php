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
        Schema::create('expense_ledgers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('coa'); //chart of account 
            $table->string('narration');
            $table->decimal('debit',10,2);
            $table->decimal('credit',10,2);
            $table->integer('payment_vid')->nullable();
            $table->integer('received_vid')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('coa')
            ->references('account_id')
            ->on('chart_of_accounts')
            ->onDelete('cascade'); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expense_ledgers');
    }
};
