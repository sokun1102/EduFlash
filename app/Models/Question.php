<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Question extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'quiz_id',
        'content',
    ];

    /**
     * Quiz that the question belongs to.
     *
     * @return BelongsTo<Quiz, Question>
     */
    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    /**
     * Options for the question.
     *
     * @return HasMany<Option>
     */
    public function options(): HasMany
    {
        return $this->hasMany(Option::class);
    }
}

