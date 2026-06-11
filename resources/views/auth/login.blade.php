@extends('layout.app')

@section('content')

<div class=container1>
    <h2>Login</h2>

    <form action="{{ url('/login') }}" method="POST">
        @csrf
        <label>Email</label><br>
        <input type="email" name="email" required><br><br>

        <label>Password</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit">Login</button>
    </form>

    <p>Don't have an account? <a href="{{ url('/signup') }}">Sign up</a></p>
</div>    

@endsection
