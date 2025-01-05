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
        Schema::create('purchase_detail', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pid');
            $table->string('invType');
            $table->unsignedBigInteger('item');
            $table->decimal('unitprice',10,2);
            $table->decimal('quantity',30,2);
            $table->decimal('conversted_qty',30,2);
            $table->decimal('total',30,2);
            $table->timestamps();

            $table->foreign('pid')
            ->references('id')
            ->on('purchases')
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
        Schema::dropIfExists('purchase_detail');
    }
};
