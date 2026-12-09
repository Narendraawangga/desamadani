<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/**
 * Mengelola item section cerita wilayah (zig-zag showcase) pada Beranda (/portal).
 */
class PortalShowcaseService
{
    private const STORAGE_RELATIVE_PATH = 'data/portal_beranda_showcase.json';

    /**
     * Daftar item bawaan untuk section zig-zag Beranda (/portal).
     *
     * @return array<int, array<string, string>>
     */
    public function getDefaults(): array
    {
        return [
            [
                'id' => 'showcase-1',
                'watermark' => 'Kecamatan Wawo',
                'title' => 'Desa Walasiho (Danau Biru)',
                'badge' => '',
                'desc' => 'Danau alami air jernih biru toska, tebing karst megah, hutan lindung tropis, dan perkebunan kakao rakyat.',
                'img' => '/images/jadesta/danau_biru_walasiho.jpg',
                'glow' => 'emerald',
                'mask' => '1',
            ],
            [
                'id' => 'showcase-2',
                'watermark' => 'Ibukota Kabupaten',
                'title' => 'Kelurahan Lasusua',
                'badge' => 'Ibukota Kabupaten',
                'desc' => 'Pusat perkantoran Pemkab, layanan RSUD Djafar Harun, perbankan, sentra kuliner olahan cokelat, dan perdagangan.',
                'img' => '/images/jadesta/kelurahan_lasusua.jpg',
                'glow' => 'blue',
                'mask' => '2',
            ],
            [
                'id' => 'showcase-3',
                'watermark' => 'Kecamatan Lasusua',
                'title' => 'Desa Pitulua (Pantai Berova)',
                'badge' => '',
                'desc' => 'Sentra Wisata Bahari Pantai Berova, BUMDes pengelola tiket & kios kuliner, perikanan tangkap, dan perkebunan kakao.',
                'img' => '/images/jadesta/pantai_berova_pitulua.webp',
                'glow' => 'teal',
                'mask' => '3',
            ],
            [
                'id' => 'showcase-4',
                'watermark' => 'Kecamatan Kodeoha',
                'title' => 'Kelurahan Mala-Mala (Ayam Tiup-Tiup)',
                'badge' => '',
                'desc' => 'Destinasi kuliner populer Ayam Bakar Tiup-Tiup (RM Rauk Bambu) di jalur lintas Trans-Sulawesi, sentra perkebunan kakao, dan pesisir Teluk Bone.',
                'img' => '/images/jadesta/ayam_tiup_kodeoha.jpg',
                'glow' => 'amber',
                'mask' => '4',
            ],
            [
                'id' => 'showcase-5',
                'watermark' => 'Kecamatan Porehu',
                'title' => 'Desa Tinuna (Air Terjun Pelangi)',
                'badge' => '',
                'desc' => 'Pesona Air Terjun Pelangi (Air Terjun Tinuna) bertingkat di tengah hutan tropis asri, ekowisata pegunungan, dan sentra cengkeh-kakao.',
                'img' => '/images/jadesta/air_terjun_pelangi_porehu.jpg',
                'glow' => 'cyan',
                'mask' => '1',
            ],
        ];
    }

    /**
     * Mengambil daftar item section Beranda dari JSON atau bawaan.
     *
     * @return array<int, array<string, string>>
     */
    public function getItems(): array
    {
        $file = database_path(self::STORAGE_RELATIVE_PATH);
        if (file_exists($file)) {
            $decoded = json_decode(file_get_contents($file), true);
            if (is_array($decoded)) {
                return array_values($decoded);
            }
        }

        return $this->getDefaults();
    }

    /**
     * Menyimpan (tambah atau perbarui) satu item section Beranda.
     *
     * @param array<string, string> $payload
     * @return array{item: array<string, string>, items: array<int, array<string, string>>, is_edit: bool}
     */
    public function saveItem(array $payload, ?UploadedFile $uploadedFile = null): array
    {
        $items = $this->getItems();
        $targetId = trim((string) ($payload['id'] ?? ''));
        $isEdit = $targetId !== '';
        $editIndex = null;

        if ($isEdit) {
            foreach ($items as $idx => $entry) {
                if ((string) ($entry['id'] ?? '') === $targetId) {
                    $editIndex = $idx;
                    break;
                }
            }
            if ($editIndex === null) {
                throw new \RuntimeException("Item section dengan ID {$targetId} tidak ditemukan.", 404);
            }
        }

        $uploadedImgUrl = null;
        if ($uploadedFile !== null) {
            $targetDir = public_path('images/showcase');
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0755, true);
            }
            $slug = Str::slug($payload['title']) ?: 'showcase';
            $ext = strtolower($uploadedFile->getClientOriginalExtension() ?: 'jpg');
            $filename = $slug . '-' . time() . '-' . Str::lower(Str::random(4)) . '.' . $ext;
            $uploadedFile->move($targetDir, $filename);
            $uploadedImgUrl = '/images/showcase/' . $filename;
        }

        $imgInput = trim((string) ($payload['img'] ?? ''));
        $existingImg = $isEdit ? (string) ($items[$editIndex]['img'] ?? '') : '';
        $finalImg = $uploadedImgUrl ?? ($imgInput !== '' ? $imgInput : $existingImg);

        if ($finalImg === '') {
            throw new \InvalidArgumentException(
                $isEdit ? 'Foto atau URL gambar wajib diisi.' : 'Silakan unggah foto atau isi URL gambar terlebih dahulu.'
            );
        }

        if ($isEdit) {
            $savedItem = [
                'id' => $targetId,
                'watermark' => $payload['watermark'],
                'title' => $payload['title'],
                'badge' => $payload['badge'],
                'desc' => $payload['desc'],
                'img' => $finalImg,
                'glow' => $payload['glow'],
                'mask' => (string) ($items[$editIndex]['mask'] ?? (($editIndex % 4) + 1)),
            ];
            $items[$editIndex] = $savedItem;
        } else {
            $savedItem = [
                'id' => 'showcase-' . time() . '-' . Str::lower(Str::random(4)),
                'watermark' => $payload['watermark'],
                'title' => $payload['title'],
                'badge' => $payload['badge'],
                'desc' => $payload['desc'],
                'img' => $finalImg,
                'glow' => $payload['glow'],
                'mask' => (string) ((count($items) % 4) + 1),
            ];
            $items[] = $savedItem;
        }

        $this->persist($items);

        return [
            'item' => $savedItem,
            'items' => array_values($items),
            'is_edit' => $isEdit,
        ];
    }

    /**
     * Menghapus item section Beranda berdasarkan ID.
     *
     * @return array{deleted_title: string, items: array<int, array<string, string>>}
     */
    public function deleteItem(string $id): array
    {
        $items = $this->getItems();
        $filtered = [];
        $deletedTitle = null;

        foreach ($items as $entry) {
            if ((string) ($entry['id'] ?? '') === $id) {
                $deletedTitle = (string) ($entry['title'] ?? $id);
                continue;
            }
            $filtered[] = $entry;
        }

        if ($deletedTitle === null) {
            throw new \RuntimeException('Item section tidak ditemukan.', 404);
        }

        $this->persist($filtered);

        return [
            'deleted_title' => $deletedTitle,
            'items' => array_values($filtered),
        ];
    }

    /**
     * Mengembalikan item section Beranda ke daftar bawaan.
     *
     * @return array<int, array<string, string>>
     */
    public function reset(): array
    {
        $storageFile = database_path(self::STORAGE_RELATIVE_PATH);
        if (file_exists($storageFile)) {
            @unlink($storageFile);
        }

        return $this->getDefaults();
    }

    /**
     * @param array<int, array<string, string>> $items
     */
    private function persist(array $items): void
    {
        $storageFile = database_path(self::STORAGE_RELATIVE_PATH);
        file_put_contents(
            $storageFile,
            json_encode(array_values($items), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
        );
    }
}
