<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:role.view')->only(['index']);
        $this->middleware('permission:role.create')->only(['create', 'store']);
        $this->middleware('permission:role.edit')->only(['edit', 'update']);
        $this->middleware('permission:role.delete')->only(['destroy']);
    }
    // Roles that must not be edited or deleted
    private array $protected = ['Super Admin', 'Developer'];

    private function groupedPermissions()
    {
        return Permission::orderBy('name')->get()->groupBy(function ($p) {
            return explode('.', $p->name)[0]; // bank.list => bank
        });
    }

    public function index()
    {
        $roles = Role::with('permissions')->orderBy('id')->get();
        return view('backend.role.index', compact('roles'));
    }

    public function create()
    {
        $groups = $this->groupedPermissions();
        return view('backend.role.create', compact('groups'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:100|unique:roles,name',
            'permissions'  => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $role = Role::create(['name' => $request->name, 'guard_name' => 'web']);
        $role->syncPermissions(Permission::whereIn('id', $request->permissions ?? [])->get());

        return redirect()->route('role.index')->with('success', 'Role created successfully.');
    }

    public function edit($id)
    {
        $role     = Role::findOrFail($id);
        $groups   = $this->groupedPermissions();
        $assigned = $role->permissions->pluck('id')->toArray();

        return view('backend.role.edit', compact('role', 'groups', 'assigned'));
    }

    public function update(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        $request->validate([
            'name'         => ['required', 'string', 'max:100', Rule::unique('roles', 'name')->ignore($role->id)],
            'permissions'  => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        // Protected role: name cannot change
        if (!in_array($role->name, $this->protected)) {
            $role->update(['name' => $request->name]);
        }

        $role->syncPermissions(Permission::whereIn('id', $request->permissions ?? [])->get());

        return redirect()->route('role.index')->with('success', 'Role updated successfully.');
    }

    public function destroy($id)
    {
        $role = Role::findOrFail($id);

        // Protected role check
        if (in_array($role->name, $this->protected)) {
            return back()->with('error', 'This role cannot be deleted.');
        }

        // Check if role is assigned to any user
        if ($role->users()->exists()) {
            return back()->with('error', 'This role is assigned to users. You cannot delete it.');
        }

        $role->delete();

        return redirect()->route('role.index')->with('success', 'Role deleted successfully.');
    }
}
