<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\API\BaseController as BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HealthCenterController extends BaseController
{
    public function getHealthCenters(Request $request)
    {
        $centers = DB::table('health_centers as hc')
            ->join('divisions as d', 'd.id', '=', 'hc.division_id')
            ->leftJoin('districts as di', 'di.id', '=', 'hc.district_id')
            ->leftJoin('upazillas as u', 'u.id', '=', 'hc.upazilla_id')
            ->where('hc.is_active', 1)
            ->when($request->filled('division_id'), function ($q) use ($request) {
                $q->where('hc.division_id', $request->division_id);
            })
            ->when($request->filled('keyword'), function ($q) use ($request) {
                $q->where('hc.name', 'like', '%' . $request->keyword . '%');
            })
            ->when($request->filled('health_center_id'), function ($q) use ($request) {
                $q->where('hc.id', $request->health_center_id);
            })
            ->orderBy('hc.id')
            ->select(
                'hc.id',
                'hc.name',
                'hc.division_id',
                'hc.district_id',
                'hc.upazilla_id',
                'hc.banner_image',
                'hc.contact_info',
                'hc.address',
                'hc.map_location',
                'hc.is_active',
                DB::raw("DATE_FORMAT(hc.created_at, '%Y-%m-%dT%H:%i:%s.000Z') as created_at"),
                DB::raw("DATE_FORMAT(hc.updated_at, '%Y-%m-%dT%H:%i:%s.000Z') as updated_at"),
                'd.name as division_name',
                'di.name as district_name',
                'u.name as upazilla_name'
            )
            ->get()
            ->map(function ($item) {
                $item->id           = (int) $item->id;
                $item->division_id  = $item->division_id  !== null ? (int) $item->division_id  : null;
                $item->district_id  = $item->district_id  !== null ? (int) $item->district_id  : null;
                $item->upazilla_id  = $item->upazilla_id  !== null ? (int) $item->upazilla_id  : null;
                $item->is_active    = (int) $item->is_active;
                return $item;
            });

        return response()->json(['data' => $centers]);
    }
}
