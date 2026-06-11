@extends('layout.app')

@section('content')
<h2>Edit My Internship</h2>

<form action="{{ url('/student/internships/' . $internship->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Company</label><br>
    <select name="company_id" required>
        @foreach($companies as $company)
            <option value="{{ $company->companyid }}" {{ $internship->company_id == $company->companyid ? 'selected' : '' }}>
                {{ $company->company_name }}
            </option>
        @endforeach
    </select><br><br>

    <label>Expected Salary</label><br>
    <input type="number" name="expected_salary" value="{{ $internship->expected_salary }}" required><br><br>

    <label>Start Date</label><br>
    <input type="date" name="start_date" value="{{ $internship->start_date }}" required><br><br>

    <label>End Date</label><br>
    <input type="date" name="end_date" value="{{ $internship->end_date }}" required><br><br>

    <button type="submit">Update Internship</button>
</form>

<a href="{{ url('/student/internships') }}">Back</a>
@endsection
