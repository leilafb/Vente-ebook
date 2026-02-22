<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('referral_commissions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('referrer_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('referred_user_id')->constrained('users')->cascadeOnDelete();

            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->unique('order_id'); // 1 commission max par commande

            $table->decimal('amount', 10, 2)->default(0);
            $table->string('currency', 8)->default(config('referrals.currency', 'TND'));

            $table->enum('status', ['pending', 'approved', 'paid', 'voided'])->default('pending');

            $table->timestamp('approved_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->string('payment_note')->nullable();

            $table->timestamps();

            $table->index(['referrer_user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('referral_commissions');
    }
};