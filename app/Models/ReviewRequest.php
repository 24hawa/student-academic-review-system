<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReviewRequest extends Model
{
    protected $fillable = [
        'review_category_id',
        'subject_reference_code',
        'justification',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviewCategory(): BelongsTo
    {
        return $this->belongsTo(ReviewCategory::class);
    }
}
