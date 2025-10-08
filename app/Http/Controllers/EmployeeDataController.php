<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employeedata;
use Illuminate\Support\Facades\Storage;

class EmployeeDataController extends Controller
{
    public function index()
    {
        $employees = Employeedata::all();
        return view('employees.employeedata', compact('employees'));
    }

    public function create()
    {
        return view('partials.employeeForm');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'studyLevel' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'allowance' => 'required|numeric', // Validate allowance
            'basicSalary' => 'required|numeric',
            'employeeImage' => 'image|nullable|max:2048',
        ]);
    
        // Store the employee data
        $employeeData = new EmployeeData();
        $employeeData->name = $request->name;
        $employeeData->designation = $request->designation;
        $employeeData->allowance = $request->allowance; // Ensure allowance is set
        $employeeData->studyLevel = $request->studyLevel;
        $employeeData->basicSalary = $request->basicSalary;
    
         // Handle the image upload logic if needed
    if ($request->hasFile('employeeImage')) {
        $employeeData->employeeImage = $request->file('employeeImage')->store('employee_images', 'public');
        }
    
        $employeeData->save();
    
        return redirect()->route('employee-index')->with('success', 'Employee data added successfully.');
    }
    

    public function edit($id)
    {
        $employee = Employeedata::findOrFail($id);
        return view('partials.editEmployeeForm', compact('employee'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'allowance' => 'required|integer',
            'studyLevel' => 'required|string|max:255',
            'employeeImage' => 'nullable|image|mimes:jpg,png,jpeg,gif,svg|max:2048',
            'basicSalary' => 'required|integer',
        ]);

        $employee = Employeedata::findOrFail($id);

    // If an image exists, delete it
    if ($request->hasFile('employeeImage')) {
        if ($employee->employeeImage) {
            Storage::disk('public')->delete($employee->employeeImage);
        }
        // Store the new image
        $filePath = $request->file('employeeImage')->store('employee_images', 'public');
        $validated['employeeImage'] = $filePath;
    } else {
        unset($validated['employeeImage']);
    }

    $employee->update($validated);

    return redirect()->route('employee-index')->with('alert', 'Employee updated successfully');
}


    // Fungsi untuk menampilkan form penghapusan data karyawan
    public function delete($id)
    {
        $employee = Employeedata::findOrFail($id);
        return view('employees.deleteEmployeeForm', compact('employee'));
    }

    // Fungsi untuk menghapus data karyawan
    public function destroy($id)
    {
        $employee = Employeedata::findOrFail($id);
        if ($employee->employeeImage){
            Storage::disk('public')->delete($employee->employeeImage);
        }
        $employee->delete();

        return redirect()->route('employee-index')->with('success', 'Employee deleted successfully');
}

}
