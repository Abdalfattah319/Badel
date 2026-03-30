<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== Image Path Test ===\n";

// Get items with images
$items = \App\Models\Item::whereNotNull('image')->limit(3)->get();

foreach ($items as $item) {
    echo "\nItem ID: {$item->id}\n";
    echo "Name: {$item->name}\n";
    echo "Image Path: {$item->image}\n";
    
    // Check if file exists
    $fullPath = storage_path('app/public/' . $item->image);
    echo "Full Path: {$fullPath}\n";
    echo "File Exists: " . (file_exists($fullPath) ? 'YES' : 'NO') . "\n";
    
    // Check public path
    $publicPath = public_path('storage/' . $item->image);
    echo "Public Path: {$publicPath}\n";
    echo "Public File Exists: " . (file_exists($publicPath) ? 'YES' : 'NO') . "\n";
    
    // Asset URL
    $assetUrl = asset('storage/' . $item->image);
    echo "Asset URL: {$assetUrl}\n";
}

echo "\n=== Storage Link Test ===\n";
echo "Storage link exists: " . (is_link(public_path('storage')) ? 'YES' : 'NO') . "\n";
if (is_link(public_path('storage'))) {
    echo "Storage link target: " . readlink(public_path('storage')) . "\n";
}

echo "\n=== Test Complete ===\n";
