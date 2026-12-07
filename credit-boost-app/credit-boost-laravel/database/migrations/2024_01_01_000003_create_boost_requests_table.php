<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boost_requests', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('transaction_id')->unique()->constrained('payment_transactions')->restrictOnDelete();
            $table->foreignUuid('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->integer('requested_limit');
            $table->foreignUuid('limit_option_id')->constrained('limit_options')->restrictOnDelete();
            $table->enum('status', ['PENDING', 'PROCESSING', 'APPROVED', 'REJECTED', 'COMPLETED'])->default('PENDING');
            $table->timestamps();
            
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('boost_requests');
    }
};
