@include('partials.sidebar')
@include('partials.navbar')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="./css/sidebar.css" rel="stylesheet">
    <link href="{{ asset('css/employeeForm.css') }}" rel="stylesheet">
    <title>Delete Employee</title>
</head>
<body>
    <div class="container">
        <div class="sidebar">
            @include('partials.sidebar')
        </div>
        <div class="main-content">
            @include('partials.navbar')
            <header>
                <h1>Delete Employee</h1>
            </header>
            <main>
                <form action="{{ route('employeedata-destroy', $employee->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="form-delete">
                        <p>Are you sure you want to delete the following employee?</p>
                        <ul>
                            <li><strong>Employee ID:</strong> {{ $employee->employee_id }}</li>
                            <li><strong>Employee Name:</strong> {{ $employee->name }}</li>
                            <li><strong>Study Level:</strong> {{ $employee->studyLevel }}</li>
                            <li><strong>Pass Poto:</strong> {{ $employee->employeeImage }}</li>
                            <li><strong>Basic Salary:</strong> {{ $employee->basicSalary }}</li>
                        </ul>
                    </div>
                    <button type="submit" class="btn btn