@extends('layout.app')

@section('content')
<div class="container">
    <h2>Internship Records</h2>
    
    @php
    $user = session('user');
    @endphp

    @if ($user && $user->role === 'student')
        <a href="{{ url('/internships/addnewinternships') }}">Add Internship</a>
    @endif
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Student</th>
                <th>Company</th>
                <th>Status</th>
                <th>Salary</th>
                <th>Start</th>
                <th>End</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($internships as $intern)
            <tr>
                <td>{{ $intern->id }}</td>
                <td>{{ $intern->student->student_name ?? 'N/A' }}</td>
                <td>{{ $intern->company->company_name ?? 'N/A' }}</td>
                <td>{{ $intern->status->status_name ?? 'Pending' }}</td>
                <td>RM {{ number_format($intern->expected_salary, 2) }}</td>
                <td>{{ $intern->start_date }}</td>
                <td>{{ $intern->end_date }}</td>
                <td>
                    <a href="{{ url('/internships/' . $intern->id . '/editinternships') }}">Edit</a>

                    @if (session('user') && session('user')->role === 'admin')
                        <form action="{{ url('/internships/' . $intern->id) }}" method="POST" style="display:inline-block;"
                            onsubmit="return confirm('Are you sure you want to delete this internship?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
