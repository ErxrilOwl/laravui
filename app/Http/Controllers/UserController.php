<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Spatie\Permission\Models\Role;
use Illuminate\Validation\Rules;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function index()
    {
        $params = request()->all();
        $sortBy = $params['sort_by'] ?? 'updated_at';
        $sortDir = $params['sort_dir'] ?? 'DESC';
        $perPage = $params['per_page'] ?? $this->perPage;

        $data = User::filter($params)
            ->where('id', '<>', Auth::user()->id)
            ->orderBy($sortBy, $sortDir)
            ->paginate($perPage)
            ->withQueryString();

        return Inertia::render('user/UserIndex', [
            'users' => UserResource::collection($data),
            'user_name' => request()->user_name,
            'role' => request()->role,
            'status' => session('status'),
            'roles' => $this->getRoleOptions()
        ]);
    }

    public function create()
    {
        return Inertia::render('user/UserForm', [
            'roles' => $this->getRoleOptions(),
            'status' => session('status'),
            'email' => session('email'),
            'default_password' => session('default_password')
        ]);
    }

    public function store(Request $request)
    {
        $defaultPassword = Str::random(12);

        $fields = $request->validate([
            'first_name' => ['required', 'max:255'],
            'last_name' => ['required', 'max:255'],
            'email' => ['required', 'unique:users,email'],
            'role' => ['required']
        ]);
        $fields['password'] = Hash::make($defaultPassword);

        $user = User::create($fields);
        $user->assignRole($request->role);

        return redirect()->route('users.create')->with([
            'status' => 'User created successfully',
            'email' => $fields['email'],
            'default_password' => $defaultPassword
        ]);
    }

    public function edit(User $user)
    {
        return Inertia::render('user/UserForm', [
            'user' => $user,
            'isEdit' => true,
            'roles' => $this->getRoles()
        ]);
    }

    public function update(Request $request, User $user)
    {
        $validations = [
            'first_name' => ['required', 'max:255'],
            'last_name' => ['required', 'max:255'],
            'email' => ['required', 'unique:users,email,' . $user->id],
            'role' => ['required']
        ];

        if ($request->password) {
            $validations['password'] = [Rules\Password::defaults()];
        }

        $fields = $request->validate($validations);

        $user->update([...$fields]);
        $user->syncRoles([$request->role]);

        return redirect()->route('users.index')->with('status', 'User updated successfully');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.index')->with('status', 'User deleted successfully');
    }

    private function getRoles()
    {
        return Role::all(['id', 'name']);
    }

    private function getRoleOptions()
    {
        return Role::all(['id', 'name'])->map(function($role) {
            return ['value' => "{$role->id}", 'label' => $role->name];
        });
    }
}
