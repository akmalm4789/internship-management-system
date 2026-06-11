@extends('layout.app')

@section('content')
<div class="container">
    <h2>Edit Student</h2>

    <form action="{{ url('/students/' . $student->studentid) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Student Name:</label>
        <input type="text" name="student_name" value="{{ $student->student_name }}" required><br><br>

        <label>Student Email:</label>
        <input type="email" name="student_email" value="{{ $student->student_email }}" required><br><br>

        <label>Student Course:</label>
        <input type="text" name="student_course" value="{{ $student->student_course }}" required><br><br>

        <label>Session:</label>
        <input type="text" name="session" value="{{ $student->session }}" required><br><br>

        <button type="submit">Update</button>
    </form>
</div>
@endsection
