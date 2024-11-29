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
        Schema::create('chart_of_accounts', function (Blueprint $table) {
            $table->integer('account_id');
            $table->string('account_code')->nullable()->unique();  // Ensure this is unique
            $table->string('account_name')->nullable()->unique(); 
            $table->string('account_type');
            $table->integer('opening_balance');
            $table->string('opening_balance_type');
            $table->integer('parent_account_id')->nullable(); // Ensure matching data type and allow null
            $table->timestamps();
            $table->softDeletes();

            

        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chart_of_accounts');
    }
};
