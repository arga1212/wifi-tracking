<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\LocationHistory;
use App\Models\MqttLog;
use App\Models\Location;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class HistoryController extends Controller
{
    public function movements(Request $request)
    {
        $query = $this->movementQuery($request);

        $histories = $query->latest()->paginate(25);
        $devices = Device::orderBy('device_name')->get();

        $locations = Location::orderBy('building')->orderBy('location_name')->get();

        return view('history.movements', compact('histories', 'devices', 'locations'));
    }

    public function exportMovements(Request $request): StreamedResponse
    {
        $filename = 'riwayat-perpindahan-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($request) {
            $output = fopen('php://output', 'w');
            fputcsv($output, ['Waktu', 'Device', 'Kode Device', 'Dari Lokasi', 'Dari AP', 'Ke Lokasi', 'Ke AP', 'RSSI (dBm)']);

            $this->movementQuery($request)->latest()->chunkById(500, function ($histories) use ($output) {
                foreach ($histories as $history) {
                    fputcsv($output, [
                        $history->created_at->format('Y-m-d H:i:s'),
                        $history->device?->device_name,
                        $history->device?->device_code,
                        $history->fromAccessPoint?->location?->location_name,
                        $history->fromAccessPoint?->ap_name,
                        $history->toAccessPoint?->location?->location_name,
                        $history->toAccessPoint?->ap_name,
                        $history->rssi,
                    ]);
                }
            });
            fclose($output);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function mqttLogs(Request $request)
    {
        $query = MqttLog::with('device');

        if ($device = $request->get('device')) {
            $query->where('device_id', $device);
        }

        if ($dateFrom = $request->get('date_from')) {
            $query->whereDate('received_at', '>=', $dateFrom);
        }

        if ($dateTo = $request->get('date_to')) {
            $query->whereDate('received_at', '<=', $dateTo);
        }

        $logs = $query->latest('received_at')->paginate(25);
        $devices = Device::orderBy('device_name')->get();

        return view('history.mqtt-logs', compact('logs', 'devices'));
    }

    private function movementQuery(Request $request)
    {
        $query = LocationHistory::with([
            'device.category',
            'fromAccessPoint.location',
            'toAccessPoint.location',
        ]);

        if ($device = $request->integer('device')) {
            $query->where('device_id', $device);
        }

        if ($location = $request->integer('location')) {
            $query->where(function ($query) use ($location) {
                $query->whereHas('fromAccessPoint', fn ($ap) => $ap->where('location_id', $location))
                    ->orWhereHas('toAccessPoint', fn ($ap) => $ap->where('location_id', $location));
            });
        }

        if ($dateFrom = $request->get('date_from')) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo = $request->get('date_to')) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        return $query;
    }
}
