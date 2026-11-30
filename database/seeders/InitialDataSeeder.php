<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Carrier;
use Illuminate\Support\Facades\Hash;

class InitialDataSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat akun Customer untuk pengujian
        User::updateOrCreate(
            ['email' => 'customer@rmtrace.test'],
            [
                'name' => 'RM Trace Customer',
                'password' => Hash::make('Customer123!'),
                'role' => 'customer',
            ]
        );

        // Membuat data Carrier
        $carriers = [
            [
                'name' => 'DHL Express',
                'code' => 'DHL',
                'contact_email' => 'contact@dhl.com',
                'phone' => '0800 1 333 333',
                'website' => 'https://www.dhl.com',
                'is_active' => true,
            ],
            [
                'name' => 'FedEx',
                'code' => 'FEDEX',
                'contact_email' => 'contact@fedex.com',
                'phone' => '+62 21 278 99823',
                'website' => 'https://www.fedex.com',
                'is_active' => true,
            ],
            [
                'name' => 'UPS',
                'code' => 'UPS',
                'contact_email' => 'contact@ups.com',
                'phone' => '0807-1-877-877',
                'website' => 'https://www.ups.com',
                'is_active' => true,
            ],
        ];

        foreach ($carriers as $carrier) {
            Carrier::updateOrCreate(
                ['code' => $carrier['code']],
                $carrier
            );
        }
    }
}
