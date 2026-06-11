@extends('layout.app')

@section('content')

<div class="container">
    <h2>Add Internship Record</h2>
            
    <form action="{{ url('/internships') }}" method="POST">
        @csrf
        <input type="hidden" name="student_id" value="{{ $student_id }}">

        <label for="company_id">Company</label><br>
        <select name="company_id" required>
            <option value="">-- Select Company --</option>
            @foreach($companies as $company)
                <option value="{{ $company->companyid }}">{{ $company->company_name }}</option>
            @endforeach
        </select><br><br>

        <label for="expected_salary">Expected Salary</label><br>
        <input type="number" name="expected_salary" required><br><br>

        <label for="start_date">Start Date</label><br>
        <input type="date" name="start_date" required><br><br>

        <label for="end_date">End Date</label><br>
        <input type="date" name="end_date" required><br><br>

        <input type="hidden" name="status_id" value="{{ $pendingStatusId }}">

        <button type="submit">Submit</button>
        <a href="{{ url('/internships') }}">Cancel</a>
    </form>
</div>
@endsection
