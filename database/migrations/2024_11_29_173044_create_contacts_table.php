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
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('type'); 
            $table->string('code'); 
            $table->string('name'); 
            $table->string('phone'); 
            $table->string('address'); 
            $table->string('cnic')->nullable(); 
            $table->string('comapny_name')->nullable(); 
            $table->integer('opening_balance'); 
            $table->string('opening_balance_type'); 
            $table->timestamps();
            $table->softDeletes();
            //feorign id type for connection with contact type table
            $table->foreign('type')
            ->references('account_id')
            ->on('chart_of_accounts')
            ->onDelete('cascade'); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};
