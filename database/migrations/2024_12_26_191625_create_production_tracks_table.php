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
            $table->decimal('issued_qty' ,10,2);
            $table->decimal('labour_charges',10,2);
            $table->decimal('material_cost',10,2);
            $table->decimal('final_cost',10,2);
            $table->decimal('received_qty',10,2);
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
