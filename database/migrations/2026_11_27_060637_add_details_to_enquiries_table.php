<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('enquiries', function (Blueprint $table) {
            $table->foreignId('business_id')
                ->after('id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('website_id')
                ->after('business_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('customer_name')->after('website_id');
            $table->string('email')->nullable();
            $table->string('phone', 20)->nullable();
            $table->text('message');
            $table->string('status')->default('new');

            $table->index(['business_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::table('enquiries', function (Blueprint $table) {
            $table->dropIndex(['business_id', 'status']);

            $table->dropForeign(['business_id']);
            $table->dropForeign(['website_id']);

            $table->dropColumn([
                'business_id',
                'website_id',
                'customer_name',
                'email',
                'phone',
                'message',
                'status',
            ]);
        });
    }
};