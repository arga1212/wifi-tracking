<?php

namespace App\Http\Controllers;

use App\Models\AccessPoint;
use App\Models\Location;
use App\Http\Requests\AccessPointRequest;
use Illuminate\Http\Request;

class AccessPointController extends Controller
{
    public function index(Request $request)
    {
        $query = AccessPoint::with('location');

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('ap_name', 'like', "%{$search}%")
                  ->orWhere('mac_address', 'like', "%{$search}%");
            });
        }

        if ($location = $request->get('location')) {
            $query->where('location_id', $location);
        }

        $accessPoints = $query->orderBy('ap_name')->paginate(15);
        $locations = Location::all();

        return view('access-points.index', compact('accessPoints', 'locations'));
    }

    public function create()
    {
        $locations = Location::orderBy('building')->orderBy('floor')->get();
        return view('access-points.create', compact('locations'));
    }

    public function store(AccessPointRequest $request)
    {
        $data = $request->validated();
        $data['mac_address'] = strtoupper($data['mac_address']);
        AccessPoint::create($data);

        return redirect()->route('access-points.index')->with('success', 'Access Point berhasil ditambahkan');
    }

    public function edit(AccessPoint $accessPoint)
    {
        $locations = Location::orderBy('building')->orderBy('floor')->get();
        return view('access-points.edit', compact('accessPoint', 'locations'));
    }

    public function update(AccessPointRequest $request, AccessPoint $accessPoint)
    {
        $data = $request->validated();
        $data['mac_address'] = strtoupper($data['mac_address']);
        $accessPoint->update($data);

        return redirect()->route('access-points.index')->with('success', 'Access Point berhasil diperbarui');
    }

    public function destroy(AccessPoint $accessPoint)
    {
        $accessPoint->delete();
        return redirect()->route('access-points.index')->with('success', 'Access Point berhasil dihapus');
    }
}
