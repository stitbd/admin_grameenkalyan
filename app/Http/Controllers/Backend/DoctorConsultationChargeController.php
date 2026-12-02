<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\DoctorConsultationCharge;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class DoctorConsultationChargeController extends Controller
{

    public function __construct()
    {
        $this->middleware('permission:doctor-consultation-charge.view')->only(['index']);
        $this->middleware('permission:doctor-consultation-charge.create')->only(['create', 'store']);
        $this->middleware('permission:doctor-consultation-charge.edit')->only(['edit', 'update']);
        $this->middleware('permission:doctor-consultation-charge.delete')->only(['destroy']);
    }
    public function index(Request $request)
    {
        $rows = DoctorConsultationCharge::query()
            ->when($request->q, function ($query, $q) {
                $query->where('amount', 'like', "%{$q}%");
            })
            ->orderBy('id', 'desc')
            ->paginate(20);

        return view('backend.doctor-consultation-charge.index', compact('rows'));
    }

    public function create()
    {
        return view('backend.doctor-consultation-charge.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'amount' => 'required|numeric|min:0',
            'status' => 'required|in:1,2,3', // 1=included,2=optional,3=free
        ], [
            'amount.required' => 'Amount is Required',
            'amount.numeric'  => 'Amount must be a number',
            'amount.min'      => 'Amount can not be negative',
            'status.required' => 'Status is Required',
            'status.in'       => 'Invalid status selected',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            DoctorConsultationCharge::create([
                'amount' => $request->amount,
                'status' => $request->status,
            ]);

            DB::commit();
            return redirect('/admin/doctor-consultation-charge')->with('success', 'Doctor Consultation Charge has been created successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Something went wrong! ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $row = DoctorConsultationCharge::findOrFail($id);
        return view('backend.doctor-consultation-charge.edit', compact('row'));
    }

    public function update(Request $request, $id)
    {
        $row = DoctorConsultationCharge::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'amount' => 'required|numeric|min:0',
            'status' => 'required|in:1,2,3', // 1=included,2=optional,3=free
        ], [
            'amount.required' => 'Amount is Required',
            'amount.numeric'  => 'Amount must be a number',
            'amount.min'      => 'Amount can not be negative',
            'status.required' => 'Status is Required',
            'status.in'       => 'Invalid status selected',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $row->update([
                'amount' => $request->amount,
                'status' => $request->status,
            ]);

            DB::commit();
            return redirect('/admin/doctor-consultation-charge')->with('success', 'Data has been updated successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Something went wrong! ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $row = DoctorConsultationCharge::findOrFail($id);

        try {
            $row->delete();
            return back()->with('success', 'The item has been deleted successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong! Please try again');
        }
    }
}