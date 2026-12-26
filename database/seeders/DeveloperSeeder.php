<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DeveloperSeeder extends Seeder
{
    /**
     * Membuat atau memastikan akun default Developer aktif tersedia.
     */
    public function run(): void
    {
        $email = env('DEVELOPER_EMAIL', 'developer@gmail.com');
        $password = env('DEVELOPER_PASSWORD', 'developertkb');

        User::updateOrCreate(
            ['email' => $email],
            [
                'nama'              => 'Developer',
                'password'          => Hash::make($password),
                'nomor_telepon'     => '-',
                'status'            => 'Aktif',
                'role'              => 'Developer',
                'is_invoice_signer' => false,
            ]
        );
    }
}
