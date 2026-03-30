<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== Fix Image Paths ===\n";

// Get all items with tmp paths
$items = \App\Models\Item::where('image', 'like', 'C:\xampp\tmp\%')->get();

foreach ($items as $item) {
    echo "Fixing item {$item->id}: {$item->name}\n";
    
    // Remove the tmp path and set to null
    $item->image = null;
    $item->save();
    
    echo "  - Image path cleared\n";
}

echo "\n=== Clean Complete ===\n";
echo "Now add new items with proper image upload.\n";
