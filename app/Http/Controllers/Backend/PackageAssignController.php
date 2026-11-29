<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Division;
use App\Models\HealthCenter;
use App\Models\Package;
use App\Models\PackageAssign;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PackageAssignController extends Controller
{
    public function report(Request $request)
    {
        $packages  = Package::orderBy('id')->get();
        $divisions = Division::get();
        $rows = null;
        $package = null;

        // package select na korle kono list dekhabe na
        if (is_numeric($request->package_id)) {
            $package = Package::find($request->package_id);

            $rows = HealthCenter::with(['getDivision', 'getDistrict', 'getUpazilla'])
                ->whereIn('id', PackageAssign::where('package_id', $request->package_id)->select('healthcenter_id'))
                ->when(is_numeric($request->division_id), fn($q) => $q->where('division_id', $request->division_id))
                ->when(is_numeric($request->district_id), fn($q) => $q->where('district_id', $request->district_id))
                ->when(is_numeric($request->upazilla_id), fn($q) => $q->where('upazilla_id', $request->upazilla_id))
                ->when($request->filled('q'), fn($q) => $q->where('name', 'like', '%' . $request->q . '%'))
                ->orderBy('name')
                ->paginate(25)
                ->withQueryString();
        }

        return view('backend.package-assign.index', compact('rows', 'package', 'packages', 'divisions'));
    }

    public function destroy($packageId, $healthCenterId)
    {
        PackageAssign::where('package_id', $packageId)
            ->where('healthcenter_id', $healthCenterId)
            ->delete();

        return back()->with('success', 'Health center has been unassigned successfully!');
    }
    public function bulkDestroy(Request $request)
    {
        $request->validate([
            'package_id'         => 'required|integer',
            'healthcenter_ids'   => 'required|array|min:1',
            'healthcenter_ids.*' => 'integer',
        ], [
            'healthcenter_ids.required' => 'Please select at least one health center',
        ]);

        $count = PackageAssign::where('package_id', $request->package_id)
            ->whereIn('healthcenter_id', $request->healthcenter_ids)
            ->delete();

        return back()->with('success', $count . ' health center(s) unassigned successfully!');
    }


    public function create()
    {
        $packages = Package::orderBy('id')->get();
        $divisions = Division::get();
        $healthCenters = HealthCenter::where('is_active', 1)
            ->orderBy('name')
            ->get(['id', 'name', 'division_id', 'district_id', 'upazilla_id', 'address']);

        // package_id => [assigned healthcenter ids]
        $assigned = PackageAssign::get(['package_id', 'healthcenter_id'])
            ->groupBy('package_id')
            ->map(fn($rows) => $rows->pluck('healthcenter_id')->values());

        return view('backend.package-assign.create', compact('packages', 'divisions', 'healthCenters', 'assigned'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'package_id'         => 'required|integer',
            'healthcenter_ids'   => 'required|array|min:1',
            'healthcenter_ids.*' => 'integer',
        ], [
            'package_id.required'       => 'Please select a package',
            'healthcenter_ids.required' => 'Please select at least one health center',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $packageId = (int) $request->package_id;
            $healthCenterIds = array_unique($request->healthcenter_ids);

            $existing = PackageAssign::where('package_id', $packageId)
                ->whereIn('healthcenter_id', $healthCenterIds)
                ->pluck('healthcenter_id')
                ->all();

            $now = now();
            $rows = [];
            foreach (array_diff($healthCenterIds, $existing) as $hcId) {
                $rows[] = [
                    'package_id'      => $packageId,
                    'healthcenter_id' => $hcId,
                    'created_at'      => $now,
                    'updated_at'      => $now,
                ];
            }

            foreach (array_chunk($rows, 500) as $chunk) {
                PackageAssign::insert($chunk);
            }

            DB::commit();

            $msg = count($rows) . ' health center(s) assigned successfully!';
            if (count($existing)) {
                $msg .= ' (' . count($existing) . ' already assigned, skipped)';
            }
            return redirect('/admin/package-assign/report')->with('success', $msg);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Something went wrong! ' . $e->getMessage());
        }
    }
}