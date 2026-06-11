@extends('layout.app')

@section('content')
<div class="container">
    <h2>Add New Company</h2>

    <form action="{{ url('/companies') }}" method="POST">
        @csrf
        <label>Company Name:</label><br>
        <input type="text" name="company_name" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="company_email" required><br><br>

        <label>Address:</label><br>
        <input type="text" name="company_address" required><br><br>

        <label>Industry:</label><br>
        <input type="text" name="industry" required><br><br>

        <button type="submit">Add Company</button>
        <a href="{{ url('/companies') }}">Cancel</a>
    </form>
</div>

@endsection
