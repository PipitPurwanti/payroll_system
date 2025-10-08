@extends('layouts.app')

@section('content')
@include('partials.sidebar')
@include('partials.navbar')

<link href="{{ asset('css/sidebar.css') }}" rel="stylesheet">
<link href="{{ asset('css/navbar.css') }}" rel="stylesheet">
<link href="{{ asset('css/absence.css') }}" rel="stylesheet">

<div class="container">
    <h1>Absences</h1>
    
    <!-- Absence List -->
    <div id="absence-list">
        <div class="d-flex justify-content-end mb-3">
            <a href="#" class="btn btn-primary" onclick="showForm('create')">Add Absence</a>
        </div>
        <table class="table mt-3">
            <thead>
                <tr>
                    <th>Employee ID</th>
                    <th>Employee Name</th>
                    <th>Reason for Absence</th>
                    <th>Absence Days</th>
                    <th>Absence Cost</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($absences as $absence)
                <tr>
                    <td>{{ $absence->employee->employee_id }}</td>
                    <td>{{ $absence->employee->name }}</td>
                    <td>{{ $absence->reason_for_absence }}</td>
                    <td>{{ $absence->absence_days }}</td>
                    <td>{{ $absence->absence_cost }}</td>
                    <td>{{ $absence->dated }}</td>
                    <td>
                        <a href="#" class="btn btn-edit btn-sm" onclick="showForm('edit', {{ $absence->id }})">Edit</a>
                        <form action="{{ route('absences.destroy', $absence->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-delete btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Absence Form -->
    <div id="absence-form" style="display:none;">
        <h2 id="form-title">Add Absence</h2>
        <form id="absenceForm" action="{{ route('absences.store') }}" method="POST">
            @csrf
            <input type="hidden" id="form-method" name="_method" value="POST">
            <div class="form-group">
                <label for="employee_id">Employee Name</label>
                <select name="employee_id" id="employee_id" class="form-control" required>
                    <option value="">Select Employee</option>
                    @foreach($employees as $employee)
                        <option value="{{ $employee->id }}">{{ $employee->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="reason_for_absence">Reason for Absence</label>
                <input type="text" name="reason_for_absence" id="reason_for_absence" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="absence_days">Absence Days</label>
                <input type="number" name="absence_days" id="absence_days" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="dated">Date</label>
                <input type="date" name="dated" id="dated" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-success">Save</button>
            <a href="#" class="btn btn-secondary" onclick="hideForm()">Cancel</a>
        </form>
    </div>
</div>

<script>
    function showForm(action, id = null) {
        document.getElementById('absence-list').style.display = 'none';
        document.getElementById('absence-form').style.display = 'block';

        if (action === 'edit') {
            document.getElementById('form-title').innerText = 'Edit Absence';
            document.getElementById('absenceForm').action = `/absences/${id}`;
            document.getElementById('form-method').value = 'PUT';

            fetch(`/absences/${id}/edit`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('employee_id').value = data.employee_id;
                    document.getElementById('reason_for_absence').value = data.reason_for_absence;
                    document.getElementById('absence_days').value = data.absence_days;
                    document.getElementById('dated').value = data.dated;
                });
        } else {
            document.getElementById('form-title').innerText = 'Add Absence';
            document.getElementById('absenceForm').action = "{{ route('absences.store') }}";
            document.getElementById('form-method').value = 'POST';
            document.getElementById('absenceForm').reset();
        }
    }

    function hideForm() {
        document.getElementById('absence-form').style.display = 'none';
        document.getElementById('absence-list').style.display = 'block';
    }
</script>
@endsection
