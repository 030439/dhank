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
        Schema::create('production', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('karigar');
            $table->unsignedBigInteger('finish_product');
            $table->float('qty')->default(0);
            $table->bigInteger('amount');
            $table->bigInteger('labour_charges');
            $table->bigInteger('rec_amount');
            $table->integer('ref')->default(0); //refeenace contact or self
            $table->float('receive')->default(0);
            $table->date('edate');
            $table->softDeletes();
            $table->timestamps();
            
            $table->foreign('karigar')
            ->references('id')
            ->on('contacts')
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
        Schema::dropIfExists('production');
    }
};
