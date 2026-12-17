<?php

namespace Database\Seeders;

use App\Models\Coupon;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@example.com'], [
            'name' => 'Admin', 'password' => Hash::make('admin123'), 'role' => 'Admin',
        ]);
        User::updateOrCreate(['email' => 'user@example.com'], [
            'name' => 'Demo User', 'password' => Hash::make('user12345'), 'role' => 'User',
        ]);

        $samples = [
            ['WELCOME10', 'Percentage', 10, now()->subDays(5), now()->addDays(30), 'Active'],
            ['FLAT100',   'Fixed',      100, now()->subDays(2), now()->addDays(10), 'Active'],
            ['OLD50',     'Percentage', 50, now()->subDays(60), now()->subDays(30), 'Active'],
            ['PAUSED20',  'Percentage', 20, now()->subDays(1), now()->addDays(20), 'Inactive'],
        ];
        foreach ($samples as [$code, $type, $val, $from, $to, $status]) {
            Coupon::updateOrCreate(['couponCode' => $code], [
                'discountType' => $type, 'discountValue' => $val,
                'validFrom' => $from->toDateString(), 'validUntil' => $to->toDateString(), 'status' => $status,
            ]);
        }
    }
}
