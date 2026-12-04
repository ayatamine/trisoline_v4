<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // The October Filament migration owns the same five permission tables.
        // Keep this migration ID for databases where it has already been recorded.
    }

    public function down(): void
    {
        // The October migration is responsible for rolling back those tables.
    }
};
