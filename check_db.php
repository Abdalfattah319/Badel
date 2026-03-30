<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== Database Connection Test ===\n";

try {
    // Test database connection
    $pdo = DB::connection()->getPdo();
    echo "✅ Database connected successfully!\n";
    
    // Get database name
    $databaseName = DB::connection()->getDatabaseName();
    echo "📊 Database Name: " . $databaseName . "\n";
    
    // Test table existence
    $tables = DB::select("SHOW TABLES");
    echo "📋 Tables in database:\n";
    foreach ($tables as $table) {
        $tableName = array_values((array)$table)[0];
        echo "  - " . $tableName . "\n";
    }
    
    // Test data counts
    echo "\n📈 Data Counts:\n";
    echo "  - Users: " . DB::table('users')->count() . "\n";
    echo "  - Items: " . DB::table('items')->count() . "\n";
    echo "  - Swap Requests: " . DB::table('swap_requests')->count() . "\n";
    
    // Test sample query
    $users = DB::table('users')->limit(3)->get();
    echo "\n👥 Sample Users:\n";
    foreach ($users as $user) {
        echo "  - ID: {$user->id}, Name: {$user->name}, Email: {$user->email}\n";
    }
    
    $items = DB::table('items')->limit(3)->get();
    echo "\n📦 Sample Items:\n";
    foreach ($items as $item) {
        echo "  - ID: {$item->id}, Name: {$item->name}, User ID: {$item->user_id}\n";
    }
    
} catch (Exception $e) {
    echo "❌ Database connection failed: " . $e->getMessage() . "\n";
}

echo "\n=== Test Complete ===\n";
