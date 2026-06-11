@extends('layout.app')

@section('content')
<div class="container1">
    <h2>Welcome, Admin {{ session('user')->name }}</h2>

    <p>You are logged in as an <strong>Administrator</strong>.</p>

    <ul>
        <li><a href="{{ url('/students') }}">Manage Students</a></li>
        <li><a href="{{ url('/companies') }}">Manage Companies</a></li>
        <li><a href="{{ url('/internships') }}">Manage Internships</a></li>
        <li><a href="{{ route('students.searchstudents') }}">Search Students</a></li>
        <li><a href="{{ route('internships.searchinternships') }}">Search Internships</a></li>
    </ul>

    <a href="{{ url('/logout') }}">Logout</a>
</div>
@endsection
