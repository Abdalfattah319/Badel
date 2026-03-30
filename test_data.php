<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// إنشاء مستخدم اختبار
$user = App\Models\User::first();
if (!$user) {
    $user = App\Models\User::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => Hash::make('password')
    ]);
}

echo "User ID: " . $user->id . "\n";

// إنشاء سلعة اختبار
$item = new App\Models\Item();
$item->name = 'هاتف ذكي';
$item->description = 'هاتف جيد جداً بحالة ممتازة';
$item->condition = 'used';
$item->user_id = $user->id;
$item->image = 'items/sample.jpg';
$item->save();

echo "Test data created successfully!\n";
