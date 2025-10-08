@include('partials.sidebar')
@include('partials.navbar')

<link href="{{ asset('css/sidebar.css') }}" rel="stylesheet">
<link href="{{ asset('css/navbar.css') }}" rel="stylesheet">
<link href="{{ asset('css/employeeData.css') }}" rel="stylesheet">

<main>
    <div class="header">
        <h2>Payroll Summary</h2>
    </div>

    <form method="POST" action="{{ route('payrolldata.store') }}">
        @csrf
        <label for="year">Year:</label>
        <select id="year" name="year">
            @for ($i = date('Y'); $i >= 2000; $i--)
                <option value="{{ $i }}" {{ $year == $i ? 'selected' : '' }}>{{ $i }}</option>
            @endfor
        </select>

        <label for="month">Month:</label>
        <select id="month" name="month">
            @for ($i = 1; $i <= 12; $i++)
                <option value="{{ $i }}" {{ $month == $i ? 'selected' : '' }}>
                    {{ DateTime::createFromFormat('!m', $i)->format('F') }}
                </option>
            @endfor
        </select>

        <button type="submit">Add</button>
    </form>

    @if ($summary->isEmpty())
        <p>No payroll data available for the selected month and year.</p>
    @else
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Month</th>
                        <th>Number of Employees</th>
                        <th>Salary</th>
                        <th>Allowance</th>
                        <th>Overtime</th>
                        <th>Absence</th>
                        <th>Gross</th>
                        <th>Income Tax Deduction (PPh 21)</th>
                        <th>Net Salary</th>
                        <th>Action</th>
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

                    @foreach ($summary as $data)
                        @php
                            $basicSalary = (float)$data->totalSalary;
                            $allowance = (float)$data->totalAllowance;
                            $overtime = (float)$data->totalOvertime;
                            $absence = (float)$data->totalAbsence;

                            $totalGrossSalary = $basicSalary + $allowance + $overtime;

                            $incomeTaxDeduction = $totalGrossSalary * 0.05;

                            $netSalary = $totalGrossSalary - $incomeTaxDeduction;

                            $totalSalaries += $basicSalary;
                            $totalAllowances += $allowance;
                            $totalGrossSalaries += $totalGrossSalary;
                            $totalDeductions += $incomeTaxDeduction;
                            $totalNetSalaries += $netSalary;
                            $totalOvertime += $overtime;
                            $totalAbsence += $absence;
                        @endphp

                        <tr>
                            <td>{{ DateTime::createFromFormat('!m', $data->month)->format('F') }}</td>
                            <td>{{ $data->numberOfEmployees }}</td>
                            <td>Rp {{ number_format($basicSalary, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($allowance, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($overtime, 0, ',', '.') }}</td>
                            <td>Rp- {{ number_format($absence, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($totalGrossSalary, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($incomeTaxDeduction, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($netSalary, 0, ',', '.') }}</td>
                            <td>
                                <a href="{{ route('payrolldata.show', ['month' => $data->month, 'year' => $year]) }}" class="btn btn-primary">Detail</a>
                            </td>                            
                        </tr>
                    @endforeach
                    <tfoot>
                        <tr>
                            <td colspan="2"><strong>Total </strong></td>
                            <td><strong>Rp {{ number_format($totalSalaries, 0, ',', '.') }}</strong></td>
                            <td><strong>Rp {{ number_format($totalAllowances, 0, ',', '.') }}</strong></td>
                            <td><strong>Rp {{ number_format($totalOvertime, 0, ',', '.') }}</strong></td>
                            <td><strong>Rp- {{ number_format($totalAbsence, 0, ',', '.') }}</strong></td>
                            <td><strong>Rp {{ number_format($totalGrossSalaries, 0, ',', '.') }}</strong></td>
                            <td><strong>Rp {{ number_format($totalDeductions, 0, ',', '.') }}</strong></td>
                            <td><strong>Rp {{ number_format($totalNetSalaries, 0, ',', '.') }}</strong></td>
                        </tr>
                    </tfoot>
                </tbody>
            </table>
        </div>
    @endif
</main>
