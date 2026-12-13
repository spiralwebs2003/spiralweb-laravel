<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Topic extends Model
{
    // CUSTOMIZATION 3: Rename this model and update the fillable fields for your topic.
    use HasFactory;

    protected $fillable = [
        'user_id',
        'topic_code',
        'topic_name',
        'category',
        'record_date',
        'condition',
        'affected_percent',
        'record_notes',
        'follow_up_priority',
    ];

    protected function casts(): array
    {
        return [
            'record_date' => 'date',
            'affected_percent' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function calculatePriority(string $condition, int $affectedArea): string
    {
        // Evaluate in priority order; the first matching rule wins.
        if ($condition === 'Damaged' || $affectedArea >= 50) {
            return 'Urgent';
        }

        if ($condition === 'Peeling' || $affectedArea >= 20) {
            return 'Scheduled';
        }

        return 'Routine';
    }
}
