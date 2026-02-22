<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ebooks', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('author')->nullable();
            $table->longText('description')->nullable();

            $table->decimal('price', 10, 2)->default(0);
            $table->string('currency', 8)->default(config('referrals.currency', 'TND'));

            $table->string('cover_path')->nullable();   // public
            $table->string('file_path')->nullable();    // private
            $table->string('preview_path')->nullable(); // public

            $table->enum('status', ['draft', 'published'])->default('draft');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ebooks');
    }
};