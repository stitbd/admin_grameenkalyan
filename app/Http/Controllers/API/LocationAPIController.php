<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\API\BaseController as BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class LocationAPIController extends BaseController
{
    // 1. Division list
    public function getDivisions()
    {
        try {
            $data = DB::table('divisions')
                ->select('id', 'name', 'bn_name')
                ->orderBy('name')
                ->get();

            return $this->success($data);
        } catch (\Exception $e) {
            return $this->failed();
        }
    }

    // 2. District list (division_id diye)
    public function getDistricts(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'division_id' => 'required|integer|exists:divisions,id',
        ], [
            'division_id.required' => 'Division id is required',
            'division_id.exists'   => 'Division not found',
        ]);

        if ($validator->fails()) {
            return $this->invalid($validator);
        }

        try {
            $data = DB::table('districts')
                ->select('id', 'name', 'bn_name', 'division_id')
                ->where('division_id', $request->division_id)
                ->orderBy('name')
                ->get();

            return $this->success($data);
        } catch (\Exception $e) {
            return $this->failed();
        }
    }

    // 3. Upazilla list (district_id diye)
    public function getUpazillas(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'district_id' => 'required|integer|exists:districts,id',
        ], [
            'district_id.required' => 'District id is required',
            'district_id.exists'   => 'District not found',
        ]);

        if ($validator->fails()) {
            return $this->invalid($validator);
        }

        try {
            $data = DB::table('upazillas')
                ->select('id', 'name', 'bn_name', 'district_id')
                ->where('district_id', $request->district_id)
                ->orderBy('name')
                ->get();

            return $this->success($data);
        } catch (\Exception $e) {
            return $this->failed();
        }
    }

    // ---------- response helpers ----------
    private function success($data)
    {
        return response()->json([
            'success' => true,
            'message' => 'Data has been delivered!',
            'total'   => $data->count(),
            'data'    => $data,
        ], 200);
    }

    private function invalid($validator)
    {
        return response()->json([
            'success' => false,
            'message' => $validator->errors()->first(),
            'errors'  => $validator->errors(),
        ], 422);
    }

    private function failed()
    {
        return response()->json([
            'success' => false,
            'message' => 'Something went wrong! Please try again',
        ], 400);
    }
}