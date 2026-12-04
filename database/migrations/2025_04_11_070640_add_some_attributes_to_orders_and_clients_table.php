<?php

use App\Models\User;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->foreignIdFor(User::class, 'moderated_by')->nullable();
        });
        Schema::table('orders', function (Blueprint $table) {
            $table->float('commission_percentage')->default(3);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropColumn('moderated_by');
        });
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('commission_percentage');
        });
    }
};
