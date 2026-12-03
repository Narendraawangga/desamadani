<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Structured SQL record for each DESCAN village's public Profile Desa editor data.
 */
class DescanVillageProfile extends Model
{
    protected $table = 'descan_village_profiles';

    protected $fillable = [
        'desa_key',
        'title',
        'kecamatan',
        'hero_image',
        'intro',
        'has_tourism',
        'featured_places',
        'keunggulan',
        'penduduk',
        'kk',
        'luas',
        'dusun',
        'rt',
        'topografi',
        'komoditas',
        'ikm',
        'bumdes',
        'usia_chart',
        'video_title',
        'video_url',
        'updated_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'has_tourism' => 'boolean',
            'featured_places' => 'array',
            'keunggulan' => 'array',
            'penduduk' => 'integer',
            'kk' => 'integer',
            'dusun' => 'integer',
            'rt' => 'integer',
            'ikm' => 'integer',
            'bumdes' => 'integer',
            'usia_chart' => 'array',
        ];
    }

    /**
     * Upsert a village profile record from an editor/API payload.
     *
     * @param  array<string, mixed>  $payload
     */
    public static function upsertFromPayload(string $desaKey, array $payload, ?int $userId = null): self
    {
        $hasTourism = array_key_exists('has_tourism', $payload)
            ? filter_var($payload['has_tourism'], FILTER_VALIDATE_BOOLEAN)
            : true;

        $featuredPlaces = is_array($payload['featured_places'] ?? null)
            ? array_values($payload['featured_places'])
            : [];

        if (!$hasTourism) {
            $featuredPlaces = [];
        }

        $attributes = [
            'title' => trim((string) ($payload['title'] ?? '')) ?: ('Desa ' . ucfirst($desaKey)),
            'kecamatan' => trim((string) ($payload['kecamatan'] ?? '')) ?: 'Kodeoha',
            'hero_image' => trim((string) ($payload['hero_image'] ?? '')) ?: null,
            'intro' => trim((string) ($payload['intro'] ?? '')) ?: null,
            'has_tourism' => $hasTourism,
            'featured_places' => $featuredPlaces,
            'keunggulan' => is_array($payload['keunggulan'] ?? null) ? array_values($payload['keunggulan']) : [],
            'penduduk' => max(0, (int) ($payload['penduduk'] ?? 0)),
            'kk' => max(0, (int) ($payload['kk'] ?? 0)),
            'luas' => trim((string) ($payload['luas'] ?? '')) ?: null,
            'dusun' => max(0, (int) ($payload['dusun'] ?? 3)),
            'rt' => max(0, (int) ($payload['rt'] ?? 8)),
            'topografi' => trim((string) ($payload['topografi'] ?? '')) ?: null,
            'komoditas' => trim((string) ($payload['komoditas'] ?? '')) ?: null,
            'ikm' => max(0, (int) ($payload['ikm'] ?? 0)),
            'bumdes' => max(0, (int) ($payload['bumdes'] ?? 1)),
            'usia_chart' => is_array($payload['usia_chart'] ?? null) ? array_map('intval', $payload['usia_chart']) : [26, 48, 17, 9],
            'video_title' => trim((string) ($payload['video_title'] ?? '')) ?: null,
            'video_url' => trim((string) ($payload['video_url'] ?? '')) ?: null,
            'updated_by' => $userId,
        ];

        return self::updateOrCreate(['desa_key' => $desaKey], $attributes);
    }

    /**
     * Convert this SQL model row into the profile override array shape used by AdminController & frontend.
     *
     * @return array<string, mixed>
     */
    public function toProfilePayload(): array
    {
        return [
            'title' => $this->title,
            'kecamatan' => $this->kecamatan,
            'hero_image' => $this->hero_image ?? '',
            'intro' => $this->intro ?? '',
            'has_tourism' => (bool) $this->has_tourism,
            'featured_places' => is_array($this->featured_places) ? $this->featured_places : [],
            'keunggulan' => is_array($this->keunggulan) ? $this->keunggulan : [],
            'penduduk' => $this->penduduk,
            'kk' => $this->kk,
            'luas' => $this->luas ?? '',
            'dusun' => $this->dusun,
            'rt' => $this->rt,
            'topografi' => $this->topografi ?? '',
            'komoditas' => $this->komoditas ?? '',
            'ikm' => $this->ikm,
            'bumdes' => $this->bumdes,
            'usia_chart' => is_array($this->usia_chart) ? $this->usia_chart : [26, 48, 17, 9],
            'video_title' => $this->video_title ?? '',
            'video_url' => $this->video_url ?? '',
        ];
    }
}
