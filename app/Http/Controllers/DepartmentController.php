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
        $request->validate(['name' => 'required|string']);
        $code = Department::generateDepartmentCode($request->name);

        Department::create([
            'name' => $request->name,
            'department_code' => $code
        ]);

        return redirect()->route('departments.index');
    }
}