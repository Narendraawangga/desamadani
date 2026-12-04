<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Tracks each village operator's sequential progression through Mikrolearning (Pretest -> Video -> Materi).
 */
class DescanMikrolearningProgress extends Model
{
    protected $table = 'descan_mikrolearning_progress';

    protected $fillable = [
        'desa_key',
        'pretest_score',
        'pretest_correct',
        'pretest_total',
        'pretest_passed',
        'pretest_answers',
        'pretest_review',
        'pretest_completed_at',
        'unlocked_video',
        'watched_videos',
        'video_completed_at',
        'unlocked_materi',
        'completed_materials',
        'materi_completed_at',
        'test_results',
        'updated_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'pretest_passed' => 'boolean',
            'pretest_answers' => 'array',
            'pretest_review' => 'array',
            'pretest_completed_at' => 'datetime',
            'unlocked_video' => 'boolean',
            'watched_videos' => 'array',
            'video_completed_at' => 'datetime',
            'unlocked_materi' => 'boolean',
            'completed_materials' => 'array',
            'materi_completed_at' => 'datetime',
            'test_results' => 'array',
        ];
    }

    /**
     * Convert database record into the array shape expected by frontend/API responses.
     *
     * @return array<string, mixed>
     */
    public function toApiArray(): array
    {
        return [
            'pretest_score' => $this->pretest_score,
            'pretest_correct' => $this->pretest_correct,
            'pretest_total' => $this->pretest_total,
            'pretest_passed' => $this->pretest_passed,
            'pretest_answers' => $this->pretest_answers ?? [],
            'pretest_review' => $this->pretest_review ?? [],
            'pretest_completed_at' => $this->pretest_completed_at?->toIso8601String(),
            'unlocked_video' => $this->unlocked_video,
            'watched_videos' => $this->watched_videos ?? [],
            'video_completed_at' => $this->video_completed_at?->toIso8601String(),
            'unlocked_materi' => $this->unlocked_materi,
            'completed_materials' => $this->completed_materials ?? [],
            'materi_completed_at' => $this->materi_completed_at?->toIso8601String(),
            'test_results' => $this->test_results ?? [],
            'updated_by' => $this->updated_by,
        ];
    }
}
