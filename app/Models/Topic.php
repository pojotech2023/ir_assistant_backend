<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Topic extends Model
{
    protected $fillable = ['title', 'slug', 'description', 'image_path'];

    public function cases(): BelongsToMany
    {
        return $this->belongsToMany(CourtCase::class, 'case_topic', 'topic_id', 'case_id');
    }
}
