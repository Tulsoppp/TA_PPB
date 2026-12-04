<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AdvisingSchedule extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'is_active' => 'boolean',
        'quota_per_session' => 'integer',
    ];

    public function advisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'advisor_id');
    }

    public function advisingProgresses(): HasMany
    {
        return $this->hasMany(AdvisingProgress::class, 'advising_schedule_id');
    }

    /**
     * Determine which advising methods ('offline', 'online') students may select
     * based on all active advising schedules broadcasted by their advisor.
     *
     * @return array<int, string>
     */
    public static function allowedMethodsForAdvisor(?int $advisorId): array
    {
        if (!$advisorId) {
            return ['offline', 'online'];
        }

        $methods = self::where('advisor_id', $advisorId)
            ->where('is_active', true)
            ->pluck('method');

        if ($methods->isEmpty() || $methods->contains('both')) {
            return ['offline', 'online'];
        }

        $allowed = [];
        if ($methods->contains('offline')) {
            $allowed[] = 'offline';
        }
        if ($methods->contains('online')) {
            $allowed[] = 'online';
        }

        return $allowed ?: ['offline', 'online'];
    }

    /**
     * Whether this schedule supports offline (in-person) advising.
     */
    public function allowsOffline(): bool
    {
        return in_array($this->method, ['offline', 'both'], true);
    }

    /**
     * Whether this schedule supports online (Google Meet) advising.
     */
    public function allowsOnline(): bool
    {
        return in_array($this->method, ['online', 'both'], true);
    }

    /**
     * Human-readable label for the schedule's advising method.
     */
    public function methodLabel(): string
    {
        return match ($this->method) {
            'offline' => 'OFFLINE',
            'online' => 'ONLINE',
            'both' => 'HYBRID',
            default => strtoupper((string) $this->method),
        };
    }

    /**
     * Format ISO schedule_date (Y-m-d) into readable Indonesian date while preserving legacy strings.
     */
    public function formattedDate(): string
    {
        $raw = (string) $this->schedule_date;
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $raw)) {
            try {
                return Carbon::parse($raw)->locale('id')->translatedFormat('l, d F Y');
            } catch (\Throwable) {
                return $raw;
            }
        }

        return $raw;
    }

    /**
     * Date value formatted for HTML <input type="date">.
     */
    public function inputDateValue(): string
    {
        $raw = (string) $this->schedule_date;
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $raw)) {
            return $raw;
        }

        return '2026-11-10';
    }

    /**
     * Start time formatted for HTML <input type="time"> (HH:MM).
     */
    public function inputTimeStart(): string
    {
        if (preg_match('/(\d{2})[:.](\d{2})/', (string) $this->time_range, $m)) {
            return "{$m[1]}:{$m[2]}";
        }

        return '09:00';
    }

    /**
     * End time formatted for HTML <input type="time"> (HH:MM).
     */
    public function inputTimeEnd(): string
    {
        if (preg_match_all('/(\d{2})[:.](\d{2})/', (string) $this->time_range, $matches) && count($matches[0]) >= 2) {
            return "{$matches[1][1]}:{$matches[2][1]}";
        }

        return '15:00';
    }
}
