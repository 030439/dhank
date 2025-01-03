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
        Schema::create('desigen_revceive_detail', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ds_id'); //design_receive_id
            $table->unsignedBigInteger('machine');
            $table->unsignedBigInteger('design');
            $table->decimal('sheet');
            $table->date('idate');
            $table->string('invoice');
            $table->decimal('design_amount',30,2);
            $table->decimal('design_qty',30,2);
            $table->decimal('total_design_cost',30,2);
            $table->decimal('used_material',30,2);
            $table->decimal('material_cost',30,2);
            $table->decimal('final_cost');
            $table->timestamps();

            $table->foreign('ds_id')
            ->references('id')
            ->on('design_receive')
            ->onDelete('cascade');

            $table->foreign('design')
            ->references('id')
            ->on('designs')
            
            ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('desigen_revceive_detail');
    }
};
