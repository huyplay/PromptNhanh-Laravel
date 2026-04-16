<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Prompt extends Model
{
    use HasFactory;

    protected $fillable = [
        'combo_id',
        'title',
        'content',
        'order_index',
        'ai_target',
        'variables',
        'notes',
        'token_estimate',
    ];

    protected function casts(): array
    {
        return [
            'variables' => 'array',
        ];
    }

    public function combo(): BelongsTo
    {
        return $this->belongsTo(Combo::class);
    }

    public function promptVariables(): HasMany
    {
        return $this->hasMany(PromptVariable::class);
    }
}
