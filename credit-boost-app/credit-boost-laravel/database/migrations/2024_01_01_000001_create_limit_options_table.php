<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('limit_options', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->integer('limit_amount');
            $table->integer('fee_amount');
            $table->boolean('popular')->default(false);
            $table->boolean('available')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
            
            $table->index('sort_order');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('limit_options');
    }
};
