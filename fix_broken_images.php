<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Collection;
use App\Models\Category;

$validImages = [
    'https://indianvirasat.com/cdn/shop/files/2_05a7c57e-c66f-46db-a3eb-4753df303884.png',
    'https://indianvirasat.com/cdn/shop/files/3_d2869b22-9007-4ec1-bdc9-8b79ad718f85.png',
    'https://indianvirasat.com/cdn/shop/files/4_677f5f7e-c75c-4206-8c4a-67a99607f7f8.png',
    'https://indianvirasat.com/cdn/shop/files/5_f63e6e16-7d63-4903-b09e-76f827e69d95.png',
    'https://indianvirasat.com/cdn/shop/files/6_b59f7b15-9988-466d-979d-3e6f85108a94.png',
    'https://indianvirasat.com/cdn/shop/files/7_f59c8646-608b-4b2a-8742-c6c7476834b6.png',
    'https://indianvirasat.com/cdn/shop/files/8_c33b7454-780c-43f5-b286-9a28c5a2c161.png',
    'https://indianvirasat.com/cdn/shop/files/9_c8b60384-9694-4638-9271-e9753e1a8b6a.png',
];

echo "Updating Collections...\n";
$collections = Collection::all();
foreach ($collections as $index => $collection) {
    // Only update if it's an unsplash image or broken
    if (str_contains($collection->image_url, 'unsplash.com') || empty($collection->image_url)) {
        $collection->image_url = $validImages[$index % count($validImages)];
        $collection->save();
        echo "Updated Collection: {$collection->name}\n";
    }
}

echo "Updating Categories...\n";
$categories = Category::all();
foreach ($categories as $index => $category) {
    if (str_contains($category->image_url, 'unsplash.com') || empty($category->image_url)) {
        $category->image_url = $validImages[$index % count($validImages)];
        $category->save();
        echo "Updated Category: {$category->name}\n";
    }
}

echo "Done!\n";
