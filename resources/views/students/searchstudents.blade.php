@extends('layout.app')

@section('content')
<div class="container">
    <h2>Search Students</h2>

    <form action="{{ url('/students/searchstudents') }}" method="GET">
        <input type="text" name="search" placeholder="Search by name, email, or course"
               value="{{ request('search') }}" class="form-control" style="max-width: 400px; display:inline-block;">
        <button type="submit" class="btn btn-primary">Search</button>
    </form>

    @if(request('search') && count($students) === 0)
        <p>No students found for "{{ request('search') }}".</p>
    @endif

    @if(count($students))
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Course</th>
                <th>Session</th>
            </tr>
        </thead>
        <tbody>
            @foreach($students as $student)
            <tr>
                <td>{{ $student->student_name }}</td>
                <td>{{ $student->student_email }}</td>
                <td>{{ $student->student_course }}</td>
                <td>{{ $student->session }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>
@endsection
