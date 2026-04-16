<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Combo extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'user_id',
        'title',
        'slug',
        'description',
        'thumbnail',
        'difficulty',
        'tags',
        'view_count',
        'download_count',
        'rating_avg',
        'ai_quality_score',
        'ai_quality_summary',
        'ai_meta',
        'status',
        'is_featured',
        'price_type',
    ];

    protected function casts(): array
    {
        return [
            'tags' => 'array',
            'is_featured' => 'boolean',
            'rating_avg' => 'decimal:2',
            'ai_quality_score' => 'decimal:1',
            'ai_meta' => 'array',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function prompts(): HasMany
    {
        return $this->hasMany(Prompt::class)->orderBy('order_index');
    }

    public function tagsList(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'combo_tags');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function collections(): BelongsToMany
    {
        return $this->belongsToMany(Collection::class, 'collection_combos');
    }
}
