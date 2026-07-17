<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Device;
use App\Http\Requests\DeviceRequest;
use Illuminate\Http\Request;

class DeviceController extends Controller
{
    public function index(Request $request)
    {
        $query = Device::with(['category', 'currentLocation.accessPoint.location']);

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                  $q->where('device_name', 'like', "%{$search}%")
                  ->orWhere('device_code', 'like', "%{$search}%")
                  ->orWhere('device_mac', 'like', "%{$search}%");
            });
        }

        if ($category = $request->get('category')) {
            $query->where('category_id', $category);
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $devices = $query->latest()->paginate(15);
        $categories = Category::all();

        return view('devices.index', compact('devices', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('devices.create', compact('categories'));
    }

    public function store(DeviceRequest $request)
    {
        $data = $request->validated();
        $data['device_mac'] = strtoupper($data['device_mac']);
        Device::create($data);

        return redirect()->route('devices.index')->with('success', 'Device berhasil ditambahkan');
    }

    public function show(Device $device)
    {
        $device->load(['category', 'currentLocation.accessPoint.location']);
        $histories = $device->locationHistories()
            ->with(['fromAccessPoint.location', 'toAccessPoint.location'])
            ->latest()
            ->limit(50)
            ->get();
        $mqttLogs = $device->mqttLogs()->latest('received_at')->limit(20)->get();
        $rssiReadings = $mqttLogs->reverse()->values()->map(fn ($log) => [
            'label' => $log->received_at->format('d/m H:i'),
            'rssi' => $log->payload['rssi'] ?? null,
        ])->filter(fn ($reading) => $reading['rssi'] !== null)->values();

        return view('devices.show', compact('device', 'histories', 'mqttLogs', 'rssiReadings'));
    }

    public function edit(Device $device)
    {
        $categories = Category::all();
        return view('devices.edit', compact('device', 'categories'));
    }

    public function update(DeviceRequest $request, Device $device)
    {
        $data = $request->validated();
        $data['device_mac'] = strtoupper($data['device_mac']);
        $device->update($data);

        return redirect()->route('devices.index')->with('success', 'Device berhasil diperbarui');
    }

    public function destroy(Device $device)
    {
        $device->delete();
        return redirect()->route('devices.index')->with('success', 'Device berhasil dihapus');
    }
}
