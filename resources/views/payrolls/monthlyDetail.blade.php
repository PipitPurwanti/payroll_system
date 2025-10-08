@extends('layouts.app')

@section('content')
@include('partials.sidebar')
@include('partials.navbar')

<link href="{{ asset('css/sidebar.css') }}" rel="stylesheet">
<link href="{{ asset('css/navbar.css') }}" rel="stylesheet">
<link href="{{ asset('css/monthly.css') }}" rel="stylesheet">

<div class="main-container">
    <div class="container mt-5">
        <h1 class="mb-4">Payroll Summary for Month: {{ DateTime::createFromFormat('!m', $month)->format('F') }}, Year: {{ $year }}</h1>

        <!-- Detailed Employee Payroll Data -->
        <div class="card mt-4">
            <div class="card-header">
                Detailed Employee Payroll Data
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Employee ID</th>
                            <th scope="col">Employee Name</th>
                            <th scope="col">Salary</th>
                            <th scope="col">Allowance</th>
                            <th scope="col">Overtime</th>
                            <th scope="col">Absence</th>
                            <th scope="col">Gross Salary</th>
                            <th scope="col">Income Tax Deduction (PPh 21)</th>
                            <th scope="col">Net Salary</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $totalSalaries = 0;
                            $totalAllowances = 0;
                            $totalGrossSalaries = 0;
                            $totalDeductions = 0;
                            $totalNetSalaries = 0;
                            $totalOvertime = 0;
                            $totalAbsence = 0;
                        @endphp

                        @foreach($monthlyDetail as $index => $detail)
                            @php
                                // Pastikan salary dan allowances adalah numeric
                                $basicSalary = (float) $detail->basicSalary;
                                $allowance = (float) $detail->allowance;
                                $overtime = (float) $detail->overtime_cost; // Menggunakan overtime_cost
                                $absence = (float) $detail->absence_cost;   // Menggunakan absence_cost

                                // Hitung total gross salary
                                $total_gross_salary = $basicSalary + $allowance + $overtime;

                                // Hitung income tax deduction (5% dari total gross salary)
                                $income_tax_deduction = $total_gross_salary * 0.05;

                                // Hitung net salary (gross salary dikurangi income tax deduction)
                                $net_salary = $total_gross_salary - $income_tax_deduction;

                                // Jumlahkan total
                                $totalSalaries += $basicSalary;
                                $totalAllowances += $allowance;
                                $totalGrossSalaries += $total_gross_salary;
                                $totalDeductions += $income_tax_deduction;
                                $totalNetSalaries += $net_salary;
                                $totalOvertime += $overtime;
                                $totalAbsence += $absence; // Menjumlahkan absence
                            @endphp

                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $detail->employee->employee_id }}</td>
                                <td>{{ $detail->employee->name }}</td>
                                <td>Rp {{ number_format($basicSalary, 2, ',', '.') }}</td>
                                <td>Rp {{ number_format($allowance, 2, ',', '.') }}</td>
                                <td>Rp {{ number_format($overtime, 2, ',', '.') }}</td>
                                <td>Rp- {{ number_format($absence, 2, ',', '.') }}</td>
                                <td>Rp {{ number_format($total_gross_salary, 2, ',', '.') }}</td>
                                <td>Rp {{ number_format($income_tax_deduction, 2, ',', '.') }}</td>
                                <td>Rp {{ number_format($net_salary, 2, ',', '.') }}</td>
                                <td>
                                    <div class="link-group">
                                        <a href="{{ route('slipgaji.show', ['id' => $detail->id]) }}" class="btn btn-view">View</a>
                                        <a href="{{ route('slipgaji.download', ['id' => $detail->id]) }}" class="btn btn-pdf">PDF</a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3"><strong>Total Keseluruhan</strong></td>
                            <td>{{ number_format($totalSalaries, 0, ',', '.') }}</td>
                            <td>{{ number_format($totalAllowances, 0, ',', '.') }}</td>
                            <td>{{ number_format($totalOvertime, 0, ',', '.') }}</td>
                            <td>{{ number_format($totalAbsence, 0, ',', '.') }}</td>
                            <td>{{ number_format($totalGrossSalaries, 0, ',', '.') }}</td>
                            <td>{{ number_format($totalDeductions, 0, ',', '.') }}</td> <!-- Total Income Tax -->
                            <td>{{ number_format($totalNetSalaries, 0, ',', '.') }}</td> <!-- Total Net Salary -->
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="mt-4">
            <a href="{{ route('payrolldata.index') }}" class="btn btn-primary">Back to Payroll Data</a>
        </div>
    </div>
</div>
@endsection