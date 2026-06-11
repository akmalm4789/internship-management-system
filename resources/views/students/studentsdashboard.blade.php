@extends('layout.app')

@section('content')
<div class="container1">
    <h2>Welcome, {{ session('user')->name }}</h2>

    <p>You are logged in as a <strong>Student</strong>.</p>

    <ul>
        <li><a href="{{ url('/internships/addnewinternships') }}">Submit Internship Details</a></li>
        <li><a href="{{ url('/home') }}">Go to Home</a></li>
    </ul>

    <a href="{{ url('/logout') }}">Logout</a>
</div>
@endsection
