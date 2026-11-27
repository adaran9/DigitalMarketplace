<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wallet_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            // deposit (+), earning (+), refund (+), withdrawal (-), purchase (-)
            $table->string('type', 20)->index();
            $table->decimal('amount', 10, 2);             // signed: credits > 0, debits < 0
            $table->string('status', 20)->default('pending')->index(); // pending, completed, failed, cancelled
            $table->string('method', 20)->nullable();     // test, stripe, wallet, system
            $table->string('reference')->nullable()->index();
            $table->json('meta')->nullable();             // payout details, order number, ...
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wallet_transactions');
    }
};
