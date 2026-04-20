<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // إنشاء حساب الأدمن الخاص بك
        User::create([
            'name' => 'Ahmad Admin',
            'email' => 'ahmad@gmail.com',
            'password' => Hash::make('00000000'), // كلمة السر اللي طلبتها
            'is_admin' => 1, // عشان الميدل وير يعرف إنك أدمن
        ]);

        // (اختياري) إنشاء مستخدم عادي للتجربة
        User::create([
            'name' => 'Test User',
            'email' => 'user@gmail.com',
            'password' => Hash::make('12345678'),
            'is_admin' => 0,
        ]);
    }
}
