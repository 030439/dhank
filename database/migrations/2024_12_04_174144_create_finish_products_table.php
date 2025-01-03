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
        Schema::create('finish_products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedBigInteger('inv_id');
            $table->bigInteger('inv_qty',10,2)->default(0);
            $table->date('edate');
            $table->timestamps();
            $table->softDeletes();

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
        Schema::dropIfExists('finish_products');
    }
};
