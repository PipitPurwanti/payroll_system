@include('partials.sidebar')
@include('partials.navbar')

<link href="{{ asset('css/employeeForm.css') }}" rel="stylesheet">

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Employee</title>
</head>
<body>
    <header>
        <h1>Add New Employee</h1>
    </header>

    <main>
        <form action="{{ route('employeedata-store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label for="name">Employee Name:</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required>
                @error('name')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="studyLevel">Study Level:</label>
                <input type="text" id="studyLevel" name="studyLevel" value="{{ old('studyLevel') }}" required>
                @error('studyLevel')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="name">Designation:</label>
                <input type="text" id="designation" name="designation" value="{{ old('designation') }}" required>
                @error('designation')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="basicSalary">Basic Salary:</label>
                <input type="text" id="basicSalary" name="basicSalary" value="{{ old('basicSalary') }}" required>
                @error('basicSalary')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="name">Allowance:</label>
                <input type="text" id="allowance" name="allowance" value="{{ old('allowance') }}" required>
                @error('allowance')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="employeeImage">Pass Foto:</label>
                <input type="file" id="employeeImage" name="employeeImage">
                @error('employeeImage')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>


            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </main>
</body>
</html>
