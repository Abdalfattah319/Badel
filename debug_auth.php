<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== Auth Debug Test ===\n";

// Test if auth system is working
echo "Auth Check: " . (auth()->check() ? 'Logged In' : 'Not Logged In') . "\n";
echo "Auth ID: " . (auth()->id() ?? 'null') . "\n";

// Check session
echo "Session ID: " . session()->getId() . "\n";

// Check if user exists in database
$users = DB::table('users')->limit(3)->get();
echo "\nUsers in database:\n";
foreach ($users as $user) {
    echo "  - ID: {$user->id}, Name: {$user->name}, Email: {$user->email}\n";
}

// Test login with first user
if ($users->count() > 0) {
    $firstUser = $users->first();
    echo "\nTesting login with user ID: {$firstUser->id}\n";
    
    // Try to login manually
    auth()->loginUsingId($firstUser->id);
    
    echo "After manual login:\n";
    echo "Auth Check: " . (auth()->check() ? 'Logged In' : 'Not Logged In') . "\n";
    echo "Auth ID: " . (auth()->id() ?? 'null') . "\n";
    echo "Auth User: " . (auth()->user()->name ?? 'null') . "\n";
}

echo "\n=== Test Complete ===\n";
