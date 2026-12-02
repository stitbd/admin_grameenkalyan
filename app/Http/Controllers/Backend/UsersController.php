<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;
use App\Models\User;
use Validator;
use DB;
use Auth;
use Hash;

class UsersController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:user.view')->only(['index']);
        $this->middleware('permission:user.create')->only(['create', 'store']);
        $this->middleware('permission:user.edit')->only(['edit', 'update']);
        $this->middleware('permission:user.delete')->only(['destroy']);
    }

    // Super Admin ছাড়া অন্য কেউ Super Admin role দিতে পারবে না
    private function assignableRoles()
    {
        return Role::when(!Auth::user()->hasRole('Super Admin'), function ($q) {
            $q->where('name', '!=', 'Super Admin');
        })->orderBy('name')->get();
    }

    public function index(Request $request)
    {
        $rows = User::with('roles')
            ->when($request->q, function ($q) use ($request) {
                $q->where(function ($q2) use ($request) {
                    $q2->where('name', 'like', '%' . $request->q . '%')
                        ->orWhere('email', 'like', '%' . $request->q . '%');
                });
            })
            ->orderBy('id', 'desc')
            ->paginate(30)
            ->appends($request->query());

        return view('backend.user.index', compact('rows'));
    }

    public function create()
    {
        $roles = $this->assignableRoles();
        return view('backend.user.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'roles'    => 'required|array|min:1',
            'roles.*'  => 'exists:roles,id',
        ], [
            'roles.required' => 'Please select at least one role.',
        ]);

        DB::beginTransaction();
        try {
            $user = User::create([
                'name'      => $request->name,
                'email'     => $request->email,
                'password'  => bcrypt($request->password),
                'is_active' => 1,
            ]);

            $user->syncRoles(Role::whereIn('id', $request->roles)->get());

            DB::commit();
            return redirect('/admin/user')->with('success', 'New User has been created successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(Request $request, $id)
    {
        if ($request->active) {
            $status = $request->active == 'true' ? 1 : 0;

            User::where('id', $id)->update(['is_active' => $status]);
            return back()->with('success', 'User status has been updated successfully!');
        }

        return back();
    }

    public function edit($id)
    {
        $row         = User::with('roles')->findOrFail($id);
        $roles       = $this->assignableRoles();
        $userRoleIds = $row->roles->pluck('id')->toArray();

        return view('backend.user.edit', compact('row', 'roles', 'userRoleIds'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'password' => 'nullable|confirmed',
            'roles'    => 'required|array|min:1',
            'roles.*'  => 'exists:roles,id',
        ], [
            'roles.required' => 'Please select at least one role.',
        ]);

        DB::beginTransaction();
        try {
            $user = User::findOrFail($id);

            $data = ['name' => $request->name];

            // password দিলে তবেই change হবে
            if ($request->filled('password')) {
                $data['password'] = bcrypt($request->password);
            }

            $user->update($data);
            $user->syncRoles(Role::whereIn('id', $request->roles)->get());

            DB::commit();
            return redirect('/admin/user')->with('success', 'User info has been updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', $e->getMessage());
        }
    }
    public function destroy($id)
    {
        if ((int) $id === (int) Auth::id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $user = User::findOrFail($id);
        $user->syncRoles([]);
        $user->delete();

        return back()->with('success', 'User has been deleted successfully!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    public function myProfile()
    {
        $userProfile = User::where('id', authID())->first();
        return view('backend.user_profile.profile', compact('userProfile'));
    }

    public function editProfile()
    {
        $userProfile = User::where('id', authID())->first();
        return view('backend.user_profile.edit', compact('userProfile'));
    }

    public function updateProfile(Request $request)
    {
        DB::beginTransaction();
        try {
            User::where('id', authID())->update([
                'name'  => $request->name,
                'email' => $request->email,
            ]);

            DB::commit();
            return redirect('/admin/my-profile');
        } catch (\Exception $e) {
            DB::rollBack();
            echo 'Caught exception: ', $e->getMessage(), "\n";
        }
    }

    public function changePassword()
    {
        return view('backend.user_profile.change_password');
    }

    public function updatePassword(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'password'         => 'min:8|required_with:confirm_password|same:confirm_password',
                'confirm_password' => 'min:8|required',
            ],
            [
                'password.required'         => 'Password is required',
                'password.min'              => 'Password must be at least 8 characters and should contain a small letter, a capital letter and a number',
                'confirm_password.required' => 'Confirm Password field is required',
            ]
        );

        if (Hash::check($request->input('old_password'), Auth::user()->password)) {
            if ($validator->fails()) {
                return back()->with('error', 'Password and Confirm Password are not same!');
            } else {
                User::where('id', authID())->update([
                    'password' => bcrypt($request->password),
                ]);
                return redirect('/admin/my-profile')->with('success', 'Password has been created successfully!');
            }
        } else {
            return back()->with('error', 'Incorrect  password.');
        }
    }
}