@include('partials.sidebar')
{{-- @include('partials.navbar') --}}

<link href="{{ ('/css/sidebar.css') }}"  rel="stylesheet">

<link href="{{ asset('css/editEmployee.css') }}" rel="stylesheet">

<body>
<header>
    <h1>Edit Employee</h1>
</header>

<main>
    <form action="{{ route('employeedata-update', $employee->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="form-edit">
            <label for="employee_id">Employee ID:</label>
            <input type="text" id="employee_id" name="employee_id" value="{{ old('employee_id', $employee->employee_id) }}" required>
        </div>
        
        <div class="form-edit">
            <label for="name">Employee Name:</label>
            <input type="text" id="name" name="name" value="{{ old('name', $employee->name) }}" required>
        </div>
        
        <div class="form-edit">
            <label for="studyLevel">Study Level:</label>
            <input type="text" id="studyLevel" name="studyLevel" value="{{ old('studyLevel', $employee->studyLevel) }}" required>
        </div>
        
        <div class="form-edit">
            <label for="employeeImage">Pass Foto:</label>
            <input type="file" id="employeeImage" name="employeeImage">
        </div>
        
        <div class="form-edit">
            <label for="basicSalary">Basic Salary:</label>
            <input type="text" id="basicSalary" name="basicSalary" value="{{ old('basicSalary', $employee->basicSalary) }}" required>
        </div>

        <div class="form-edit">
            <label for="designation">Designation:</label>
            <input type="text" id="designation" name="designation" value="{{ old('designation', $employee->designation) }}" required>
        </div>
        
        <div class="form-edit">
            <label for="allowance">Allowance:</label>
            <input type="text" id="allowance" name="allowance" value="{{ old('allowance', $employee->allowance) }}" required>
        </div>
        
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</main>
</body>
</html>
