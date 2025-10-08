@extends('layouts.app')

@section('content')
@include('partials.sidebar')
@include('partials.navbar')

<link href="{{ asset('css/sidebar.css') }}" rel="stylesheet">
<link href="{{ asset('css/navbar.css') }}" rel="stylesheet">
<link href="{{ asset('css/Overtime.css') }}" rel="stylesheet">

<main class="overtime-main">
    <div class="header">
        <h2>Overtime</h2>
        <a href="{{ route('overtime.create') }}" class="btn btn-success">Add Overtime</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Employee ID</th>
                    <th>Employee Name</th>
                    <th>Project Description</th>
                    <th>Overtime Hours</th>
                    <th>Overtime Cost</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @if($overtimes->count())
                    @foreach($overtimes as $overtime)
                        <tr>
                            <td>{{ $overtime->employee->employee_id ?? 'N/A' }}</td> <!-- Tampilkan NIP dari Employee -->
                            <td>{{ $overtime->employee->name ?? 'N/A' }}</td>
                            <td>{{ $overtime->project_description }}</td>
                            <td>{{ $overtime->overtime_hours }}</td>
                            <td>Rp {{ number_format($overtime->overtime_cost, 2, ',', '.') }}</td>
                            <td>{{ $overtime->dated }}</td>
                            <td>
                                <a href="{{ route('overtime.edit', $overtime->id) }}" class="btn btn-warning">Edit</a>
                                <form action="{{ route('overtime.destroy', $overtime->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this overtime?');">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach        
                @else
                    <tr>
                        <td colspan="7">No overtime records found.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</main>
@endsection
