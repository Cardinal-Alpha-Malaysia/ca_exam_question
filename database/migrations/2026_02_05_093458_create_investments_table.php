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
        Schema::create('investments', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->primary();
            $table->string('uid');
            $table->date('start_date');
            $table->decimal('capital_amount', 15, 2);
            $table->string('status');
            $table->unsignedBigInteger('fund_id');
            $table->unsignedBigInteger('investor_id');
            $table->timestamps();

            $table->foreign('fund_id')->references('id')->on('funds');
            $table->foreign('investor_id')->references('id')->on('investors');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('investments');
    }
};
