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
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_id');
            $table->date('edate');
            $table->bigInteger('tcharges',10,2);
            $table->string('saleType');
            $table->bigInteger('gtotal',10,2);
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('customer_id')
            ->references('id')
            ->on('contacts')
            ->onDelete('cascade'); // Cascade delete
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
