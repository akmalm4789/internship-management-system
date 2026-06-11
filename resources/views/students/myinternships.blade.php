@extends('layout.app')

@section('content')
<h2>My Internship Submissions</h2>

@if ($internships->isEmpty())
    <p>You have not submitted any internships yet.</p>
@else
    <table class=container1>
        
        <tr>
            <th>Company</th>
            <th>Start Date</th>
            <th>End Date</th>
            <th>Expected Salary</th>
            <th>Status</th>
        </tr>
        @foreach ($internships as $intern)
            <tr>
                <td>{{ $intern->company->company_name }}</td>
                <td>{{ $intern->start_date }}</td>
                <td>{{ $intern->end_date }}</td>
                <td>RM {{ $intern->expected_salary }}</td>
                <td>{{ $intern->status->status_name }}</td>
                <td>
                    <a href="{{ url('/student/internships/' . $intern->id . '/edit') }}">Edit</a>
                </td>

            </tr>
        @endforeach
    </table>
@endif
@endsection
