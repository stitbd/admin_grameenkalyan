<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\CareerService;
use App\Models\Career;
use Validator;
use DB;

class CareerController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:career.view')->only(['index']);
        $this->middleware('permission:career.delete')->only(['destroy', 'bulkDelete']);
    }
    public function bulkDelete(Request $request)
    {
        $ids = $request->input('ids', []);

        if (empty($ids) || !is_array($ids)) {
            return back()->with('error', 'Please select at least one item to delete.');
        }

        try {
            $count = Career::whereIn('id', $ids)->delete();
            return back()->with('success', $count . ' item(s) have been deleted successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong! Please try again.');
        }
    }
    public function index(Request $request, CareerService $service)
    {

        try {
            $rows = $service->getCareer($request);
            return view('backend.career.index', compact('rows'));
        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => 'Something went wrong!Please try again',
            ], 400);
        }
    }



    public function destroy($id)
    {
        $galleryObj = Career::find($id);
        $galleryObj->delete();
        return back()->with('success', 'The item has been deleted successfully!');
    }
}
