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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('contact_id')->nullable(); // Foreign key column
            $table->unsignedBigInteger('account_id')->nullable(); // Foreign key column
            $table->bigInteger('debit', 10, 2)->default(0); // 10 digits, 2 after decimal
            $table->bigInteger('credit', 10, 2)->default(0); // 10 digits, 2 after decimal
            $table->string('narration');
            $table->string('transaction_type');
            $table->unsignedBigInteger('entry_id');
            $table->date('tdate');
            $table->timestamps();
            $table->softDeletes();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
