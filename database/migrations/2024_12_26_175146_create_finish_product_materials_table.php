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
        Schema::create('finish_product_materials', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('inv_id');
            $table->unsignedBigInteger('fpid');
            $table->float('inv_qty')->default(0);
            $table->date('edate');
            $table->softDeletes();

             $table->foreign('inv_id')
                ->references('id')
                ->on('inventories')
                ->onDelete('cascade'); // Cascade delete

                $table->foreign('fpid')
                ->references('id')
                ->on('finish_product_formulas')
                ->onDelete('cascade'); // Cascade delete
           
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finish_product_materials');
    }
};
