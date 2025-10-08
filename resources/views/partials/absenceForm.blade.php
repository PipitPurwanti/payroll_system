<!-- resources/views/absenceForm.blade.php -->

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

<link href="{{ asset('css/absenceForm.css') }}" rel="stylesheet">