<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Clear existing data to allow making product_id required without errors
        DB::table('home_reels')->truncate();

        Schema::table('home_reels', function (Blueprint $table) {
            $table->dropColumn(['title', 'image_url', 'price', 'link_url']);
        });

        Schema::table('home_reels', function (Blueprint $table) {
            $table->unsignedBigInteger('product_id')->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('home_reels', function (Blueprint $table) {
            $table->string('title')->nullable();
            $table->string('image_url')->nullable();
            $table->string('price')->nullable();
            $table->string('link_url')->nullable();
            $table->unsignedBigInteger('product_id')->nullable()->change();
        });
    }
};
