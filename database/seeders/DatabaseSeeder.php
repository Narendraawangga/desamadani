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

    /**
     * Seed the 3-tier account structure:
     * 1. Admin Desa Madani (web utama)
     * 2. Admin Desa Cantik (khusus BPS)
     * 3. Operator 6 Desa Binaan DESCAN (akses terkunci ke desanya masing-masing)
     */
    public function run(): void
    {
        // 1. Admin Desa Madani (Web Utama)
        User::updateOrCreate(
            ['email' => 'admin@desamadani.go.id'],
            [
                'name' => 'Admin Desa Madani',
                'password' => Hash::make('bps7408'),
                'role' => 'admin',
                'kecamatan' => null,
                'desa' => null,
            ]
        );

        // Alias kompatibilitas admin utama lama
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

        // 2. Admin Desa Cantik (Khusus BPS)
        User::updateOrCreate(
            ['email' => 'admin.bps@descan.bps.go.id'],
            [
                'name' => 'Admin Desa Cantik (BPS Kolaka Utara)',
                'password' => Hash::make('BpsKolut2026!'),
                'role' => 'admin_bps',
                'kecamatan' => null,
                'desa' => null,
            ]
        );

        // 3. Akun Masing-Masing 6 Desa Binaan DESCAN (Hanya akses desanya sendiri)
        $descanVillages = [
            [
                'name' => 'Operator Desa Kamisi',
                'email' => 'admin.kamisi@descan.bps.go.id',
                'password' => 'Kamisi2026!',
                'kecamatan' => 'KODEOHA',
                'desa' => 'KAMISI',
            ],
            [
                'name' => 'Operator Desa Koroha',
                'email' => 'admin.koroha@descan.bps.go.id',
                'password' => 'Koroha2026!',
                'kecamatan' => 'KODEOHA',
                'desa' => 'KOROHA',
            ],
            [
                'name' => 'Operator Kelurahan Mala-Mala',
                'email' => 'admin.malamala@descan.bps.go.id',
                'password' => 'Malamala2026!',
                'kecamatan' => 'KODEOHA',
                'desa' => 'MALA-MALA',
            ],
            [
                'name' => 'Operator Desa Lapolu',
                'email' => 'admin.lapolu@descan.bps.go.id',
                'password' => 'Lapolu2026!',
                'kecamatan' => 'TIWU',
                'desa' => 'LAPOLU',
            ],
            [
                'name' => 'Operator Desa Tanggeawo',
                'email' => 'admin.tanggeawo@descan.bps.go.id',
                'password' => 'Tanggeawo2026!',
                'kecamatan' => 'TIWU',
                'desa' => 'TANGGEAWO',
            ],
            [
                'name' => 'Operator Desa Mattiro Bulu',
                'email' => 'admin.mattirobulu@descan.bps.go.id',
                'password' => 'Mattirobulu2026!',
                'kecamatan' => 'TIWU',
                'desa' => 'MATTIRO BULU',
            ],
        ];

        foreach ($descanVillages as $village) {
            User::updateOrCreate(
                ['email' => $village['email']],
                [
                    'name' => $village['name'],
                    'password' => Hash::make($village['password']),
                    'role' => 'operator_desa',
                    'kecamatan' => $village['kecamatan'],
                    'desa' => $village['desa'],
                ]
            );

            // 4. 3 Akun Agent Desa per Desa Binaan (Microlearning & LKE)
            $slug = strtolower(str_replace([' ', '-'], '', $village['desa']));
            $villageLabel = ucwords(strtolower($village['desa']));
            $prefix = $slug === 'malamala' ? 'Kelurahan Mala-Mala' : ('Desa ' . $villageLabel);
            $agentPass = 'Agen' . $village['password'];
            for ($agentNo = 1; $agentNo <= 3; $agentNo++) {
                User::updateOrCreate(
                    ['email' => "agen{$agentNo}.{$slug}@descan.bps.go.id"],
                    [
                        'name' => "Agent {$agentNo} {$prefix}",
                        'password' => Hash::make($agentPass),
                        'role' => 'agen_desa',
                        'kecamatan' => $village['kecamatan'],
                        'desa' => $village['desa'],
                    ]
                );
            }
        }

        \App\Http\Controllers\AdminController::seedBaselineDescanPublicContents();
        \App\Http\Controllers\AdminController::seedBaselineDescanGalleryItems();
    }
}