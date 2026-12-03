<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Persisted DESCAN public & Mikrolearning configuration sections stored in SQL database.
 */
class DescanPublicContent extends Model
{
    protected $table = 'descan_public_contents';

    protected $fillable = [
        'scope_type',
        'scope_key',
        'section',
        'payload',
        'updated_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'payload' => 'array',
        ];
    }
}
