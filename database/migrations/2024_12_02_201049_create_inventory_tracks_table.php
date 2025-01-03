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
        Schema::create('inventory_tracks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('inv_id')->nullable(); // Foreign key column
            $table->decimal('in',10,2)->default(0);
            $table->decimal('out',10,2)->default(0);
            $table->decimal('total_cost', 10, 2)->default(0);
            $table->string('narrtion');
            $table->unsignedBigInteger('entry_id');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_tracks');
    }
};
