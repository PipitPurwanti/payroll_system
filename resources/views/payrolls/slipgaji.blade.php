@extends('layouts.pdf')  <!-- Ensure this layout file exists -->

@section('content')
<div style="width: 100%; max-width: 600px; margin: auto; padding: 20px; font-family: Arial, sans-serif; border: 1px solid #ccc; border-radius: 8px;">
    <div style="text-align: center; margin-bottom: 20px;">
        <img src="{{ asset('images/logopayrol.png') }}" alt="Logo" style="width: 100px;"/>
        <h1 style="font-size: 22px; margin: 0;">Salary Slip</h1>
        <h2 style="font-size: 18px; margin: 5px 0;">For {{ $payrolldata->employee->name }}</h2>
        <h3 style="font-size: 16px; margin: 5px 0;">Employee ID: {{ $payrolldata->employee->employee_id }}</h3>
    </div>

    <h2 style="margin-top: 20px; font-size: 18px;">Salary Details</h2>
    <table style="width: 100%; margin-top: 10px; border-collapse: collapse; font-size: 14px;">
        <thead>
            <tr>
                <th style="border: 1px solid black; padding: 8px; background-color: #f2f2f2;">Detail</th>
                <th style="border: 1px solid black; padding: 8px; background-color: #f2f2f2;">Amount</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="border: 1px solid black; padding: 8px;">Basic Salary</td>
                <td style="border: 1px solid black; padding: 8px;">Rp {{ number_format($payrolldata->basicSalary, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td style="border: 1px solid black; padding: 8px;">Allowance</td>
                <td style="border: 1px solid black; padding: 8px;">Rp {{ number_format($payrolldata->allowance, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td style="border: 1px solid black; padding: 8px;">Overtime Cost</td>
                <td style="border: 1px solid black; padding: 8px;">Rp {{ number_format($payrolldata->overtime_cost, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td style="border: 1px solid black; padding: 8px;">Absence Cost</td>
                <td style="border: 1px solid black; padding: 8px;">Rp {{ number_format($payrolldata->absence_cost, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td style="border: 1px solid black; padding: 8px;">Gross Salary</td>
                <td style="border: 1px solid black; padding: 8px;">Rp {{ number_format($payrolldata->gross_salary, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td style="border: 1px solid black; padding: 8px;">Income Tax Deduction (PPh 21)</td>
                <td style="border: 1px solid black; padding: 8px;">Rp {{ number_format($incomeTaxDeduction, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td style="border: 1px solid black; padding: 8px; font-weight: bold;">Net Salary</td>
                <td style="border: 1px solid black; padding: 8px; font-weight: bold;">Rp {{ number_format($netSalary, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div style="margin-top: 20px; text-align: center;">
        <p style="font-size: 12px; margin: 0;">This is a computer-generated document and does not require a signature.</p>
    </div>
</div>
@endsection