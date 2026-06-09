<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Modify enum to include 'brand'
        // Using raw SQL because change() on enum has issues with some DB drivers
        DB::statement("ALTER TABLE home_section_navs MODIFY COLUMN type ENUM('category', 'collection', 'brand', 'featured_products', 'bestseller', 'sale', 'new_arrivals', 'custom_url') DEFAULT 'custom_url'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE home_section_navs MODIFY COLUMN type ENUM('category', 'collection', 'featured_products', 'bestseller', 'sale', 'new_arrivals', 'custom_url') DEFAULT 'custom_url'");
    }
};
