<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('websites', function (Blueprint $table) {
            $table->id();

            $table->foreignId('business_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->string('slug')->unique();

            $table->string('title')->nullable();
            $table->string('status')->default('draft');

            $table->string('theme')->default('modern');

            $table->json('seo_data')->nullable();

            $table->timestamp('published_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('websites');
    }
};