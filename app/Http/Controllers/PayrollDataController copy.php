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

        // Fetch payroll data
        $payrolldatas = Payrolldata::with('employee')
            ->when($month, function ($query) use ($month) {
                return $query->where('month', $month);
            })
            ->where('year', $year)
            ->get();

        // Fetch summary data
        $summary = Payrolldata::selectRaw('month, count(*) as numberOfEmployees, 
                sum(basicSalary) as totalSalary, 
                sum(allowance) as totalAllowance,
                sum(overtime_cost) as totalOvertime,
                sum(absence_cost) as totalAbsence,
                sum(gross_salary) as totalGrossSalary')
            ->where('year', $year)
            ->when($month, function ($query) use ($month) {
                return $query->where('month', $month);
            })
            ->groupBy('month')
            ->get();

        // Add income tax and net salary calculations
        foreach ($summary as $data) {
            $data->incomeTax = 0.05 * $data->totalGrossSalary;
            $data->netSalary = $data->totalGrossSalary - $data->incomeTax;
        }

        // Calculate grand totals
        $grandTotalSalary = $summary->sum('totalSalary');
        $grandTotalAllowance = $summary->sum('totalAllowance');
        $grandTotalOvertime = $summary->sum('totalOvertime');
        $grandTotalAbsence = $summary->sum('totalAbsence');
        $grandTotalGrossSalary = $summary->sum('totalGrossSalary');
        $grandTotalIncomeTax = $summary->sum('incomeTax');
        $grandTotalNetSalary = $summary->sum('netSalary');

        return view('payrolls.payrolldata', compact(
            'payrolldatas', 'summary', 'year', 'month', 
            'grandTotalSalary', 'grandTotalAllowance', 
            'grandTotalOvertime', 'grandTotalAbsence', 
            'grandTotalGrossSalary', 'grandTotalIncomeTax', 
            'grandTotalNetSalary'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'year' => 'required|integer',
            'month' => 'required|integer|min:1|max:12',
        ]);

        // Ambil semua data karyawan
        $employees = EmployeeData::all();

        foreach ($employees as $employee) {
            // Cek apakah sudah ada data payroll untuk bulan dan tahun yang diminta
            $existingPayroll = Payrolldata::where('year', $request->year)
                ->where('month', $request->month)
                ->where('employee_id', $employee->id)
                ->first();

            if (!$existingPayroll) {
                // Ambil data lembur untuk karyawan
                $overtime = Overtime::where('employee_id', $employee->id)
                    ->whereYear('dated', $request->year)
                    ->whereMonth('dated', $request->month)
                    ->sum('overtime_cost');

                // Ambil data absensi untuk karyawan
                $absence = Absence::where('employee_id', $employee->id)
                    ->whereYear('dated', $request->year)
                    ->whereMonth('dated', $request->month)
                    ->sum('absence_cost');

                // Ambil gaji pokok dan tunjangan
                $basicSalary = $employee->basicSalary ?? 0;
                $allowance = $employee->allowance ?? 0;

                // Hitung total gaji dan pajak
                $gross_salary = $basicSalary + $allowance + $overtime - $absence;
                $income_tax = $gross_salary * 0.05;
                $net_salary = $gross_salary - $income_tax;

                // Simpan data payroll
                Payrolldata::create([
                    'year' => $request->year,
                    'month' => $request->month,
                    'employee_id' => $employee->id,
                    'basicSalary' => $basicSalary,
                    'allowance' => $allowance,
                    'overtime_cost' => $overtime,
                    'absence_cost' => $absence,
                    'gross_salary' => $gross_salary,
                    'income_tax' => $income_tax,
                    'net_salary' => $net_salary,
                ]);
            }
        }

        return redirect()->route('payrolldata.index')->with('success', 'Payroll data has been added successfully.');
    }

    public function show($month, $year)
    {
        $monthlyDetail = Payrolldata::with('employee')
            ->where('month', $month)
            ->where('year', $year)
            ->get();

        // Periksa jika data ada
        if ($monthlyDetail->isEmpty()) {
            return redirect()->back()->with('error', 'No payroll data found for the selected month and year.');
        }

        // Calculate totals for the summary
        $numberOfEmployees = $monthlyDetail->count();
        $totalSalary = $monthlyDetail->sum('basicSalary');
        $totalAllowance = $monthlyDetail->sum('allowance');
        $totalOvertime = $monthlyDetail->sum('overtime_cost');
        $totalAbsence = $monthlyDetail->sum('absence_cost');
        $totalGrossSalary = $monthlyDetail->sum('gross_salary');
        $totalIncomeTax = $monthlyDetail->sum('income_tax');
        $totalNetSalary = $monthlyDetail->sum('net_salary');

        return view('payrolls.monthlyDetail', compact(
            'monthlyDetail', 
            'numberOfEmployees', 
            'totalSalary', 
            'totalAllowance', 
            'totalOvertime', 
            'totalAbsence', 
            'totalGrossSalary', 
            'totalIncomeTax', 
            'totalNetSalary', 
            'month', 
            'year'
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
        $incomeTaxDeduction = 0.05 * $payrolldata->gross_salary;
        $netSalary = $payrolldata->gross_salary - $incomeTaxDeduction;

        // Pass values to the view
        return view('payrolls.slipgaji', compact('payrolldata', 'incomeTaxDeduction', 'netSalary'));
    }

    public function slipgajiDownloadSlip($id)
    {
        $payrolldata = Payrolldata::with('employee')->findOrFail($id);

        // Calculate income tax deduction and net salary
        $incomeTaxDeduction = 0.05 * $payrolldata->gross_salary;
        $netSalary = $payrolldata->gross_salary - $incomeTaxDeduction;

        // Generate PDF
        $pdf = Pdf::loadView('payrolls.slipgaji', compact('payrolldata', 'incomeTaxDeduction', 'netSalary'))
            ->setPaper('A5', 'portrait');

        // Return the PDF file to be downloaded
        return $pdf->download('slip_gaji_' . $payrolldata->employee->name . '.pdf');
    }
}