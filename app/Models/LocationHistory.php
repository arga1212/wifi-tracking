<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LocationHistory extends Model
{
    protected $fillable = [
        'device_id', 'from_access_point_id', 'to_access_point_id', 'rssi',
    ];

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }

    public function fromAccessPoint(): BelongsTo
    {
        return $this->belongsTo(AccessPoint::class, 'from_access_point_id');
    }

    public function toAccessPoint(): BelongsTo
    {
        return $this->belongsTo(AccessPoint::class, 'to_access_point_id');
    }
}
