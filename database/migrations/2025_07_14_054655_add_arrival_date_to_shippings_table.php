<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('shippings', function (Blueprint $table) {
            $table->date('arrival_date')->nullable();
            $table->dropColumn('delivery_duration');
            $table->integer('delivery_duration_days')
            ->storedAs('DATEDIFF(arrival_date, start_date)')
            ->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shippings', function (Blueprint $table) {
            $table->dropColumn('arrival_date');
            $table->integer('delivery_duration');//
            $table->dropColumn('delivery_duration_days');//
        });
    }
};
