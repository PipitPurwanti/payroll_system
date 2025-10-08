<?php

namespace App\Http\Controllers;

use App\Models\EmployeeData;
use App\Models\Overtime;
use Illuminate\Http\Request;

class OvertimeController extends Controller
{
    public function index()
{
    $overtimes = Overtime::with('employee')->get(); // Eager loading employee
    return view('partials.overtime', compact('overtimes'));
}

    public function create()
    {
        $employees = EmployeeData::all();
        return view('partials.overtimeForm', compact('employees'));
    }

    public function store(Request $request)
    {
     
        $request->validate([
            'employee_id' => 'required|exists:employeedatas,id',  
            'project_description' => 'required|string|max:255',
            'overtime_hours' => 'required|numeric|min:0',
            'date' => 'required|date',
        ]);

         // Ambil data karyawan berdasarkan ID yang dipilih
        $employee = EmployeeData::find($request->employee_id);
           
        // Menghitung tarif lembur per jam berdasarkan gaji pokok karyawan
        // Mengambil gaji pokok karyawan dari database dan membaginya dengan 176 jam
        $overtime_rate = $employee->basicSalary / 176; // Basic salary dibagi 176 jam (jumlah jam standar per bulan)

        $overtime_hours = $request->overtime_hours; // Jumlah jam lembur yang dimasukkan
        $overtime_cost = $overtime_hours * $overtime_rate; // Biaya lembur = jam lembur * tarif lembur

       
        // Simpan data lembur ke tabel Overtime
        Overtime::create([
            'employee_id' => $request->employee_id,
            'employee_name' => $employee->name, // Nama karyawan
            'project_description' => $request->project_description, // Deskripsi proyek
            'overtime_hours' => $overtime_hours, // Jumlah jam lembur
            'overtime_cost' => $overtime_cost, // Biaya lembur
            'dated' => $request->date, // Tanggal lembur
        ]);

        return redirect()->route('overtime.index')->with('success', 'Overtime added successfully.');
    }


    public function edit($id)
{
    $overtime = Overtime::findOrFail($id);
    $employees = EmployeeData::all();
    return view('partials.editOvertime', compact('overtime', 'employees'));
}

    public function update(Request $request, $id)
{
    $request->validate([
        'employee_id' => 'required|exists:employeedatas,id',
        'project_description' => 'required|string|max:255',
        'overtime_hours' => 'required|numeric|min:0',
        'dated' => 'required|date',
    ]);

    $overtime = Overtime::findOrFail($id);
    
    // Ambil data karyawan berdasarkan ID yang dipilih
    $employee = EmployeeData::find($request->employee_id);

    // Menghitung tarif lembur per jam berdasarkan gaji pokok karyawan
    $overtime_rate = $employee->basicSalary / 176; // Basic salary dibagi 176 jam (jumlah jam standar per bulan)

    // Menghitung biaya lembur yang baru
    $overtime_hours = $request->overtime_hours;
    $overtime_cost = $overtime_hours * $overtime_rate;

    // Update data lembur
    $overtime->employee_id = $request->employee_id;
    $overtime->project_description = $request->project_description;
    $overtime->overtime_hours = $overtime_hours;
    $overtime->overtime_cost = $overtime_cost; // Update dengan biaya lembur yang baru
    $overtime->dated = $request->dated;
    $overtime->save();

    return redirect()->route('overtime.index')->with('success', 'Overtime updated successfully');
}public function destroy($id)
{
    $overtime = Overtime::findOrFail($id); // Mencari data overtime berdasarkan ID
    $overtime->delete(); // Menghapus data overtime
    return redirect()->route('overtime.index')->with('success', 'Overtime deleted successfully.');
}

}
