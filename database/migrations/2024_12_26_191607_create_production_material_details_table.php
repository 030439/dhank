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
        Schema::create('production_material_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('production_id');
            $table->unsignedBigInteger('inv_id');
            $table->bigInteger('req_qty');
            $table->bigInteger('iss_qty');
            $table->bigInteger('rem_qty');
            $table->softDeletes();
            $table->timestamps();
            
            $table->foreign('production_id')
            ->references('id')
            ->on('production')
            ->onDelete('cascade'); // Cascade delete

            $table->foreign('inv_id')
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
        Schema::dropIfExists('production_material_details');
    }
};
