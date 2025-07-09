<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;
use App\Models\Department;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('department')->get();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        $departments = Department::all();
        return view('users.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|confirmed',
            'role' => 'required|in:admin,accountant,staff',
            'assigned_department_id' => 'nullable|exists:departments,id',
        ]);

        // Require assigned_department_id if role is staff
        if ($data['role'] === 'staff' && empty($data['assigned_department_id'])) {
            return back()->withErrors(['assigned_department_id' => 'Department is required for staff users.'])->withInput();
        }

        $user = User::create([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
            'assigned_department_id' => $data['assigned_department_id'] ?? null
        ]);

        $user->assignRole($data['role']);

        return redirect()->route('users.index');
    }
}