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
        Schema::create('production_tracks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('production_id');
            $table->unsignedBigInteger('finish_product');
            $table->decimal('issued_qty');
            $table->decimal('labour_charges');
            $table->decimal('material_cost');
            $table->decimal('final_cost');
            $table->decimal('received_qty');
            $table->date('edate');
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('production_id')
            ->references('id')
            ->on('production')
            ->onDelete('cascade'); // Cascade delete

            $table->foreign('finish_product')
            ->references('id')
            ->on('inventories')
            ->onDelete('cascade'); // Cascade delete
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('production_tracks');
    }
};
