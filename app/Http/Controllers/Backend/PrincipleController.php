<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Principle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PrincipleController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:principle.view')->only(['index']);
        $this->middleware('permission:principle.create')->only(['create', 'store']);
        $this->middleware('permission:principle.edit')->only(['edit', 'update']);
        $this->middleware('permission:principle.delete')->only(['destroy']);
    }
    public function index(Request $request)
    {
        $rows = Principle::query()
            ->when($request->q, function ($query, $q) {
                $query->where(function ($w) use ($q) {
                    $w->where('title', 'like', "%{$q}%")
                        ->orWhere('number', 'like', "%{$q}%");
                });
            })
            ->orderByRaw('number is null, number asc')
            ->orderBy('id', 'desc')
            ->paginate(20);

        return view('backend.principle.index', compact('rows'));
    }

    public function create()
    {
        return view('backend.principle.create');
    }

    public function store(Request $request)
    {
        $validator = $this->validator($request);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $data = $request->only(['number', 'title', 'description', 'icon']);
            $data['status'] = $request->boolean('status');

            Principle::create($data);

            DB::commit();
            return redirect('/admin/principle')->with('success', 'Principle has been created successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Something went wrong! ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $row = Principle::findOrFail($id);
        return view('backend.principle.edit', compact('row'));
    }

    public function update(Request $request, $id)
    {
        $row = Principle::findOrFail($id);

        $validator = $this->validator($request);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $data = $request->only(['number', 'title', 'description', 'icon']);
            $data['status'] = $request->boolean('status');

            $row->update($data);

            DB::commit();
            return redirect('/admin/principle')->with('success', 'Principle has been updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Something went wrong! ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $row = Principle::findOrFail($id);

        try {
            $row->delete();
            return back()->with('success', 'The item has been deleted successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong! Please try again');
        }
    }

    private function validator(Request $request)
    {
        return Validator::make($request->all(), [
            'number'      => 'nullable|integer|min:0',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon'        => 'nullable|string|max:255',
            'status'      => 'nullable|boolean',
        ], [
            'title.required' => 'Title is Required',
            'number.integer' => 'Number must be a whole number',
        ]);
    }
}
