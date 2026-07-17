<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Device extends Model
{
    protected $fillable = [
        'category_id', 'device_code', 'device_mac', 'device_name',
        'description', 'status', 'last_seen',
    ];

    protected $casts = [
        'last_seen' => 'datetime',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function currentLocation(): HasOne
    {
        return $this->hasOne(CurrentLocation::class);
    }

    public function locationHistories(): HasMany
    {
        return $this->hasMany(LocationHistory::class);
    }

    public function mqttLogs(): HasMany
    {
        return $this->hasMany(MqttLog::class);
    }

    /**
     * Device is "online" if last_seen is within the configured interval.
     */
    public function getIsOnlineAttribute(): bool
    {
        if (!$this->last_seen || $this->status !== 'active') {
            return false;
        }

        $interval = (int) Setting::get('online_interval', 60);
        return $this->last_seen->greaterThanOrEqualTo(now()->subSeconds($interval));
    }

    /**
     * Signal strength level based on RSSI.
     */
    public function getRssiLevelAttribute(): string
    {
        $rssi = $this->currentLocation?->rssi;

        if ($rssi === null) return 'unknown';
        if ($rssi >= -55) return 'good';
        if ($rssi >= -70) return 'fair';
        return 'weak';
    }
}
