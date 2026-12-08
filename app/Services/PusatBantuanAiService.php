<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;

class PusatBantuanAiService
{
    /**
     * Luas wilayah resmi BPS Kabupaten Kolaka Utara per kecamatan (km2).
     *
     * @var array<string, float>
     */
    private const KECAMATAN_AREA_KM2 = [
        'RANTEANGIN' => 83.35,
        'LAMBAI' => 97.97,
        'WAWO' => 260.96,
        'LASUSUA' => 269.32,
        'KATOI' => 144.49,
        'KODEOHA' => 137.26,
        'TIWU' => 35.47,
        'NGAPA' => 222.71,
        'WATUNOHU' => 33.40,
        'PAKUE' => 150.68,
        'PAKUE UTARA' => 223.80,
        'PAKUE TENGAH' => 174.47,
        'BATU PUTIH' => 236.56,
        'POREHU' => 571.60,
        'TOLALA' => 282.42,
    ];

    /**
     * Menjawab pertanyaan pengguna menggunakan arsitektur Hybrid RAG:
     * 1. Retrieval langsung (live) dari podes_all_tables.json, luas BPS, dan data DESCAN.
     * 2. Jika GEMINI_API_KEY / GROQ_API_KEY tersedia, rangkai jawaban natural berbasis fakta.
     * 3. Jika API tidak tersedia atau limit/offline, fallback otomatis ke mesin lokal.
     *
     * @return array{answer: string, provider: string, facts_count: int, sources: array<int, string>}
     */
    public function answer(string $question): array
    {
        $cleanQuestion = trim($question);
        $retrieval = $this->retrieveLiveFacts($cleanQuestion);

        $geminiKey = (string) config('services.gemini.key', '');
        if ($geminiKey !== '') {
            $llmAnswer = $this->askGemini($cleanQuestion, $retrieval['context_text'], $geminiKey);
            if ($llmAnswer !== null) {
                return [
                    'answer' => $llmAnswer,
                    'provider' => 'Gemini AI + Live Data',
                    'facts_count' => $retrieval['facts_count'],
                    'sources' => $retrieval['sources'],
                ];
            }
        }

        $groqKey = (string) config('services.groq.key', '');
        if ($groqKey !== '') {
            $llmAnswer = $this->askGroq($cleanQuestion, $retrieval['context_text'], $groqKey);
            if ($llmAnswer !== null) {
                return [
                    'answer' => $llmAnswer,
                    'provider' => 'Groq AI + Live Data',
                    'facts_count' => $retrieval['facts_count'],
                    'sources' => $retrieval['sources'],
                ];
            }
        }

        return [
            'answer' => $retrieval['fallback_answer'],
            'provider' => 'Local Data Engine (Live)',
            'facts_count' => $retrieval['facts_count'],
            'sources' => $retrieval['sources'],
        ];
    }

    /**
     * Mengambil fakta terbaru langsung dari file JSON yang dikelola Admin & database.
     *
     * @return array{context_text: string, fallback_answer: string, facts_count: int, sources: array<int, string>}
     */
    private function retrieveLiveFacts(string $question): array
    {
        $qLower = mb_strtolower($question);
        $allTablesPath = database_path('data/podes_all_tables.json');
        $allTables = [];

        if (file_exists($allTablesPath)) {
            $decoded = json_decode((string) file_get_contents($allTablesPath), true);
            if (is_array($decoded)) {
                $allTables = $decoded;
            }
        }

        $facts = [];
        $sources = [];

        // 1. Panduan Website, DESCAN & Admin jika relevan
        if ($this->matchesAny($qLower, ['descan', 'desa cantik', 'pretest', 'posttest', 'sertifikat', 'login', 'admin', 'cara', 'panduan', 'alur', 'bantuan', 'peta', 'analisis', 'export', 'csv'])) {
            $facts[] = $this->buildWebsiteAndDescanGuideFact();
            $sources[] = 'Panduan Portal Desa Madani & DESCAN';
        }

        // 2. Deteksi Kecamatan dan Desa dari tabel referensi 2.1 atau tabel pertama yang tersedia
        $matchedKec = $this->detectKecamatan($qLower);
        $matchedDesa = $this->detectDesa($qLower, $allTables, $matchedKec);

        // 3. Jika pertanyaan tentang Luas Wilayah atau Ringkasan Jumlah Wilayah / Desa Kolaka Utara
        if ($this->matchesAny($qLower, ['luas', 'km2', 'km²', 'wilayah'])) {
            $totalLuas = array_sum(self::KECAMATAN_AREA_KM2);
            if ($matchedKec !== null && isset(self::KECAMATAN_AREA_KM2[$matchedKec])) {
                $area = number_format(self::KECAMATAN_AREA_KM2[$matchedKec], 2, ',', '.');
                $facts[] = "Luas Wilayah Kecamatan {$matchedKec}: {$area} km² (Sumber: BPS Kabupaten Kolaka Utara).";
            } else {
                $facts[] = 'Total Luas Wilayah Kabupaten Kolaka Utara: ' . number_format($totalLuas, 2, ',', '.') . ' km² (15 Kecamatan, 133 Desa/Kelurahan).';
            }
            $sources[] = 'BPS Kabupaten Kolaka Utara';
        }

        if ($matchedDesa === null && $this->matchesAny($qLower, ['jumlah desa', 'desanya', 'jumlah kecamatan', 'jumlah kelurahan', 'berapa desa', 'daftar kecamatan', 'kolaka utara', 'kolaka uatara', 'kolut'])) {
            $facts[] = '[Ringkasan Wilayah Administratif Kabupaten Kolaka Utara] '
                . 'Terdiri dari 15 Kecamatan (Ranteangin, Lambai, Wawo, Lasusua, Katoi, Kodeoha, Tiwu, Ngapa, Watunohu, Pakue, Pakue Utara, Pakue Tengah, Batu Putih, Porehu, Tolala) '
                . 'dengan total 133 Desa/Kelurahan (127 Desa dan 6 Kelurahan) serta total luas wilayah 2.924,46 km².';
            $sources[] = 'KETERANGAN UMUM DESA (Tabel 1.1)';
        }

        // 4. Cari modul & tabel PODES 2025 yang paling relevan dengan pertanyaan
        $targetSheets = $this->detectTargetSheets($qLower);
        $isRankingQuery = $this->matchesAny($qLower, ['mana', 'terbanyak', 'tertinggi', 'terbesar', 'terkecil', 'terendah', 'punya', 'memiliki', 'daftar', 'siapa']);

        foreach ($targetSheets as $target) {
            $modName = $target['module'];
            $sheetId = $target['sheet'];
            $tbl = $allTables[$modName][$sheetId] ?? null;
            if (!is_array($tbl) || empty($tbl['rows']) || empty($tbl['columns'])) {
                continue;
            }

            $cols = $tbl['columns'];
            $rows = $tbl['rows'];
            $title = (string) ($tbl['title'] ?? "{$modName} {$sheetId}");
            $sources[] = str_replace(['.xlsx', '_'], ['', ' '], $modName) . " (Tabel {$sheetId})";

            // Jika desa spesifik terdeteksi
            if ($matchedDesa !== null) {
                $desaRows = array_values(array_filter($rows, static function (array $r) use ($matchedDesa, $matchedKec): bool {
                    if (!empty($r['is_total']) || empty($r['desa'])) {
                        return false;
                    }
                    $sameDesa = mb_strtoupper(trim((string) $r['desa'])) === $matchedDesa['desa'];
                    if (!$sameDesa) {
                        return false;
                    }
                    if ($matchedKec !== null) {
                        return mb_strtoupper(trim((string) ($r['kecamatan'] ?? ''))) === $matchedKec;
                    }

                    return true;
                }));

                foreach ($desaRows as $dr) {
                    $facts[] = $this->formatRowFact($title, (string) $dr['desa'] . ' (Kec. ' . (string) ($dr['kecamatan'] ?? '-') . ')', $cols, $dr['values'] ?? []);
                }
            } elseif ($matchedKec !== null) {
                // Kecamatan spesifik terdeteksi
                $kecTotalRow = null;
                $kecVillages = [];
                foreach ($rows as $r) {
                    if (mb_strtoupper(trim((string) ($r['kecamatan'] ?? ''))) !== $matchedKec) {
                        continue;
                    }
                    if (!empty($r['is_total'])) {
                        $kecTotalRow = $r;
                    } elseif (!empty($r['desa'])) {
                        $kecVillages[] = $r;
                    }
                }

                if ($kecTotalRow !== null) {
                    $facts[] = $this->formatRowFact($title, "Total Kecamatan {$matchedKec}", $cols, $kecTotalRow['values'] ?? []);
                }

                if ($isRankingQuery && count($kecVillages) > 0) {
                    $facts[] = $this->buildTopVillagesFact($title, "Kecamatan {$matchedKec}", $cols, $kecVillages, $qLower);
                }
            } else {
                // Level Kabupaten Kolaka Utara
                $kecTotals = array_values(array_filter($rows, static fn (array $r): bool => !empty($r['is_total'])));
                $allVillages = array_values(array_filter($rows, static fn (array $r): bool => empty($r['is_total']) && !empty($r['desa'])));

                if (count($kecTotals) > 0) {
                    $kabSums = [];
                    foreach ($cols as $c) {
                        $colKey = (string) $c['col'];
                        $sum = 0.0;
                        $hasNumeric = false;
                        foreach ($kecTotals as $kr) {
                            $raw = trim((string) ($kr['values'][$colKey] ?? ''));
                            if (is_numeric($raw)) {
                                $sum += (float) $raw;
                                $hasNumeric = true;
                            }
                        }
                        if ($hasNumeric) {
                            $kabSums[$colKey] = (string) $sum;
                        }
                    }
                    if (count($kabSums) > 0) {
                        $facts[] = $this->formatRowFact($title, 'Total Kabupaten Kolaka Utara (15 Kecamatan)', $cols, $kabSums);
                    }
                }

                if ($isRankingQuery && count($allVillages) > 0) {
                    $facts[] = $this->buildTopVillagesFact($title, 'Kabupaten Kolaka Utara', $cols, $allVillages, $qLower);
                }
            }
        }

        // 5. Fallback umum jika tidak ada keyword spesifik tapi ada nama desa/kecamatan
        if (count($facts) === 0 && ($matchedDesa !== null || $matchedKec !== null)) {
            $popTbl = $allTables['KEPENDUDUKAN.xlsx']['2.1'] ?? null;
            if (is_array($popTbl)) {
                foreach ($popTbl['rows'] ?? [] as $r) {
                    if ($matchedDesa !== null && empty($r['is_total']) && mb_strtoupper((string) ($r['desa'] ?? '')) === $matchedDesa['desa']) {
                        $facts[] = $this->formatRowFact((string) $popTbl['title'], (string) $r['desa'] . ' (Kec. ' . (string) $r['kecamatan'] . ')', $popTbl['columns'], $r['values'] ?? []);
                        $sources[] = 'KEPENDUDUKAN (Tabel 2.1)';
                        break;
                    }
                    if ($matchedDesa === null && $matchedKec !== null && !empty($r['is_total']) && mb_strtoupper((string) ($r['kecamatan'] ?? '')) === $matchedKec) {
                        $facts[] = $this->formatRowFact((string) $popTbl['title'], "Total Kecamatan {$matchedKec}", $popTbl['columns'], $r['values'] ?? []);
                        $sources[] = 'KEPENDUDUKAN (Tabel 2.1)';
                        break;
                    }
                }
            }
        }

        $uniqueSources = array_values(array_unique($sources));
        if (count($facts) === 0) {
            $fallback = "Saya dapat membantu menjawab data **12 sektor PODES 2025** Kabupaten Kolaka Utara (15 Kecamatan & 133 Desa/Kelurahan) serta panduan **Portal Data & Desa Cantik (DESCAN)**.\n\n"
                . "Coba tanyakan lebih spesifik, misalnya:\n"
                . "• *\"Berapa jumlah penduduk Desa Sulaho?\"*\n"
                . "• *\"Desa mana di Lasusua yang punya SMA?\"*\n"
                . "• *\"Berapa puskesmas dan luas wilayah Kecamatan Wawo?\"*\n"
                . "• *\"Bagaimana alur pretest dan sertifikat DESCAN?\"*";

            return [
                'context_text' => 'Tidak ada tabel spesifik yang cocok. Arahkan user untuk menyebut nama desa, kecamatan, atau topik sektor PODES/DESCAN.',
                'fallback_answer' => $fallback,
                'facts_count' => 0,
                'sources' => ['Portal Desa Madani Kolaka Utara'],
            ];
        }

        $contextText = implode("\n\n", $facts);
        $fallbackAnswer = $this->formatLocalStructuredAnswer($facts, $uniqueSources);

        return [
            'context_text' => $contextText,
            'fallback_answer' => $fallbackAnswer,
            'facts_count' => count($facts),
            'sources' => $uniqueSources,
        ];
    }

    /**
     * Memanggil Google Gemini Free Tier API jika GEMINI_API_KEY dikonfigurasi.
     */
    private function askGemini(string $question, string $context, string $apiKey): ?string
    {
        $model = (string) config('services.gemini.model', 'gemini-3.5-flash-lite');
        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";

        $prompt = "Anda adalah Naladani (Asisten Data & Informasi Desa Madani), asisten AI resmi Portal Desa Madani Kabupaten Kolaka Utara.\n"
            . "Aturan wajib:\n"
            . "1. Jawab HANYA berdasarkan FAKTA DATA RESMI di bawah ini. Jangan pernah mengarang angka atau nama desa.\n"
            . "2. Gunakan Bahasa Indonesia yang ramah, ringkas, jelas, dan mudah dibaca.\n"
            . "3. Jika data yang diminta tidak ada di fakta, sampaikan dengan jujur.\n\n"
            . "FAKTA DATA RESMI:\n{$context}\n\n"
            . "PERTANYAAN PENGGUNA:\n{$question}";

        try {
            $response = Http::timeout(10)->post($url, [
                'contents' => [
                    ['parts' => [['text' => $prompt]]],
                ],
                'generationConfig' => [
                    'temperature' => 0.2,
                    'maxOutputTokens' => 500,
                ],
            ]);

            if ($response->successful()) {
                $text = data_get($response->json(), 'candidates.0.content.parts.0.text');
                if (is_string($text) && trim($text) !== '') {
                    return trim($text);
                }
            }
        } catch (\Throwable $e) {
            return null;
        }

        return null;
    }

    /**
     * Memanggil Groq Free Tier API sebagai cadangan jika GROQ_API_KEY dikonfigurasi.
     */
    private function askGroq(string $question, string $context, string $apiKey): ?string
    {
        $model = (string) config('services.groq.model', 'llama-3.1-8b-instant');

        try {
            $response = Http::timeout(10)
                ->withToken($apiKey)
                ->post('https://api.groq.com/openai/v1/chat/completions', [
                    'model' => $model,
                    'temperature' => 0.2,
                    'max_tokens' => 500,
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => 'Anda adalah Naladani (Asisten Data & Informasi Desa Madani), asisten AI resmi Portal Desa Madani Kabupaten Kolaka Utara. Jawab ringkas dalam Bahasa Indonesia HANYA berdasarkan FAKTA DATA RESMI yang diberikan.',
                        ],
                        [
                            'role' => 'user',
                            'content' => "FAKTA DATA RESMI:\n{$context}\n\nPERTANYAAN:\n{$question}",
                        ],
                    ],
                ]);

            if ($response->successful()) {
                $text = data_get($response->json(), 'choices.0.message.content');
                if (is_string($text) && trim($text) !== '') {
                    return trim($text);
                }
            }
        } catch (\Throwable $e) {
            return null;
        }

        return null;
    }

    /**
     * @param array<int, string> $facts
     * @param array<int, string> $sources
     */
    private function formatLocalStructuredAnswer(array $facts, array $sources): string
    {
        $body = implode("\n\n", array_slice($facts, 0, 4));
        if (count($sources) > 0) {
            $body .= "\n\nSumber: " . implode(', ', array_slice($sources, 0, 3)) . '.';
        }

        return $body;
    }

    /**
     * @param array<int, array<string, mixed>> $columns
     * @param array<string, mixed> $values
     */
    private function formatRowFact(string $title, string $entityLabel, array $columns, array $values): string
    {
        $parts = [];
        foreach ($columns as $col) {
            $colKey = (string) ($col['col'] ?? '');
            $colLabel = (string) ($col['label'] ?? $colKey);
            $val = trim((string) ($values[$colKey] ?? '0'));
            if ($val === '') {
                $val = '-';
            } elseif (is_numeric($val)) {
                $num = (float) $val;
                $val = fmod($num, 1.0) === 0.0
                    ? number_format($num, 0, ',', '.')
                    : number_format($num, 2, ',', '.');
            }
            $parts[] = "• {$colLabel}: {$val}";
        }

        return "[{$title}] — {$entityLabel}\n" . implode("\n", array_slice($parts, 0, 8));
    }

    /**
     * @param array<int, array<string, mixed>> $columns
     * @param array<int, array<string, mixed>> $villageRows
     */
    private function buildTopVillagesFact(string $title, string $scopeLabel, array $columns, array $villageRows, string $qLower): string
    {
        $targetCol = $this->pickRelevantColumn($columns, $qLower);
        if ($targetCol === null) {
            return '';
        }

        $colKey = (string) $targetCol['col'];
        $colLabel = (string) $targetCol['label'];
        $scored = [];

        foreach ($villageRows as $r) {
            $raw = trim((string) ($r['values'][$colKey] ?? '0'));
            $num = is_numeric($raw) ? (float) $raw : 0.0;
            if ($num > 0) {
                $scored[] = [
                    'desa' => (string) $r['desa'],
                    'kec' => (string) ($r['kecamatan'] ?? ''),
                    'val' => $num,
                ];
            }
        }

        usort($scored, static fn (array $a, array $b): int => $b['val'] <=> $a['val']);
        $top = array_slice($scored, 0, 6);

        if (count($top) === 0) {
            return "[{$title}] — Tidak ada desa tercatat (> 0) untuk indikator {$colLabel} di {$scopeLabel}.";
        }

        $lines = array_map(static function (array $item): string {
            $formatted = fmod($item['val'], 1.0) === 0.0
                ? number_format($item['val'], 0, ',', '.')
                : number_format($item['val'], 2, ',', '.');

            return "• {$item['desa']} (Kec. {$item['kec']}): {$formatted}";
        }, $top);

        return "[{$title}] — Desa dengan {$colLabel} di {$scopeLabel} (" . count($scored) . " desa):\n" . implode("\n", $lines);
    }

    /**
     * @param array<int, array<string, mixed>> $columns
     * @return array<string, mixed>|null
     */
    private function pickRelevantColumn(array $columns, string $qLower): ?array
    {
        $bestCol = null;
        $bestScore = 0;

        foreach ($columns as $col) {
            $labelLower = mb_strtolower((string) ($col['label'] ?? ''));
            $words = preg_split('/[\s\/,\-()]+/', $labelLower) ?: [];
            $score = 0;
            foreach ($words as $w) {
                if (mb_strlen($w) >= 2 && str_contains($qLower, $w)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $bestCol = $col;
            }
        }

        if ($bestCol !== null) {
            return $bestCol;
        }

        foreach ($columns as $col) {
            if (str_contains(mb_strtolower((string) ($col['label'] ?? '')), 'jumlah')) {
                return $col;
            }
        }

        return $columns[0] ?? null;
    }

    private function detectKecamatan(string $qLower): ?string
    {
        $normalizedQuery = preg_replace('/\s+/', ' ', $qLower) ?? $qLower;
        $aliases = [
            'RANTE ANGIN' => 'RANTEANGIN',
            'PAKUE UTARA' => 'PAKUE UTARA',
            'PAKUE TENGAH' => 'PAKUE TENGAH',
            'BATU PUTIH' => 'BATU PUTIH',
        ];

        foreach ($aliases as $alias => $canonical) {
            if (str_contains($normalizedQuery, mb_strtolower($alias))) {
                return $canonical;
            }
        }

        foreach (array_keys(self::KECAMATAN_AREA_KM2) as $kec) {
            if (str_contains($normalizedQuery, mb_strtolower($kec))) {
                return $kec;
            }
        }

        return null;
    }

    /**
     * @param array<string, mixed> $allTables
     * @return array{desa: string, kecamatan: string}|null
     */
    private function detectDesa(string $qLower, array $allTables, ?string $matchedKec): ?array
    {
        $refRows = $allTables['KEPENDUDUKAN.xlsx']['2.1']['rows']
            ?? $allTables['INFRASTRUKTUR EKONOMI.xlsx']['11.1']['rows']
            ?? [];

        $candidates = [];
        foreach ($refRows as $r) {
            if (!empty($r['is_total']) || empty($r['desa'])) {
                continue;
            }
            $desaUpper = mb_strtoupper(trim((string) $r['desa']));
            $kecUpper = mb_strtoupper(trim((string) ($r['kecamatan'] ?? '')));
            if ($desaUpper === '') {
                continue;
            }
            if (preg_match('/\b' . preg_quote(mb_strtolower($desaUpper), '/') . '\b/u', $qLower)) {
                // Hindari salah deteksi jika user menyebut "Kecamatan <Nama>" tanpa kata "Desa/Kelurahan <Nama>"
                if ($desaUpper === $kecUpper && (str_contains($qLower, 'kecamatan ' . mb_strtolower($kecUpper)) || str_contains($qLower, 'kec. ' . mb_strtolower($kecUpper))) && !str_contains($qLower, 'desa ' . mb_strtolower($desaUpper)) && !str_contains($qLower, 'kelurahan ' . mb_strtolower($desaUpper))) {
                    continue;
                }
                if ($matchedKec !== null && $kecUpper === $matchedKec) {
                    return ['desa' => $desaUpper, 'kecamatan' => $kecUpper];
                }
                $candidates[] = ['desa' => $desaUpper, 'kecamatan' => $kecUpper];
            }
        }

        return $candidates[0] ?? null;
    }

    /**
     * @return array<int, array{module: string, sheet: string}>
     */
    private function detectTargetSheets(string $qLower): array
    {
        $rules = [
            ['keys' => ['jumlah desa', 'desanya', 'berapa desa', 'kelurahan', 'jumlah kecamatan', 'status pemerintahan', 'wilayah administratif'], 'module' => 'KETERANGAN UMUM DESA.xlsx', 'sheet' => '1.1'],
            ['keys' => ['penduduk', 'jiwa', 'kepadatan', 'rasio jenis kelamin', 'laki-laki', 'perempuan'], 'module' => 'KEPENDUDUKAN.xlsx', 'sheet' => '2.1'],
            ['keys' => ['kelompok umur', 'usia', 'balita', 'lansia'], 'module' => 'KEPENDUDUKAN.xlsx', 'sheet' => '2.2'],
            ['keys' => ['pertokoan', 'pasar'], 'module' => 'INFRASTRUKTUR EKONOMI.xlsx', 'sheet' => '11.1'],
            ['keys' => ['sarana perdagangan', 'minimarket', 'swalayan', 'restoran', 'rumah makan', 'warung', 'kelontong'], 'module' => 'INFRASTRUKTUR EKONOMI.xlsx', 'sheet' => '11.2'],
            ['keys' => ['hotel', 'penginapan', 'akomodasi'], 'module' => 'INFRASTRUKTUR EKONOMI.xlsx', 'sheet' => '11.3'],
            ['keys' => ['bank', 'bpr', 'perbankan'], 'module' => 'INFRASTRUKTUR EKONOMI.xlsx', 'sheet' => '11.4'],
            ['keys' => ['umkm', 'imk', 'industri mikro', 'sentra industri'], 'module' => 'SARANA EKONOMI DAN INDUSTRI.xlsx', 'sheet' => '5.6'],
            ['keys' => ['koperasi'], 'module' => 'SARANA EKONOMI DAN INDUSTRI.xlsx', 'sheet' => '5.4'],
            ['keys' => ['kur', 'kredit', 'kube'], 'module' => 'SARANA EKONOMI DAN INDUSTRI.xlsx', 'sheet' => '5.5'],
            ['keys' => ['produk unggulan', 'barang unggulan'], 'module' => 'SARANA EKONOMI DAN INDUSTRI.xlsx', 'sheet' => '5.7'],
            ['keys' => ['rumah sakit', 'klinik utama', 'balai kesehatan'], 'module' => 'INFRASTRUKTUR KESEHATAN.xlsx', 'sheet' => '10.1'],
            ['keys' => ['puskesmas'], 'module' => 'INFRASTRUKTUR KESEHATAN.xlsx', 'sheet' => '10.2'],
            ['keys' => ['apotek', 'dokter', 'bidan', 'klinik pratama'], 'module' => 'INFRASTRUKTUR KESEHATAN.xlsx', 'sheet' => '10.3'],
            ['keys' => ['posyandu', 'posbindu', 'ukbm'], 'module' => 'PENDIDIKAN DAN KESEHATAN.xlsx', 'sheet' => '3.3'],
            ['keys' => ['sd', 'madrasah ibtidaiyah'], 'module' => 'INFRASTRUKTUR PENDIDIKAN.xlsx', 'sheet' => '9.1'],
            ['keys' => ['smp', 'mts'], 'module' => 'INFRASTRUKTUR PENDIDIKAN.xlsx', 'sheet' => '9.2'],
            ['keys' => ['sma', 'madrasah aliyah'], 'module' => 'INFRASTRUKTUR PENDIDIKAN.xlsx', 'sheet' => '9.3'],
            ['keys' => ['smk'], 'module' => 'INFRASTRUKTUR PENDIDIKAN.xlsx', 'sheet' => '9.4'],
            ['keys' => ['akademi', 'perguruan tinggi', 'universitas', 'kampus'], 'module' => 'INFRASTRUKTUR PENDIDIKAN.xlsx', 'sheet' => '9.5'],
            ['keys' => ['sekolah', 'pendidikan', 'tk'], 'module' => 'PENDIDIKAN DAN KESEHATAN.xlsx', 'sheet' => '3.1'],
            ['keys' => ['transportasi', 'prasarana'], 'module' => 'ANGKUTAN, KOMUNIKASI, DAN INFORMASI.xlsx', 'sheet' => '4.1'],
            ['keys' => ['angkutan umum', 'angkutan online'], 'module' => 'ANGKUTAN, KOMUNIKASI, DAN INFORMASI.xlsx', 'sheet' => '4.2'],
            ['keys' => ['jalan', 'aspal'], 'module' => 'ANGKUTAN, KOMUNIKASI, DAN INFORMASI.xlsx', 'sheet' => '4.4'],
            ['keys' => ['bts', 'sinyal', 'telepon'], 'module' => 'ANGKUTAN, KOMUNIKASI, DAN INFORMASI.xlsx', 'sheet' => '4.5'],
            ['keys' => ['internet', '4g', '5g'], 'module' => 'ANGKUTAN, KOMUNIKASI, DAN INFORMASI.xlsx', 'sheet' => '4.6'],
            ['keys' => ['kantor pos', 'ekspedisi'], 'module' => 'ANGKUTAN, KOMUNIKASI, DAN INFORMASI.xlsx', 'sheet' => '4.7'],
            ['keys' => ['mitigasi', 'peringatan dini', 'evakuasi'], 'module' => 'BENCANA ALAM DAN GANGGUAN KEAMANAN.xlsx', 'sheet' => '8.1'],
            ['keys' => ['bencana', 'longsor', 'banjir', 'gempa', 'tsunami', 'abrasi'], 'module' => 'BENCANA ALAM DAN GANGGUAN KEAMANAN.xlsx', 'sheet' => '8.2'],
            ['keys' => ['siskamling', 'pos keamanan', 'linmas', 'keamanan'], 'module' => 'BENCANA ALAM DAN GANGGUAN KEAMANAN.xlsx', 'sheet' => '8.8'],
            ['keys' => ['dusun', 'kadus', 'aparat', 'kepala desa', 'sekretaris', 'pelaksana'], 'module' => 'KETERANGAN PEMERINTAH DESA_KELURAHAN 2025.xlsx', 'sheet' => '7.1'],
            ['keys' => ['sistem informasi desa', 'sid'], 'module' => 'KEUANGAN DAN ASET DESA 2025.xlsx', 'sheet' => '6.1'],
            ['keys' => ['bumdes', 'tanah kas', 'aset desa'], 'module' => 'KEUANGAN DAN ASET DESA 2025.xlsx', 'sheet' => '6.3'],
            ['keys' => ['peraturan desa', 'perdes'], 'module' => 'KEUANGAN DAN ASET DESA 2025.xlsx', 'sheet' => '6.4'],
            ['keys' => ['listrik', 'pln', 'keluarga'], 'module' => 'PERUMAHAN DAN LINGKUNGAN_.xlsx', 'sheet' => '2.1'],
            ['keys' => ['penerangan jalan'], 'module' => 'PERUMAHAN DAN LINGKUNGAN_.xlsx', 'sheet' => '2.2'],
            ['keys' => ['elpiji', 'lpg', 'bahan bakar'], 'module' => 'PERUMAHAN DAN LINGKUNGAN_.xlsx', 'sheet' => '2.4'],
            ['keys' => ['pencemaran', 'sampah', 'mangrove', 'lingkungan'], 'module' => 'PERUMAHAN DAN LINGKUNGAN_.xlsx', 'sheet' => '2.5'],
            ['keys' => ['kawasan hutan', 'hutan'], 'module' => 'KETERANGAN UMUM DESA.xlsx', 'sheet' => '1.2'],
            ['keys' => ['laut', 'pesisir'], 'module' => 'KETERANGAN UMUM DESA.xlsx', 'sheet' => '1.3'],
            ['keys' => ['komoditas', 'kakao', 'cengkeh', 'nilam', 'pertanian'], 'module' => 'KETERANGAN UMUM DESA.xlsx', 'sheet' => '1.5'],
        ];

        $matched = [];
        foreach ($rules as $rule) {
            if ($this->matchesAny($qLower, $rule['keys'])) {
                $matched[] = ['module' => $rule['module'], 'sheet' => $rule['sheet']];
            }
        }

        return array_slice($matched, 0, 3);
    }

    private function buildWebsiteAndDescanGuideFact(): string
    {
        $descanCount = 6;
        if (Schema::hasTable('descan_village_profiles')) {
            $count = DB::table('descan_village_profiles')->count();
            if ($count > 0) {
                $descanCount = $count;
            }
        }

        return "[Panduan Portal Desa Madani & DESCAN]\n"
            . "• Portal Data (/portal/peta): Menampilkan peta interaktif 15 Kecamatan & 133 Desa/Kelurahan Kolaka Utara, Ringkasan Eksekutif, serta tab Analisis lengkap dengan grafik, 4 kartu KPI sektoral, dan Tabel Rincian Data PODES 2025 (export CSV tersedia).\n"
            . "• Desa Cantik / DESCAN (/descan): Menampilkan {$descanCount} desa binaan percontohan statistik Kolaka Utara.\n"
            . "• Alur Operator Desa DESCAN (/descan/login): Login akun desa → kerjakan Pretest → pelajari Video & Materi Pembelajaran → kerjakan Posttest & unduh Sertifikat.\n"
            . "• Sinkronisasi Admin: Setiap perubahan data PODES atau profil desa yang disimpan melalui Admin langsung terbaca secara real-time oleh Portal Data dan Pusat Bantuan AI ini.";
    }

    /**
     * @param array<int, string> $keywords
     */
    private function matchesAny(string $haystack, array $keywords): bool
    {
        foreach ($keywords as $kw) {
            if (str_contains($haystack, $kw)) {
                return true;
            }
        }

        return false;
    }
}
