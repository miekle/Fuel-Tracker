<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::latest()->get();
        return view('departments.index', compact('departments'));
    }

    public function create()
    {
        return view('departments.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'department_head_name' => 'nullable|string',
            'admin_name' => 'nullable|string',
        ]);

        $code = Department::generateDepartmentCode($request->name);

        $department = Department::create([
            'name' => $request->name,
            'department_code' => $code,
            'department_head_name' => $request->department_head_name ?: null,
            'admin_name' => $request->admin_name ?: null,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'id' => $department->id,
                'name' => $department->name,
                'department_code' => $department->department_code,
            ], 201);
        }

        return redirect()->route('departments.index')->with('success', 'Department created successfully.');
    }

    public function edit(Department $department)
    {
        return view('departments.edit', compact('department'));
    }

    public function update(Request $request, Department $department)
    {
        $request->validate([
            'name' => 'required|string',
            'department_head_name' => 'nullable|string',
            'admin_name' => 'nullable|string',
        ]);

        $department->update([
            'name' => $request->name,
            'department_head_name' => $request->department_head_name ?: null,
            'admin_name' => $request->admin_name ?: null,
        ]);

        return redirect()->route('departments.index')->with('success', 'Department updated successfully.');
    }

    public function destroy(Department $department)
    {
        $department->delete();
        return redirect()->route('departments.index')->with('success', 'Department deleted successfully.');
    }
}
