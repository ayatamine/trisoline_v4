<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('settings', 'intro_sliding_words_ar')) {
            Schema::table('settings', function (Blueprint $table): void {
                $table->mediumText('intro_sliding_words_ar')->nullable();
            });
        }
    }

    public function down(): void
    {
        // Preserve imported content and columns that existed before this migration.
    }
};
