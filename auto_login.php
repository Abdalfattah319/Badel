<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Auto-login first user for testing
$user = \App\Models\User::first();
if ($user) {
    auth()->login($user);
    echo "Auto-logged in as: {$user->name} ({$user->email})\n";
    echo "User ID: {$user->id}\n";
} else {
    echo "No users found in database!\n";
}
