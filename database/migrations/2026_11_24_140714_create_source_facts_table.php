<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('source_facts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('business_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->foreignId('business_source_id')
                  ->nullable()
                  ->constrained('business_sources')
                  ->nullOnDelete();

            $table->string('fact_key');
            $table->text('fact_value');

            $table->decimal('confidence', 5, 4)->nullable();

            $table->string('verification_status')
                  ->default('unverified');

            $table->boolean('is_user_confirmed')->default(false);

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['business_id', 'fact_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('source_facts');
    }
};