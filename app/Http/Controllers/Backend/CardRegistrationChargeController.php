<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\CardRegistrationCharge;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class CardRegistrationChargeController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:card-registration-charge.view')->only(['index']);
        $this->middleware('permission:card-registration-charge.create')->only(['create', 'store']);
        $this->middleware('permission:card-registration-charge.edit')->only(['edit', 'update']);
        $this->middleware('permission:card-registration-charge.delete')->only(['destroy']);
    }
    public function index(Request $request)
    {
        $rows = CardRegistrationCharge::query()
            ->when($request->q, function ($query, $q) {
                $query->where('amount', 'like', "%{$q}%");
            })
            ->orderBy('id', 'desc')
            ->paginate(20);

        return view('backend.card-registration-charge.index', compact('rows'));
    }

    public function create()
    {
        return view('backend.card-registration-charge.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'amount' => 'required|numeric|min:0',
        ], [
            'amount.required' => 'Amount is Required',
            'amount.numeric'  => 'Amount must be a number',
            'amount.min'      => 'Amount can not be negative',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            CardRegistrationCharge::create(['amount' => $request->amount]);

            DB::commit();
            return redirect('/admin/card-registration-charge')->with('success', 'Card Registration Charge has been created successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Something went wrong! ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $row = CardRegistrationCharge::findOrFail($id);
        return view('backend.card-registration-charge.edit', compact('row'));
    }

    public function update(Request $request, $id)
    {
        $row = CardRegistrationCharge::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'amount' => 'required|numeric|min:0',
        ], [
            'amount.required' => 'Amount is Required',
            'amount.numeric'  => 'Amount must be a number',
            'amount.min'      => 'Amount can not be negative',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $row->update(['amount' => $request->amount]);

            DB::commit();
            return redirect('/admin/card-registration-charge')->with('success', 'Data has been updated successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Something went wrong! ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $row = CardRegistrationCharge::findOrFail($id);

        try {
            $row->delete();
            return back()->with('success', 'The item has been deleted successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong! Please try again');
        }
    }
}
