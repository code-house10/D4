<?php
use App\Models\User;
use Illuminate\Support\Facades\Hash;

$user = User::firstOrCreate(
    ['email' => 'admin@example.com'],
    [
        'name' => 'Admin User',
        'password' => Hash::make('password')
    ]
);

$user->is_admin = true;
$user->password = Hash::make('password'); // Ensure password is set if user already existed
$user->save();

echo "Admin user ready: admin@example.com / password\n";
