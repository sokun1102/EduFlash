<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuizAnswer extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'quiz_attempt_id',
        'question_id',
        'option_id',
        'is_correct',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'is_correct' => 'boolean',
    ];

    /**
     * Attempt that this answer belongs to.
     *
     * @return BelongsTo<QuizAttempt, QuizAnswer>
     */
    public function attempt(): BelongsTo
    {
        return $this->belongsTo(QuizAttempt::class, 'quiz_attempt_id');
    }

    /**
     * Question that this answer is for.
     *
     * @return BelongsTo<Question, QuizAnswer>
     */
    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }

    /**
     * Option chosen for this answer.
     *
     * @return BelongsTo<Option, QuizAnswer>
     */
    public function option(): BelongsTo
    {
        return $this->belongsTo(Option::class);
    }
}

