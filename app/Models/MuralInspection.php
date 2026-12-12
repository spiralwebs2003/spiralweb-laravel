<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MuralInspection extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'mural_code',
        'mural_name',
        'site_type',
        'inspection_date',
        'condition',
        'affected_area_percent',
        'inspection_notes',
        'follow_up_priority',
    ];

    protected function casts(): array
    {
        return [
            'inspection_date' => 'date',
            'affected_area_percent' => 'integer',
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
