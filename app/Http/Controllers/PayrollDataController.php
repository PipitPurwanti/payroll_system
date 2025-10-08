<?php

namespace App\Http\Controllers;

use App\Models\Absence;
use App\Models\Payrolldata;
use App\Models\EmployeeData;
use App\Models\Overtime;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PayrollDataController extends Controller
{
    public function index(Request $request)
{
    $year = $request->input('year', date('Y'));
    $month = $request->input('month');

    // Ambil data payroll
    $payrolldatas = Payrolldata::with('employee')
        ->when($month, function ($query) use ($month) {
            return $query->where('month', $month);
        })
        ->where('year', $year)
        ->get();

    // Ambil summary data dan hitung total lembur dan potongan
    $summary = Payrolldata::selectRaw('month, count(*) as numberOfEmployees, 
            sum(basicSalary) as totalSalary, 
            sum(allowance) as totalAllowance,
            sum(overtime_cost) as totalOvertime,
            sum(absence_cost) as totalAbsence,
            sum(gross_salary) as totalGrossSalary,
            sum(income_tax) as totalIncomeTax,
            sum(net_salary) as totalNetSalary')
        ->where('year', $year)
        ->when($month, function ($query) use ($month) {
            return $query->where('month', $month);
        })
        ->groupBy('month')
        ->get();

    // Hitung total keseluruhan salary, allowance, overtime, gross income, income tax, dan net salary
    $grandTotalSalary = $summary->sum('totalSalary');
    $grandTotalAllowance = $summary->sum('totalAllowance');
    $grandTotalOvertime = $summary->sum('totalOvertime');
    $grandTotalAbsence = $summary->sum('totalAbsence');
    $grandTotalGrossSalary = $summary->sum('totalGrossSalary');
    $grandTotalIncomeTax = $summary->sum('totalIncomeTax');
    $grandTotalNetSalary = $summary->sum('totalNetSalary');

    return view('payrolls.payrolldata', compact('summary', 'year', 'month', 
                'grandTotalSalary', 'grandTotalAllowance', 
                'grandTotalOvertime', 'grandTotalAbsence', 
                'grandTotalGrossSalary', 'grandTotalIncomeTax', 'grandTotalNetSalary'));
}

public function store(Request $request)
{
    // Validasi request
    $validated = $request->validate([
        'year' => 'required|integer',
        'month' => 'required|integer|min:1|max:12',
    ]);

    // Ambil semua data karyawan
    $employees = EmployeeData::all();

    foreach ($employees as $employee) {
        // Cek apakah sudah ada data payroll untuk bulan dan tahun yang diminta
        $existingPayroll = Payrolldata::where('year', $validated['year'])
            ->where('month', $validated['month'])
            ->where('employee_id', $employee->id)
            ->first();

        if (!$existingPayroll) {
            // Ambil data lembur untuk karyawan di bulan dan tahun yang diminta
            $overtime = Overtime::where('employee_id', $employee->id)
                ->whereYear('dated', $validated['year'])
                ->whereMonth('dated', $validated['month'])
                ->sum('overtime_cost');  // Jumlahkan biaya lembur untuk bulan tersebut

            // Ambil data absensi untuk karyawan di bulan dan tahun yang diminta
            $absence = Absence::where('employee_id', $employee->id)
                ->whereYear('dated', $validated['year'])
                ->whereMonth('dated', $validated['month'])
                ->sum('absence_cost');  // Jumlahkan biaya absensi untuk bulan tersebut

            // Ambil gaji pokok dan tunjangan
            $basicSalary = $employee->basicSalary ?? 0;
            $allowance = $employee->allowance ?? 0;

            // Hitung total gaji termasuk lembur dan absensi
            $gross_salary = $basicSalary + $allowance + $overtime - $absence;

            // Hitung pajak penghasilan (contoh: 5% dari gaji kotor)
            $income_tax = $gross_salary * 0.05;

            // Hitung gaji bersih
            $net_salary = $gross_salary - $income_tax;

            // Simpan data payroll ke dalam tabel
            Payrolldata::create([
                'year' => $validated['year'],
                'month' => $validated['month'],
                'employee_id' => $employee->id,
                'basicSalary' => $basicSalary,
                'allowance' => $allowance,
                'overtime_cost' => $overtime,  // Jumlah lembur
                'absence_cost' => $absence,  // Jumlah absensi
                'gross_salary' => $gross_salary,
                'income_tax' => $income_tax,
                'net_salary' => $net_salary,
            ]);
        }
    }

    return redirect()->route('payrolldata.index')
        ->with('success', 'Payroll data has been added successfully.');
}

    public function show($month, $year)
    {
        // Fetch the payroll data for the specific month and year
        $monthlyDetail = Payrolldata::with('employee')
            ->where('month', $month)
            ->where('year', $year)
            ->get();

        // Calculate totals for the summary
        $numberOfEmployees = $monthlyDetail->count();
        $totalSalary = $monthlyDetail->sum('basicSalary');
        $totalAllowance = $monthlyDetail->sum('allowance');
        $totalOvertime = $monthlyDetail->sum('overtime_cost');
        $totalAbsence = $monthlyDetail->sum('absence_cost');
        $totalGrossSalary = $monthlyDetail->sum('totalGrossSalary');

        return view('payrolls.monthlyDetail', compact(
            'monthlyDetail', 
            'month', 
            'year', 
            'numberOfEmployees', 
            'totalSalary', 
            'totalAllowance', 
            'totalOvertime', 
            'totalAbsence', 
            'totalGrossSalary'
        ));
    }
public function showMonthlyDetail($year, $month)
{
    // Fetch the detailed payroll data for the selected month and year
    $monthlyDetail = PayrollData::with('employee')
        ->where('year', $year)
        ->where('month', $month)
        ->get();

    // Calculate income tax and net salary for each record
    foreach ($monthlyDetail as $payrollData) {
        $payrollData->incomeTax = 0.05 * $payrollData->gross_salary; // Example: 5% tax rate
        $payrollData->netSalary = $payrollData->gross_salary - $payrollData->incomeTax;
    }

    // Calculate totals for summary
    $totalSalary = $monthlyDetail->sum('basicSalary');
    $totalAllowance = $monthlyDetail->sum('allowance');
    $totalOvertime = $monthlyDetail->sum('overtime_cost');
    $totalAbsence = $monthlyDetail->sum('absence_cost');
    $totalGrossSalary = $monthlyDetail->sum('gross_salary');
    $totalIncomeTax = $monthlyDetail->sum('incomeTax');
    $totalNetSalary = $monthlyDetail->sum('netSalary');

    return view('payrolls.monthlyDetail', compact(
        'monthlyDetail', 
        'month', 
        'year', 
        'totalSalary', 
        'totalAllowance', 
        'totalOvertime', 
        'totalAbsence', 
        'totalGrossSalary', 
        'totalIncomeTax', 
        'totalNetSalary'
    ));
}


public function slipgajiShowSlip($id)
{
    $payrolldata = Payrolldata::with('employee')->findOrFail($id);

    // Calculate income tax deduction and net salary
    $incomeTaxDeduction = 0.05 * $payrolldata->gross_salary; // Assuming 5% tax rate
    $netSalary = $payrolldata->gross_salary - $incomeTaxDeduction;

    // Pass these values to the view
    return view('payrolls.slipgaji', compact('payrolldata', 'incomeTaxDeduction', 'netSalary'));
}

public function slipgajiDownloadSlip($id)
{
    $payrolldata = Payrolldata::with('employee')->findOrFail($id);

    // Calculate income tax deduction and net salary
    $incomeTaxDeduction = 0.05 * $payrolldata->gross_salary; // Assuming 5% tax rate
    $netSalary = $payrolldata->gross_salary - $incomeTaxDeduction;

    // Generate the PDF using the slipgaji view with A5 paper size
    $pdf = PDF::loadView('payrolls.slipgaji', compact('payrolldata', 'incomeTaxDeduction', 'netSalary'))
              ->setPaper('A5', 'portrait');

    // Return the PDF file to be downloaded
    return $pdf->download('slip_gaji_' . $payrolldata->employee->name . '.pdf');
}
}