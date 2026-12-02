<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaskItem extends Model
{
    protected $table = 'tasks';

    protected $fillable = [
        'title',
        'type',
        'priority',
        'date',
        'status',
        'case_id',
        'assigned_to',
    ];

    public function legalCase(): BelongsTo
    {
        return $this->belongsTo(LegalCase::class, 'case_id');
    }
}
