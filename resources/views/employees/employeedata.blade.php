@include('partials.sidebar')
@include('partials.navbar')

<link href="{{ asset('css/employeeData.css') }}" rel="stylesheet">

<main>
    <h1>Employee Data</h1>
    <br>

    <!-- Display Flash Message -->
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="button-container">
        <a href="{{ route('employee-create') }}" class="btn btn-primary">
            <i class="bx bx-video"></i> Add Employee
        </a>
    </div>
    
    <!-- Kontainer untuk tabel -->
    <div id="table-container">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Employee Id</th>
                    <th>Employee Name</th>
                    <th>Study Level</th>
                    <th>Pass Foto</th>
                    <th>Designation</th>
                    <th>Basic Salary</th>
                    <th>Allowance</th>
                    <th>Last Update</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($employees as $employee)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $employee->employee_id }}</td>
                    <td>{{ $employee->name }}</td>
                    <td>{{ $employee->studyLevel }}</td>
                    <td>
                        @if($employee->employeeImage)
                        <img src="{{ asset('storage/' . $employee->employeeImage) }}" alt="{{ $employee->name }}" width="80" height="80">
                        @else
                            No Image
                        @endif
                    </td>
                    <td>{{ $employee->designation }}</td>
                    <td>Rp {{ number_format($employee->basicSalary, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($employee->allowance, 0, ',', '.') }}</td>
                    <td>{{ $employee->updated_at }}</td>
                    <td>
                        <a href="{{ route('employee-edit', $employee->id) }}" class="btn btn-edit">Edit</a>
                        <a href="#" onclick="event.preventDefault(); if(confirm('Are you sure you want to delete this employee?')) { document.getElementById('delete-form-{{ $employee->id }}').submit(); }" class="btn btn-delete">Delete</a>
                        <form id="delete-form-{{ $employee->id }}" action="{{ route('employee-destroy', $employee->id) }}" method="POST" style="display: none;">
                            @csrf
                            @method('DELETE')
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <br>
</main>
