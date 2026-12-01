<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // 1. Akun Administrator BPS (Mencakup Semua 15 Kecamatan & 133 Desa)
        User::updateOrCreate(
            ['email' => 'admin@bps.go.id'],
            [
                'name' => 'Administrator Desa Madani',
                'password' => Hash::make('bps7408'),
                'role' => 'admin',
                'kecamatan' => null,
                'desa' => null,
            ]
        );

        // 2. Akun Operator Khusus 6 Desa Binaan Desa Cantik (DESCAN 2026)
        $desaBinaan = [
            [
                'name' => 'Operator Desa Kamisi',
                'email' => 'desa.kamisi.kodeoha@kolut.go.id',
                'kecamatan' => 'KODEOHA',
                'desa' => 'KAMISI',
            ],
            [
                'name' => 'Operator Desa Koroha',
                'email' => 'desa.koroha.kodeoha@kolut.go.id',
                'kecamatan' => 'KODEOHA',
                'desa' => 'KOROHA',
            ],
            [
                'name' => 'Operator Kelurahan Mala-Mala',
                'email' => 'desa.malamala.kodeoha@kolut.go.id',
                'kecamatan' => 'KODEOHA',
                'desa' => 'MALA-MALA',
            ],
            [
                'name' => 'Operator Desa Lapolu',
                'email' => 'desa.lapolu.tiwu@kolut.go.id',
                'kecamatan' => 'TIWU',
                'desa' => 'LAPOLU',
            ],
            [
                'name' => 'Operator Desa Tanggeawo',
                'email' => 'desa.tanggeawo.tiwu@kolut.go.id',
                'kecamatan' => 'TIWU',
                'desa' => 'TANGGEAWO',
            ],
            [
                'name' => 'Operator Desa Mattiro Bulu',
                'email' => 'desa.mattirobulu.tiwu@kolut.go.id',
                'kecamatan' => 'TIWU',
                'desa' => 'MATTIRO BULU',
            ],
        ];

        // Bersihkan operator desa non-binaan agar fokus tepat 6 desa binaan
        $validEmails = array_column($desaBinaan, 'email');
        User::where('role', 'operator_desa')->whereNotIn('email', $validEmails)->delete();

        foreach ($desaBinaan as $db) {
            User::updateOrCreate(
                ['email' => $db['email']],
                [
                    'name' => $db['name'],
                    'password' => Hash::make('bps7408'),
                    'role' => 'operator_desa',
                    'kecamatan' => $db['kecamatan'],
                    'desa' => $db['desa'],
                    'phone' => null,
                ]
            );
        }
    }
}
