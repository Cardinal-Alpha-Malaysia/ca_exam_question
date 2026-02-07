<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('investments', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->primary();
            $table->uuid('uid')->nullable();
            $table->date('start_date')->nullable();
            $table->decimal('capital_amount', 18, 4)->nullable();
            $table->string('status')->nullable();
            $table->unsignedBigInteger('fund_id');
            $table->unsignedBigInteger('investor_id');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('investments');
    }
};
