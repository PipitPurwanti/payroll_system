@extends('layouts.app')

@section('content')
@include('partials.sidebar')
@include('partials.navbar')

<link href="{{ asset('css/sidebar.css') }}" rel="stylesheet">
<link href="{{ asset('css/navbar.css') }}" rel="stylesheet">
<link href="{{ asset('css/overtimeForm.css') }}" rel="stylesheet">

<main>
    <h1>Edit Overtime Entry</h1>

    <form action="{{ route('overtime.update', $overtime->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label for="employee_id">Employee Name:</label>
            <select id="employee_id" name="employee_id" required>
                @foreach ($employees as $employee)
                    <option value="{{ $employee->id }}" {{ $overtime->employee_id == $employee->id ? 'selected' : '' }}>
                        {{ $employee->name }}
                    </option>
                @endforeach
            </select>
            @error('employee_id')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="project_description">Project Description:</label>
            <input type="text" id="project_description" name="project_description" value="{{ $overtime->project_description }}" required>
            @error('project_description')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="overtime_hours">Overtime Hours:</label>
            <input type="number" id="overtime_hours" name="overtime_hours" value="{{ $overtime->overtime_hours }}" required min="0">
            @error('overtime_hours')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="dated">Date:</label>
            <input type="date" id="dated" name="dated" value="{{ $overtime->dated }}" required>
            @error('dated')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</main>
@endsection