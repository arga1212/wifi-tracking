<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AccessPoint extends Model
{
    protected $fillable = ['location_id', 'ap_name', 'mac_address', 'description'];

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function currentLocations(): HasMany
    {
        return $this->hasMany(CurrentLocation::class);
    }
}
