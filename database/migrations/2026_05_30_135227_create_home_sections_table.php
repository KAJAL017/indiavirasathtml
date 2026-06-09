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
        Schema::create('home_sections', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->string('subtitle')->nullable();
            $table->string('type'); // product_grid, banner, arch_links, vivah_edit, instagram, trust_badges, reels
            $table->foreignId('collection_id')->nullable()->constrained('collections')->onDelete('set null');
            $table->string('banner_url')->nullable();
            $table->string('mobile_banner_url')->nullable();
            $table->string('link_url')->nullable();
            $table->json('content')->nullable(); // For labels, icons, multiple links, etc.
            $table->integer('sort_order')->default(0);
            $table->boolean('status')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('home_sections');
    }
};
