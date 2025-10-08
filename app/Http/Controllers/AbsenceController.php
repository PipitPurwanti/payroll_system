<?php

namespace App\Http\Controllers;

use App\Models\Absence;
use App\Models\EmployeeData;
use Illuminate\Http\Request;

class AbsenceController extends Controller
{
    public function index()
    {
        $absences = Absence::with('employee')->get();
        $employees = EmployeeData::all();
        return view('partials.absence', compact('absences', 'employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employeedatas,id',
            'reason_for_absence' => 'required|string',
            'absence_days' => 'required|integer',
            'dated' => 'required|date',
        ]);

        // Ambil data karyawan berdasarkan ID yang dipilih
        $employee = EmployeeData::find($request->employee_id);
        
        // Menghitung tarif absence per jam berdasarkan gaji pokok karyawan
        // Mengambil gaji pokok karyawan dari database dan membaginya dengan 26 hari
        $absence_rate = $employee->basicSalary / 26; // Basic salary dibagi 26 hari (jumlah hari kerja standar per bulan)

        $absence_days = $request->absence_days; // Jumlah ketidak hadiran yang dimasukkan
        $absence_cost = $absence_days * $absence_rate; // Biaya ketidakhadiran = hari kerja * tarif absen

                
        Absence::create([
            'employee_id' => $request->employee_id,
            'reason_for_absence' => $request->reason_for_absence,
            'absence_days' => $request->absence_days,
            'absence_cost' => $absence_cost,
            'dated' => $request->dated,
        ]);

        return redirect()->route('absences.index')->with('success', 'Absence recorded successfully.');
    }

    public function edit(Absence $absence)
    {
        return response()->json($absence);
    }

    public function update(Request $request, Absence $absence)
    {
        $request->validate([
            'employee_id' => 'required|exists:employeedatas,id',
            'reason_for_absence' => 'required|string',
            'absence_days' => 'required|integer',
            'dated' => 'required|date',
        ]);

        // Ambil data karyawan berdasarkan ID yang dipilih
        $employee = EmployeeData::find($request->employee_id);
        
         // Menghitung tarif absence per jam berdasarkan gaji pokok karyawan
        // Mengambil gaji pokok karyawan dari database dan membaginya dengan 26 hari
        $absence_rate = $employee->basicSalary / 26; // Basic salary dibagi 26 hari (jumlah hari kerja standar per bulan)

        $absence_days = $request->absence_days; // Jumlah ketidak hadiran yang dimasukkan
        $absence_cost = $absence_days * $absence_rate; // Biaya ketidakhadiran = hari kerja * tarif absen

        $absence->update([
            'employee_id' => $request->employee_id,
            'reason_for_absence' => $request->reason_for_absence,
            'absence_days' => $request->absence_days,
            'absence_cost' => $absence_cost,
            'dated' => $request->dated,
        ]);

        return redirect()->route('absences.index')->with('success', 'Absence updated successfully.');
    }

    public function destroy(Absence $absence)
    {
        $absence->delete();
        return redirect()->route('absences.index')->with('success', 'Absence deleted successfully.');
    }
}