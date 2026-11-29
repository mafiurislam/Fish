<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('username', 'admin12345')
            ->orWhere('email', 'admin12345@aquatic.com')
            ->orWhere('id', 1)
            ->first();

        if (!$admin) {
            $admin = new User();
            $admin->email = 'admin12345@aquatic.com';
        }

        $admin->name = 'Admin';
        $admin->username = 'admin12345';
        $admin->phone = '8101606592';
        $admin->role = 'admin';
        $admin->password = Hash::make('admin123');
        $admin->is_active = true;
        $admin->save();

        echo "Admin user ready: Username = " . $admin->username . ", ID = " . $admin->id . PHP_EOL;
    }
}
