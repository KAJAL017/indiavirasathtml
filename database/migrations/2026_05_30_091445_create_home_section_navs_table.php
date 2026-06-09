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
        Schema::create('home_section_navs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->string('badge_text', 50)->nullable();
            $table->string('image_url')->nullable();
            $table->string('mobile_image_url')->nullable();
            $table->enum('type', [
                'category',
                'collection',
                'featured_products',
                'bestseller',
                'sale',
                'new_arrivals',
                'custom_url'
            ])->default('custom_url');
            $table->unsignedBigInteger('linked_id')->nullable()->comment('ID of category or collection');
            $table->string('custom_url')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('status')->default(true);
            $table->boolean('open_in_new_tab')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->index('type');
            $table->index('status');
            $table->index('sort_order');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('home_section_navs');
    }
};
