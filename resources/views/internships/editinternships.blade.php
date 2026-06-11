@extends('layout.app')

@section('content')
<div class="container">
    <h2>Edit Internship</h2>

    <form action="{{ url('/internships/' . $internship->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Student:</label>
        <select name="student_id" required>
            @foreach($students as $student)
                <option value="{{ $student->studentid }}" 
                    {{ $internship->student_id == $student->studentid ? 'selected' : '' }}>
                    {{ $student->student_name }}
                </option>
            @endforeach
        </select><br><br>

        <label>Company:</label>
        <select name="company_id" required>
            @foreach($companies as $company)
                <option value="{{ $company->companyid }}" 
                    {{ $internship->company_id == $company->companyid ? 'selected' : '' }}>
                    {{ $company->company_name }}
                </option>
            @endforeach
        </select><br><br>

        <label>Status:</label>
        <select name="status_id" required>
            @foreach($statuses as $status)
                <option value="{{ $status->statusid }}" 
                    {{ $internship->status_id == $status->statusid ? 'selected' : '' }}>
                    {{ $status->status_name }}
                </option>
            @endforeach
        </select><br><br>

        <label>Expected Salary:</label>
        <input type="number" name="expected_salary" value="{{ $internship->expected_salary }}" required><br><br>

        <label>Start Date:</label>
        <input type="date" name="start_date" value="{{ $internship->start_date }}" required><br><br>

        <label>End Date:</label>
        <input type="date" name="end_date" value="{{ $internship->end_date }}" required><br><br>

        <button type="submit">Update</button>
    </form>
</div>
@endsection
