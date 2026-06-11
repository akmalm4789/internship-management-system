@extends('layout.app')

@section('content')
<div class="container">
    <h2>Complete Your Student Profile</h2>

    @if ($errors->any())
        <div style="color:red">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ url('/students') }}" method="POST">
        @csrf

        <label>Full Name</label><br>
        <input type="text" name="student_name" value="{{ old('student_name', session('user')->name) }}" required><br><br>

        <label>Email</label><br>
        <input type="email" name="student_email" value="{{ old('student_email', session('user')->email) }}" required><br><br>

        <label>Course</label><br>
        <input type="text" name="student_course" value="{{ old('student_course') }}" required><br><br>

        <label>Session</label><br>
        <input type="number" name="session" value="{{ old('session') }}" required><br><br>

        <button type="submit">Submit</button>
    </form>
</div>
@endsection
