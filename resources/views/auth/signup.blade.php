@extends('layout.app')

@section('content')

<div class=container1>
    <h2>Sign Up</h2>
    
    <form action="{{ url('/signup') }}" method="POST">
        @csrf

        <label for="name">Full Name</label><br>
        <input type="text" name="name" value="{{ old('name') }}" required><br><br>

        <label for="email">Email</label><br>
        <input type="email" name="email" value="{{ old('email') }}" required><br><br>

        <label for="password">Password</label><br>
        <input type="password" name="password" required><br><br>

        <input type="hidden" name="role" value="student">

        <button type="submit">Register</button>
    </form>

    <p>Already have an account? <a href="{{ url('/login') }}">Login here</a></p>
</div>
@endsection
