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
        Schema::create('design_receive', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('kv');
            $table->date('idate');
            $table->string('invoice');
            $table->bigInteger('amount',10,2);
            $table->timestamps();

            $table->foreign('kv')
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
        Schema::dropIfExists('design_receive');
    }
};
