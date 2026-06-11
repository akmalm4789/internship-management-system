@extends('layout.app')

@section('content')
<div class="container">
    <h2>Edit Company</h2>

    <form action="{{ url('/companies/' . $company->companyid) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Company Name:</label>
        <input type="text" name="company_name" value="{{ $company->company_name }}" required><br><br>

        <label>Email:</label>
        <input type="email" name="company_email" value="{{ $company->company_email }}" required><br><br>

        <label>Address:</label>
        <textarea name="company_address" required>{{ $company->company_address }}</textarea><br><br>

        <label>Industry:</label>
        <input type="text" name="industry" value="{{ $company->industry }}" required><br><br>

        <button type="submit">Update</button>
    </form>
</div>
@endsection
