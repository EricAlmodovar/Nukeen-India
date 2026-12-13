<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Restaurant extends Model
{
    protected $fillable = ['name', 'cuisine_type', 'description', 'address', 'phone', 'email', 'opening_hours', 'closing_day'];

    public const DAYS = [
        1 => 'Monday',
        2 => 'Tuesday',
        3 => 'Wednesday',
        4 => 'Thursday',
        5 => 'Friday',
        6 => 'Saturday',
        7 => 'Sunday',
    ];

    protected $casts = [
        'closing_day' => 'integer',
    ];

    public function isOpenOn(string $date): bool
    {
        if ($this->closing_day === null) {
            return true;
        }

        return \Carbon\Carbon::parse($date)->dayOfWeekIso !== $this->closing_day;
    }

    public function closingDayName(): ?string
    {
        return self::DAYS[$this->closing_day] ?? null;
    }
}
