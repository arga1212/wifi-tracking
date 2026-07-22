<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CurrentLocation extends Model
{
    public $timestamps = false;

    protected $fillable = ['device_id', 'access_point_id', 'rssi', 'nearest_ap_id', 'nearest_rssi', 'updated_at'];

    protected $casts = [
        'updated_at' => 'datetime',
    ];

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }

    public function accessPoint(): BelongsTo
    {
        return $this->belongsTo(AccessPoint::class);
    }

    public function nearestAccessPoint(): BelongsTo
    {
        return $this->belongsTo(AccessPoint::class, 'nearest_ap_id');
    }
}
