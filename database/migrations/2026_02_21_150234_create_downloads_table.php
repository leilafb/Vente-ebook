<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('downloads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('ebook_id')->constrained('ebooks')->restrictOnDelete();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();

            $table->string('token', 80)->unique();
            $table->timestamp('expires_at')->nullable();

            $table->unsignedInteger('download_count')->default(0);
            $table->unsignedInteger('max_downloads')->default((int) config('referrals.download_max', 3));

            $table->timestamps();

            // 1 token par user/ebook/order (tu peux adapter)
            $table->unique(['user_id', 'ebook_id', 'order_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('downloads');
    }
};