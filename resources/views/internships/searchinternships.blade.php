@extends('layout.app')

@section('content')
<div class="container">
    <h2>Search Internships</h2>

    <form action="{{ url('/internships/searchinternships') }}" method="GET" class="mb-3">
        <input type="text" name="search" placeholder="Search by student, company, or salary"
               value="{{ request('search') }}" class="form-control" style="max-width: 400px; display:inline-block;">
        <button type="submit" class="btn btn-primary">Search</button>
    </form>

    @if(request('search') && count($internships) === 0)
        <p>No internships found for "{{ request('search') }}".</p>
    @endif

    @if(count($internships))
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Student</th>
                <th>Company</th>
                <th>Status</th>
                <th>Salary</th>
                <th>Start</th>
                <th>End</th>
            </tr>
        </thead>
        <tbody>
            @foreach($internships as $intern)
            <tr>
                <td>{{ $intern->student->student_name ?? '-' }}</td>
                <td>{{ $intern->company->company_name ?? '-' }}</td>
                <td>{{ $intern->status->status_name ?? 'Pending' }}</td>
                <td>RM {{ number_format($intern->expected_salary, 2) }}</td>
                <td>{{ $intern->start_date }}</td>
                <td>{{ $intern->end_date }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>
@endsection
