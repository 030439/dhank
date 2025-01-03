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
        Schema::create('issue_material_kv_track', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('kv');
            $table->date('idate');
            $table->bigInteger('inout')->default('0');
            $table->bigInteger('amount', 10, 2)->default(0);
            $table->unsignedBigInteger('item');
            $table->bigInteger('quantity', 10, 2)->default(0);
            $table->timestamps();

            $table->foreign('kv')
            ->references('id')
            ->on('contacts')
            ->onDelete('cascade');

            $table->foreign('item')
            ->references('id')
            ->on('inventories')
            ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('issue_material_kv_track');
    }
};
