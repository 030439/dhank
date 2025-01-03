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
        Schema::create('inventories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('design_id')->default(0);
            $table->bigInteger('opening_qty')->default(0); // Limit precision if needed
            $table->bigInteger('converted_qty')->default(0); // Limit precision if needed
            $table->bigInteger('total_qty')->default(0);
            $table->bigInteger('opening_cost', 10, 2)->default(0);
            $table->bigInteger('avg_cost', 10, 2)->default(0);
            $table->string('type')->default('0'); // Default to string with '0'
            $table->unsignedBigInteger('unit_id')->nullable()->default(0); // Foreign key column
            $table->date('edate');
            $table->timestamps();
            $table->softDeletes();
    
            $table->foreign('unit_id')
                ->references('id')
                ->on('units')
                ->onDelete('cascade'); // Cascade delete
        });
    }
    

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventories');
    }
};
