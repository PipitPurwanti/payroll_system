<!-- resources/views/partials/overtime_create.blade.php -->
@include('partials.sidebar')
@include('partials.navbar')

<link href="{{ asset('css/sidebar.css') }}" rel="stylesheet">
<link href="{{ asset('css/navbar.css') }}" rel="stylesheet">
<link href="{{ asset('css/overtimeForm.css') }}" rel="stylesheet">

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Overtime</title>
</head>
<body>
    <h1>Create Overtime Entry</h1>

    <!-- Form to create overtime entry -->
    <main>
        <form action="{{ route('overtime.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="employee_name">Employee Name:</label>
                <select id="employee_name" name="employee_id" required>
                    @foreach ($employees as $employee)
                        <option value="{{ $employee->id }}" {{ old('employee_id') == $employee->id ? 'selected' : '' }}>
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
                <input type="text" id="project_description" name="project_description" value="{{ old('project_description') }}" required>
                @error('project_description')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="overtime_hours">Overtime Hours:</label>
                <input type="number" id="overtime_hours" name="overtime_hours" value="{{ old('overtime_hours') }}" required min="0">
                @error('overtime_hours')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="dated">Date:</label>
                <input type="date" id="date" name="date" value="{{ old('date') }}" required>
                @error('date')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </main>

</body>
</html>
