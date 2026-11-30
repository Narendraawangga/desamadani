<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class DesaCantikMonografi extends Model
{
    protected $table = 'desa_cantik_monografis';

    protected $fillable = [
        'slug',
        'nama_desa',
        'kecamatan',
        'status_wilayah',
        'data',
    ];

    protected $casts = [
        'data' => 'array',
    ];

    /**
     * Default list of 6 Desa Cantik slugs in order.
     */
    public static function getDesaSlugs(): array
    {
        return ['kamisi', 'koroha', 'malamala', 'lapolu', 'tanggeawo', 'mattirobulu'];
    }

    /**
     * Load JSON fallback file from database/data/desacan_monografi.json.
     */
    public static function getJsonFallback(): array
    {
        $path = database_path('data/desacan_monografi.json');
        if (file_exists($path)) {
            $content = file_get_contents($path);
            return json_decode($content, true) ?: [];
        }
        return [];
    }

    /**
     * Retrieve all 6 Desa Cantik monographs, seamlessly falling back to JSON.
     */
    public static function getAllDesa(): array
    {
        $fallback = self::getJsonFallback();

        if (!Schema::hasTable('desa_cantik_monografis')) {
            return $fallback;
        }

        try {
            $records = self::all()->keyBy('slug');
            $result = [];

            foreach (self::getDesaSlugs() as $slug) {
                if (isset($records[$slug])) {
                    $row = $records[$slug];
                    $data = $row->data ?? [];
                    $data['nama_desa'] = $row->nama_desa;
                    $data['kecamatan'] = $row->kecamatan;
                    $data['status_wilayah'] = $row->status_wilayah;
                    $result[$slug] = $data;
                } elseif (isset($fallback[$slug])) {
                    $result[$slug] = $fallback[$slug];
                }
            }

            return $result;
        } catch (\Throwable $e) {
            return $fallback;
        }
    }

    /**
     * Retrieve monograph for a single village by slug.
     */
    public static function getDesa(string $slug): ?array
    {
        $all = self::getAllDesa();
        return $all[$slug] ?? null;
    }

    /**
     * Save / Update a village's monograph in database and mirror to JSON file.
     */
    public static function saveDesa(string $slug, array $data): array
    {
        $slug = strtolower(trim($slug));
        $namaDesa = $data['nama_desa'] ?? ucwords($slug);
        $kecamatan = $data['kecamatan'] ?? 'Kodeoha';
        $statusWilayah = $data['status_wilayah'] ?? 'Desa';

        if (Schema::hasTable('desa_cantik_monografis')) {
            self::updateOrCreate(
                ['slug' => $slug],
                [
                    'nama_desa' => $namaDesa,
                    'kecamatan' => $kecamatan,
                    'status_wilayah' => $statusWilayah,
                    'data' => $data,
                ]
            );
        }

        // Mirror to local JSON file for portability
        $jsonPath = database_path('data/desacan_monografi.json');
        $all = self::getJsonFallback();
        $all[$slug] = $data;
        $dir = dirname($jsonPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        file_put_contents($jsonPath, json_encode($all, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        return $data;
    }
}

