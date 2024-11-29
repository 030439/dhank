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
        Schema::create('contact_ledger_detail', function (Blueprint $table) {
            $table->id();
            // $table->unsignedBigInteger('ledger_id'); // Foreign key
            // // Optional foreign keys, defaulting to 0 if not provided
            // $table->unsignedBigInteger('sid')->default(0); // Sell id
            // $table->unsignedBigInteger('pid')->default(0); // Purchase id
            // $table->unsignedBigInteger('rpid')->default(0); // Receive Production id
            // $table->unsignedBigInteger('ipid')->default(0); // Issue Product id
            // $table->unsignedBigInteger('krid')->default(0); // Karahi id
            // $table->unsignedBigInteger('trid')->default(0); // Transfer id
            // $table->unsignedBigInteger('rawsid')->default(0); // Raw sell id
            // $table->unsignedBigInteger('iprid')->default(0); // Issue process id
            // $table->unsignedBigInteger('rprid')->default(0); // Receive process id
             $table->timestamps();
            // $table->softDeletes();
            // $table->foreign('ledger_id')->references('id')->on('ledgers')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_ledger_detail');
    }
};
