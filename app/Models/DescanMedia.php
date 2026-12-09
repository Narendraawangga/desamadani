<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DescanMedia extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'filename',
        'mime_type',
        'size',
        'data',
        'created_by',
    ];
}
