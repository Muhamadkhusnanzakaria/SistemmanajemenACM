<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with(['employee', 'roles'])->latest()->paginate(15);

        return view('users.index', compact('users'));
    }

    public function create()
    {
        $employees = Employee::whereDoesntHave('user')->orderBy('full_name')->get();
        $roles = Role::orderBy('name')->get();

        return view('users.create', compact('employees', 'roles'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'employee_id' => ['nullable', 'exists:employees,id'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'status' => ['required', 'in:active,inactive,suspended'],
            'roles' => ['array'],
            'roles.*' => ['exists:roles,id'],
        ]);

        $user = User::create([
            'employee_id' => $data['employee_id'] ?? null,
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'status' => $data['status'],
        ]);

        $user->roles()->sync($data['roles'] ?? []);

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        $employees = Employee::where(function ($q) use ($user) {
            $q->whereDoesntHave('user')->orWhere('id', $user->employee_id);
        })->orderBy('full_name')->get();
        $roles = Role::orderBy('name')->get();
        $userRoleIds = $user->roles->pluck('id')->toArray();

        return view('users.edit', compact('user', 'employees', 'roles', 'userRoleIds'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'employee_id' => ['nullable', 'exists:employees,id'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username,' . $user->id],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'string', 'min:8'],
            'status' => ['required', 'in:active,inactive,suspended'],
            'roles' => ['array'],
            'roles.*' => ['exists:roles,id'],
        ]);

        $user->employee_id = $data['employee_id'] ?? null;
        $user->username = $data['username'];
        $user->email = $data['email'];
        $user->status = $data['status'];
        if (! empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }
        $user->save();

        $user->roles()->sync($data['roles'] ?? []);

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil dihapus.');
    }
}
