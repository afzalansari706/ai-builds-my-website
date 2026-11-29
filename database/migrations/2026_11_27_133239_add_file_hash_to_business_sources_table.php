<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('business_sources', function (Blueprint $table) {
            $table->string('file_hash', 64)->nullable()->after('storage_path');

            $table->unique(
                ['business_id', 'file_hash'],
                'business_sources_business_file_hash_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('business_sources', function (Blueprint $table) {
            $table->dropUnique('business_sources_business_file_hash_unique');
            $table->dropColumn('file_hash');
        });
    }
};