<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Shift extends Model
{
    
    protected $fillable = ['name', 'start_time', 'duration_minutes', 'is_enabled'];

    protected $casts = [
        'duration_minutes' => 'integer',
        'is_enabled' => 'boolean',
    ];

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function scopeEnabled($query)
    {
        return $query->where('is_enabled', true);
    }

    public function startsAtOn(string $date): Carbon
    {
        return Carbon::parse($date . ' ' . $this->start_time);
    }

    public function endsAtOn(string $date): Carbon
    {
        return $this->startsAtOn($date)->addMinutes($this->duration_minutes);
    }

    public function overlapsWith(Shift $other): bool
    {
        $start = $this->startsAtOn('2000-01-02');
        $end = $this->endsAtOn('2000-01-02');

        foreach (['2000-01-01', '2000-01-02', '2000-01-03'] as $day) {
            if ($other->startsAtOn($day) < $end && $other->endsAtOn($day) > $start) {
                return true;
            }
        }

        return false;
    }

    public function startLabel(): string
    {
        return substr($this->start_time, 0, 5);
    }

    public function endLabel(): string
    {
        $end = $this->endsAtOn('2000-01-01');
        return $end->format('H:i') . ($end->day > 1 ? ' (+1 day)' : '');
    }
}
