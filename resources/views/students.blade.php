@extends('layout.app')

@section('content')
<div class="container">
    <h2>Student List</h2>

    @php
    $user = session('user');
    @endphp

    @if ($user && $user->role === 'student')
        <a href="{{ url('/students/addnewstudents') }}">+ Complete Your Profile</a>
    @endif


    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Course</th>
                <th>Session</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($students as $student)
            <tr>
                <td>{{ $student->studentid }}</td>
                <td>{{ $student->student_name }}</td>
                <td>{{ $student->student_email }}</td>
                <td>{{ $student->student_course }}</td>
                <td>{{ $student->session }}</td>
                <td>
                    <a href="{{ url('/students/' . $student->studentid . '/editstudents') }}">Edit</a>

                    <form action="{{ url('/students/' . $student->studentid) }}" method="POST" style="display:inline-block;"
                        onsubmit="return confirm('Are you sure you want to delete this student?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
