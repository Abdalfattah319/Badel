<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== Update Item Images ===\n";

// Get items with null or tmp images
$items = \App\Models\Item::where(function($query) {
    $query->whereNull('image')
          ->orWhere('image', 'like', 'C:\xampp\tmp\%');
})->get();

// Get available images from storage
$imageFiles = glob('storage/app/public/items/*.{jpg,jpeg,png,gif}', GLOB_BRACE);
$availableImages = array_map(function($file) {
    return 'items/' . basename($file);
}, $imageFiles);

echo "Available images:\n";
foreach ($availableImages as $img) {
    echo "  - $img\n";
}

echo "\nUpdating items...\n";
$imageIndex = 0;
foreach ($items as $item) {
    if ($imageIndex < count($availableImages)) {
        $item->image = $availableImages[$imageIndex];
        $item->save();
        echo "  - Item {$item->id} ({$item->name}) -> {$item->image}\n";
        $imageIndex++;
    }
}

echo "\n=== Update Complete ===\n";
