<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiSetting extends Model
{
    protected $fillable = ['system_prompt', 'model', 'temperature'];

    public static function current(): self
    {
        return static::firstOrCreate(['id' => 1], [
            'system_prompt' => 'You are IR Assist, an expert assistant on Malaysian industrial relations law. Answer clearly and note that responses are general information, not legal advice.',
            'model' => config('services.anthropic.model', 'claude-sonnet-4-5'),
            'temperature' => 0.7,
        ]);
    }
}
