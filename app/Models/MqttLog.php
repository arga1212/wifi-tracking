<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MqttLog extends Model
{
    public $timestamps = false;

    protected $fillable = ['device_id', 'topic', 'payload', 'received_at'];

    protected $casts = [
        'payload' => 'array',
        'received_at' => 'datetime',
    ];

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }
}
