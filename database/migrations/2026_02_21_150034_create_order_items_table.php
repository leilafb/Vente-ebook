<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('ebook_id')->constrained('ebooks')->restrictOnDelete();

            $table->decimal('unit_price', 10, 2)->default(0);
            $table->string('currency', 8)->default(config('referrals.currency', 'TND'));

            $table->timestamps();

            $table->unique(['order_id', 'ebook_id']); // éviter doublons dans une commande
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};