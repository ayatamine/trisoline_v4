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
        Schema::create('containers', function (Blueprint $table) {
            $table->id();
            $table->integer('number');
            $table->float('load_weight',20);
            $table->foreignId('shipping_id')->constrained()->references('id')->on('shippings')->cascadeOnDelete();
            $table->timestamps();
        });
        Schema::table('products', function (Blueprint $table) {
            $table->foreignId('container_id')->nullable()->references('id')->nullOnDelete()->on('containers');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('containers');
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign('products_container_id_foreign');
            $table->dropColumn('container_id');
        });
    }
};
