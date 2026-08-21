<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GameweekBoostRequest extends Model
{
    use HasFactory;

    /**
     * There is deliberately no `season` column - the table carries a unique index on `user_id`
     * alone, so a user only ever has one row. The season is derived from `week_identifier`
     * (see the `season` accessor) and a new season reuses the same row.
     */
    protected $fillable = [
        'user_id',
        'week_identifier',
        'status',
        'approved_by',
        'approved_at',
        'rejection_reason',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
    ];

    /**
     * The season label a given date falls in, e.g. "2026-27".
     *
     * Premier League seasons run August -> May, so July is used as the rollover point:
     * July onwards belongs to the season starting that calendar year, January to June
     * belongs to the season that started the year before.
     */
    public static function seasonForDate(Carbon $date): string
    {
        $year = (int) $date->year;

        return $date->month >= 7
            ? $year . '-' . substr((string) ($year + 1), -2)
            : ($year - 1) . '-' . substr((string) $year, -2);
    }

    /**
     * The season label for an ISO week identifier such as "2026-34".
     *
     * The week is resolved to a real date first: "2026-01" is 29 Dec 2025, which belongs to
     * season 2025-26, so the ISO year cannot be used at face value.
     */
    public static function seasonForWeekIdentifier(?string $weekIdentifier): ?string
    {
        if (!$weekIdentifier || !preg_match('/^(\d{4})-(\d{1,2})$/', $weekIdentifier, $parts)) {
            return null;
        }

        $date = Carbon::now()->setISODate((int) $parts[1], (int) $parts[2])->startOfDay();

        return self::seasonForDate($date);
    }

    /**
     * Derived attribute - the season this boost was taken in.
     */
    public function getSeasonAttribute(): ?string
    {
        return self::seasonForWeekIdentifier($this->week_identifier);
    }

    /**
     * Was this boost taken in the season that contains $date?
     */
    public function belongsToSeasonOf(Carbon $date): bool
    {
        return $this->season !== null && $this->season === self::seasonForDate($date);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }
}
