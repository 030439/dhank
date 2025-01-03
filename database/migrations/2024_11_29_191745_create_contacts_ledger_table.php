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
        Schema::create('contacts_ledger', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('contact_id'); 
            $table->string('status'); 
            $table->string('narration');
            $table->decimal('debit');
            $table->decimal('credit');
            $table->string('payment_vid');
            $table->string('received_vid');
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('contact_id')
            ->references('id')
            ->on('contacts')
            ->onDelete('cascade'); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contacts_ledger');
    }
};
