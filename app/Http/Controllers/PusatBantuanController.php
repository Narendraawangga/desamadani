<?php

namespace App\Http\Controllers;

use App\Services\PusatBantuanAiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PusatBantuanController extends Controller
{
    public function __construct(public PusatBantuanAiService $aiService)
    {
    }

    /**
     * Menjawab pertanyaan pengguna di modal Pusat Bantuan menggunakan Hybrid RAG.
     */
    public function ask(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'min:2', 'max:500'],
        ]);

        $result = $this->aiService->answer((string) $validated['question']);

        return response()->json([
            'success' => true,
            'answer' => $result['answer'],
            'provider' => $result['provider'],
            'facts_count' => $result['facts_count'],
            'sources' => $result['sources'],
        ]);
    }
}
