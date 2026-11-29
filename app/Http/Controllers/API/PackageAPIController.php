<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\API\BaseController as BaseController;
use App\Models\CardRegistrationCharge;
use App\Models\DoctorConsultationCharge;
use App\Models\HealthCenter;
use App\Models\HealthPackageContent;
use App\Models\Package;
use App\Models\PackageAssign;
use App\Models\PackageCategory;
use App\Models\TestName;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PackageAPIController extends BaseController
{
    public function getHealthPackageContent()
    {
        try {
            $content = HealthPackageContent::latest('id')->first();

            if (!$content) {
                return response()->json([
                    'success' => false,
                    'message' => 'Content not found',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Data has been delivered!',
                'data'    => [
                    'id'                         => $content->id,
                    'banner_image'               => $content->banner_image ? url($content->banner_image) : null,
                    'banner_title'               => $content->banner_title,
                    'banner_subtitle'            => $content->banner_subtitle,
                    'heading'                    => $content->heading,
                    'title_one'                  => $content->title_one,
                    'title_two'                  => $content->title_two,
                    'description'                => $content->description,
                    'feature_one'                => $content->feature_one,
                    'feature_two'                => $content->feature_two,
                    'feature_three'              => $content->feature_three,
                    'health_card_title'          => $content->health_card_title,
                    'health_card_description'    => $content->health_card_description,
                    'custom_package_title'       => $content->custom_package_title,
                    'custom_package_description' => $content->custom_package_description,
                    'custom_package_button_text' => $content->custom_package_button_text,
                ],
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong! Please try again',
            ], 400);
        }
    }

    public function getPackageHealthCenters(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'package_id'  => 'required|integer|exists:packages,id',
            'division_id' => 'nullable|integer',
            'district_id' => 'nullable|integer',
            'upazilla_id' => 'nullable|integer',
            'q'           => 'nullable|string|max:191',
        ], [
            'package_id.required' => 'Package id is required',
            'package_id.exists'   => 'Package not found',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            $healthCenters = HealthCenter::query()
                ->with(['getDivision:id,name', 'getDistrict:id,name', 'getUpazilla:id,name'])
                ->where('is_active', 1)
                // package_assigns table theke ei package er healthcenter id gulo
                ->whereIn('id', PackageAssign::where('package_id', $request->package_id)->select('healthcenter_id'))
                ->when($request->division_id, fn($q, $v) => $q->where('division_id', $v))
                ->when($request->district_id, fn($q, $v) => $q->where('district_id', $v))
                ->when($request->upazilla_id, fn($q, $v) => $q->where('upazilla_id', $v))
                ->when($request->q, fn($q, $v) => $q->where('name', 'like', "%{$v}%"))
                ->orderBy('name')
                ->get();

            $data = $healthCenters->map(function ($h) {
                return [
                    'id'            => $h->id,
                    'name'          => $h->name,
                    'division_id'   => $h->division_id,
                    'division_name' => optional($h->getDivision)->name,
                    'district_id'   => $h->district_id,
                    'district_name' => optional($h->getDistrict)->name,
                    'upazilla_id'   => $h->upazilla_id,
                    'upazilla_name' => optional($h->getUpazilla)->name,
                    'banner_image'  => $h->banner_image ? url($h->banner_image) : null,
                    'contact_info'  => $h->contact_info,
                    'address'       => $h->address,
                    'map_location'  => $h->map_location,
                ];
            })->values();

            return response()->json([
                'success' => true,
                'message' => 'Data has been delivered!',
                'total'   => $data->count(),
                'data'    => $data,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong! Please try again',
            ], 400);
        }
    }

    public function getPackages(Request $request)
    {
        try {
            $packages = Package::query()
                ->with(['category:id,name', 'details.test:id,name'])
                ->where('is_active', true)
                ->when($request->category_id, function ($query, $categoryId) {
                    $query->where('category_id', $categoryId);
                })
                ->when($request->q, function ($query, $q) {
                    $query->where('name', 'like', "%{$q}%");
                })
                ->orderByRaw('serial_no IS NULL ASC')
                ->orderBy('serial_no', 'ASC')
                ->orderBy('id', 'desc')
                ->get();



            $data = $packages->map(function ($p) {
                return [
                    'id'               => $p->id,
                    'serial_no'               => $p->serial_no,
                    'name'             => $p->name,
                    'category_id'      => $p->category_id,
                    'category_name'    => optional($p->category)->name,
                    'thumbnail_image'  => $p->thumbnail_image ? url($p->thumbnail_image) : null,
                    'description'      => $p->description,
                    'long_description' => $p->long_description,
                    'total_rate'       => (float) $p->total_rate,
                    'doctor_charge' => (float) $p->doctor_charge,
                    'doctor_charge_discount' => (float) $p->doctor_charge_discount,
                    'final_doctor_charge' => (float) $p->final_doctor_charge,
                    'total_discount'   => (float) $p->total_discount,
                    'total_amount'     => (float) $p->total_amount,
                    'total_tests'      => $p->details->count(),
                    'tests'            => $p->details->map(function ($d) {
                        return [
                            'test_id'          => $d->test_id,
                            'name'             => optional($d->test)->name,
                            'rate'             => (float) $d->rate,
                            'discount_type'    => (int) $d->discount_type,
                            'discount_percent' => (float) $d->discount_percent,
                            'discount'         => (float) $d->discount,
                            'net_price'        => (float) $d->net_price,
                        ];
                    })->values(),
                ];
            })->values();

            return response()->json([
                'success' => true,
                'message' => 'Data has been delivered!',
                'data'    => $data,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong! Please try again',
            ], 400);
        }
    }
    public function getPackageCategories()
    {
        try {
            $categories = PackageCategory::all();
            return response()->json([
                'success' => true,
                'message' => 'Data has been delivered!',
                'data'    => $categories,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong! Please try again',
            ], 400);
        }
    }
    public function test_list()
    {
        try {
            $tests = TestName::all();
            return response()->json([
                'success' => true,
                'message' => 'Data has been delivered!',
                'data'    => $tests,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong! Please try again',
            ], 400);
        }
    }
    public function cardCharge()
    {
        try {
            $card = CardRegistrationCharge::first();

            return response()->json([
                'success' => true,
                'amount' => $card ? $card->amount : 0,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong! Please try again',
            ], 400);
        }
    }
    public function doctor_charge()
    {
        try {
            $charge = DoctorConsultationCharge::first();

            return response()->json([
                'success' => true,
                'data' => $charge,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong! Please try again',
            ], 400);
        }
    }
}