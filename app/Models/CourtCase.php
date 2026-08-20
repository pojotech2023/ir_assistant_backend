<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CourtCase extends Model
{
    protected $table = 'cases';

    protected $fillable = [
        'title', 'case_no', 'court', 'award_date', 'industry', 'employment_type',
        'outcome', 'summary', 'facts', 'issues', 'decision', 'principles',
    ];

    protected function casts(): array
    {
        return [
            'award_date' => 'date',
        ];
    }

    public function topics(): BelongsToMany
    {
        return $this->belongsToMany(Topic::class, 'case_topic', 'case_id', 'topic_id');
    }

    public function favouritedBy(): HasMany
    {
        return $this->hasMany(Favourite::class, 'case_id');
    }
}
