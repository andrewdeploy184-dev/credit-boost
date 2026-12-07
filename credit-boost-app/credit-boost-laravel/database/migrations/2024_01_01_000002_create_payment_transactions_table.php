<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_transactions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('transaction_reference')->unique();
            $table->foreignUuid('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('phone_number');
            $table->foreignUuid('limit_option_id')->constrained('limit_options')->restrictOnDelete();
            $table->integer('amount');
            $table->integer('fee_amount');
            $table->string('mpesa_receipt_number')->nullable();
            $table->string('merchant_request_id')->nullable();
            $table->string('checkout_request_id')->nullable();
            $table->enum('status', ['PENDING', 'SUCCESS', 'FAILED', 'CANCELLED', 'TIMEOUT'])->default('PENDING');
            $table->string('result_code')->nullable();
            $table->text('result_description')->nullable();
            $table->timestamps();
            
            $table->index('transaction_reference');
            $table->index('phone_number');
            $table->index('checkout_request_id');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_transactions');
    }
};
