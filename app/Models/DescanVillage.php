<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

/**
 * Dynamic DESCAN binaan village registry.
 */
class DescanVillage extends Model
{
    protected $table = 'descan_villages';

    protected $fillable = [
        'slug',
        'name',
        'kecamatan',
        'year',
        'pillar',
        'description',
        'hero_image',
        'is_active',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * Return the 6 baseline DESCAN villages.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function baselineDefaults(): array
    {
        return [
            [
                'slug' => 'kamisi',
                'name' => 'Desa Kamisi',
                'kecamatan' => 'KODEOHA',
                'year' => 2027,
                'pillar' => 'Desa Pesisir • Kec. Kodeoha',
                'description' => 'Desa Kamisi merupakan salah satu sentra perikanan tangkap ikan teri tradisional unggulan di kawasan pesisir Teluk Bone.',
                'hero_image' => '/images/desa/kamisi.jpg',
                'sort_order' => 1,
            ],
            [
                'slug' => 'koroha',
                'name' => 'Desa Koroha',
                'kecamatan' => 'KODEOHA',
                'year' => 2027,
                'pillar' => 'Desa Pesisir & Kebun • Kec. Kodeoha',
                'description' => 'Desa Koroha merupakan wilayah pesisir di Kecamatan Kodeoha yang memadukan potensi perikanan laut Teluk Bone dengan sektor agraris.',
                'hero_image' => '/images/desa/koroha.jpg',
                'sort_order' => 2,
            ],
            [
                'slug' => 'malamala',
                'name' => 'Kelurahan Mala-Mala',
                'kecamatan' => 'KODEOHA',
                'year' => 2027,
                'pillar' => 'Ibukota Kecamatan • Kec. Kodeoha',
                'description' => 'Kelurahan Mala-Mala merupakan pusat pemerintahan sekaligus simpul utama layanan administrasi publik di Kecamatan Kodeoha.',
                'hero_image' => '/images/desa/malamala.jpg',
                'sort_order' => 3,
            ],
            [
                'slug' => 'lapolu',
                'name' => 'Desa Lapolu',
                'kecamatan' => 'TIWU',
                'year' => 2027,
                'pillar' => 'Desa Perbukitan • Kec. Tiwu',
                'description' => 'Desa Lapolu merupakan wilayah dataran tinggi di Kecamatan Tiwu yang menonjol dengan hasil perkebunan cengkeh, kakao, dan minyak atsiri nilam.',
                'hero_image' => '/images/desa/lapolu.jpg',
                'sort_order' => 4,
            ],
            [
                'slug' => 'tanggeawo',
                'name' => 'Desa Tanggeawo',
                'kecamatan' => 'TIWU',
                'year' => 2027,
                'pillar' => 'Sentra Pertanian • Kec. Tiwu',
                'description' => 'Desa Tanggeawo merupakan desa agraris subur di Kecamatan Tiwu dengan komoditas utama perkebunan kakao rakyat dan hortikultura.',
                'hero_image' => '/images/desa/tanggeawo.jpg',
                'sort_order' => 5,
            ],
            [
                'slug' => 'mattirobulu',
                'name' => 'Desa Mattiro Bulu',
                'kecamatan' => 'TIWU',
                'year' => 2027,
                'pillar' => 'Desa Dataran Tinggi • Kec. Tiwu',
                'description' => 'Desa Mattiro Bulu merupakan desa berpanorama perbukitan asri dengan sumber mata air alami, penyulingan nilam, dan perkebunan produktif.',
                'hero_image' => '/images/desa/mattirobulu.jpg',
                'sort_order' => 6,
            ],
        ];
    }

    /**
     * Seed baseline villages into descan_villages if the table is empty.
     */
    public static function seedBaselineIfEmpty(): void
    {
        if (!Schema::hasTable('descan_villages')) {
            return;
        }
        if (self::query()->exists()) {
            return;
        }
        foreach (self::baselineDefaults() as $item) {
            self::firstOrCreate(['slug' => $item['slug']], $item);
        }
    }
}
