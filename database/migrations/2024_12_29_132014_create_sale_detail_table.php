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
        Schema::create('sale_detail', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('sid');
            $table->string('invType');
            $table->unsignedBigInteger('item');
            $table->decimal('production_cost',10,2);
            $table->decimal('unitprice',10,2);
            $table->decimal('quantity',10,2);
            $table->decimal('total',10,2);
            $table->timestamps();

            $table->foreign('sid')
            ->references('id')
            ->on('sale')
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
        Schema::dropIfExists('sale_detail');
    }
};
