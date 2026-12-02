<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LegalCase extends Model
{
    protected $table = 'cases';

    protected $fillable = [
        'title',
        'client_id',
        'client_name',
        'status',
        'description',
        'court',
        'case_number',
        'start_date',
        'assigned_to',
    ];

    public function timelines(): HasMany
    {
        return $this->hasMany(CaseTimeline::class, 'case_id')->orderByDesc('date')->orderByDesc('id');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
