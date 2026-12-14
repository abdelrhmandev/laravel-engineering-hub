<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Setting extends Model
{
    use LogsActivity {
        shouldLogEvent as protected shouldLogEventWithSpatieRules;
    }

    public const CACHE_KEY = 'settings';

    protected $table = 'settings';

    protected $guarded = [];

    protected $fillable = [
        'key',
        'label',
        'type',
        'value',
    ];

    public $timestamps = false;

    protected static function booted(): void
    {
        static::saved(function () {
            Cache::forget(self::CACHE_KEY);
        });

        static::deleted(function () {
            Cache::forget(self::CACHE_KEY);
        });
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('settings')
            ->logOnly(['value'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    protected function shouldLogEvent(string $eventName): bool
    {
        return ActivityLogSetting::isEnabledFor(static::class)
            && $this->shouldLogEventWithSpatieRules($eventName);
    }

    public function getDescriptionForEvent(string $eventName): string
    {
        return "Setting [{$this->key}] {$eventName}";
    }

    public function tapActivity($activity, string $eventName): void
    {
        $activity->properties = [
            'key' => $this->key,
            'old' => $this->getOriginal('value'),
            'new' => $this->value,
        ];
    }
}
