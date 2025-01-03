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
        Schema::create('other_accounts_ledger', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('other_id'); 
            $table->string('status'); 
            $table->string('narration');
            $table->decimal('debit',30,2);
            $table->decimal('credit',30,2);
            $table->string('payment_vid');
            $table->string('received_vid');
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('other_id')
            ->references('id')
            ->on('other_accounts')
            ->onDelete('cascade'); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('other_accounts_ledger');
    }
};
