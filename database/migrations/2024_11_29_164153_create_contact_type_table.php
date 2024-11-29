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
        Schema::create('contact_type', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('chart_of_account_id');  // Ensure this is unique
            $table->string('name')->nullable()->unique(); 
            $table->timestamps();
            $table->softDeletes();

        //     $table->foreign('chart_of_account_id')
        //   ->references('account_id')
        //   ->on('chart_of_accounts')
        //   ->onDelete('cascade'); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_type');
    }
};
