<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $employee = Employee::all();
        return view('employee.index', compact('employee'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('employee.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'   => 'required',
            'email'  => 'required|email|unique:employees,email',
            'address' => 'nullable',
            'phone'  => 'nullable',
            'image'  => 'nullable|image',
            'date_of_birth' => 'nullable|date',
            'status' => 'nullable|string',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('images', 'public');
        }

        Employee::create($data);

        return redirect()->route('employee.index')->with('success', 'Employee created successfully.');
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $employee = Employee::find($id);
        return view('employee.edit', compact('employee'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $employee = Employee::find($id);

        $data = $request->validate([
            'name'   => 'required',
            'email'  => 'required|email|unique:employees,email,' . $employee->id,
            'address' => 'nullable',
            'phone'  => 'nullable',
            'image'  => 'nullable|image',
             'date_of_birth' => 'nullable|date',
            'status' => 'nullable|string',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('images', 'public');
        } else (
            $data['image'] = $employee->image
        );

        $employee->update($data);

        return redirect()->route('employee.index')->with('success', 'Employee Updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $employee = Employee::find($id);
        $employee->delete();
        return redirect()->route('employee.index')->with('success', 'Employee Delete succssfully');
    }
}
