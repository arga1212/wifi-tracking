<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AccessPointRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $apId = $this->route('access_point')?->id;

        return [
            'location_id' => 'required|exists:locations,id',
            'ap_name' => 'required|string|max:255',
            'mac_address' => ['required', 'string', 'max:17', 'regex:/^([0-9A-Fa-f]{2}:){5}[0-9A-Fa-f]{2}$/', 'unique:access_points,mac_address,' . $apId],
            'description' => 'nullable|string',
        ];
    }
}
