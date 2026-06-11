@extends('layout.app')

@section('content')
<div class="container">
    <h2>Search Companies</h2>

    <form action="{{ url('/companies/searchcompanies') }}" method="GET">
        <input type="text" name="search" placeholder="Search by company name, email, or industry"
               value="{{ request('search') }}" class="form-control" style="max-width: 400px; display:inline-block;">
        <button type="submit" class="btn btn-primary">Search</button>
    </form>

    @if(request('search') && count($companies) === 0)
        <p>No results found for "{{ request('search') }}".</p>
    @endif

    @if(count($companies))
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Industry</th>
                <th>Address</th>
            </tr>
        </thead>
        <tbody>
            @foreach($companies as $company)
            <tr>
                <td>{{ $company->company_name }}</td>
                <td>{{ $company->company_email }}</td>
                <td>{{ $company->industry }}</td>
                <td>{{ $company->company_address }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>
@endsection
