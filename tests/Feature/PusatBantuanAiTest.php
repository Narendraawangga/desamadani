<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PusatBantuanAiTest extends TestCase
{
    public function test_pusat_bantuan_ai_answers_live_podes_village_population(): void
    {
        config(['services.gemini.key' => '', 'services.groq.key' => '']);

        $response = $this->postJson('/api/pusat-bantuan/ask', [
            'question' => 'Berapa jumlah penduduk Desa Sulaho?',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('provider', 'Local Data Engine (Live)');

        $answer = (string) $response->json('answer');
        $this->assertStringContainsString('SULAHO', $answer);
        $this->assertStringContainsString('1.087', $answer);
    }

    public function test_pusat_bantuan_ai_answers_kecamatan_area_and_dusun_counts(): void
    {
        config(['services.gemini.key' => '', 'services.groq.key' => '']);

        $response = $this->postJson('/api/pusat-bantuan/ask', [
            'question' => 'Berapa luas wilayah dan jumlah dusun Kecamatan Wawo?',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('success', true);

        $answer = (string) $response->json('answer');
        $this->assertStringContainsString('260,96', $answer);
        $this->assertStringContainsString('31', $answer);
    }

    public function test_pusat_bantuan_ai_answers_total_villages_in_kolaka_utara_even_with_typo(): void
    {
        config(['services.gemini.key' => '', 'services.groq.key' => '']);

        $response = $this->postJson('/api/pusat-bantuan/ask', [
            'question' => 'berapa jumlah desanya di kolaka uatara',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('success', true);

        $answer = (string) $response->json('answer');
        $this->assertStringContainsString('133', $answer);
        $this->assertStringContainsString('127', $answer);
        $this->assertStringContainsString('15', $answer);
    }

    public function test_pusat_bantuan_ai_reflects_live_admin_edits_immediately(): void
    {
        config(['services.gemini.key' => '', 'services.groq.key' => '']);
        $path = database_path('data/podes_all_tables.json');
        $originalContent = (string) file_get_contents($path);

        try {
            $data = json_decode($originalContent, true);
            $this->assertIsArray($data);

            foreach ($data['KEPENDUDUKAN.xlsx']['2.1']['rows'] as &$row) {
                if (empty($row['is_total']) && ($row['desa'] ?? '') === 'SULAHO') {
                    $row['values']['D'] = '9999';
                    break;
                }
            }
            unset($row);

            file_put_contents($path, json_encode($data, JSON_UNESCAPED_UNICODE));

            $response = $this->postJson('/api/pusat-bantuan/ask', [
                'question' => 'Berapa jumlah penduduk Desa Sulaho?',
            ]);

            $response->assertStatus(200);
            $this->assertStringContainsString('9.999', (string) $response->json('answer'));
        } finally {
            file_put_contents($path, $originalContent);
        }
    }

    public function test_pusat_bantuan_ai_uses_gemini_when_configured_and_falls_back_on_error(): void
    {
        config(['services.gemini.key' => 'test-gemini-key', 'services.groq.key' => '']);

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::sequence()
                ->push([
                    'candidates' => [
                        [
                            'content' => [
                                'parts' => [
                                    ['text' => 'Desa Sulaho di Kecamatan Lasusua memiliki jumlah penduduk sebanyak 1.087 jiwa berdasarkan PODES 2025.'],
                                ],
                            ],
                        ],
                    ],
                ], 200)
                ->push(['error' => 'rate_limited'], 429),
        ]);

        $okRes = $this->postJson('/api/pusat-bantuan/ask', [
            'question' => 'Berapa jumlah penduduk Desa Sulaho?',
        ]);

        $okRes->assertStatus(200)
            ->assertJsonPath('provider', 'Gemini AI + Live Data')
            ->assertJsonPath('answer', 'Desa Sulaho di Kecamatan Lasusua memiliki jumlah penduduk sebanyak 1.087 jiwa berdasarkan PODES 2025.');

        // Simulasikan limit/error 429 pada request kedua -> harus otomatis fallback ke Local Data Engine
        $fallbackRes = $this->postJson('/api/pusat-bantuan/ask', [
            'question' => 'Berapa jumlah penduduk Desa Sulaho?',
        ]);

        $fallbackRes->assertStatus(200)
            ->assertJsonPath('provider', 'Local Data Engine (Live)');
        $this->assertStringContainsString('1.087', (string) $fallbackRes->json('answer'));
    }
}
