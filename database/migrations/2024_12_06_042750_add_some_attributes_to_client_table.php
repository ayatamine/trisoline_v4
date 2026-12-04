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
        Schema::table('clients', function (Blueprint $table) {
            $table->string('phone_number', 255)->nullable();
            $table->string('country', 255)->nullable();
            $table->string('city', 255)->nullable();
            $table->unsignedInteger('zip_code')->nullable();
            $table->string(column: 'full_address')->virtualAs('concat(phone_number, \' \', country, \' \', zip_code)');
            $table->string('commercial_register_number')->nullable();
            $table->string('tax_number')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropColumn('full_address');
            $table->dropColumn([
                'phone_number',
                'country',
                'city',
                'zip_code',
                'commercial_register_number',
                'tax_number'
            ]);
        });
    }
};
