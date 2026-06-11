@extends('layout.app')

@section('content')
<div class="container">
    <h2>Company List</h2>

    <a href="{{ url('/companies/addnewcompanies') }}">Add Company</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Address</th>
                <th>Industry</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($companies as $company)
            <tr>
                <td>{{ $company->companyid }}</td>
                <td>{{ $company->company_name }}</td>
                <td>{{ $company->company_email }}</td>
                <td>{{ $company->company_address }}</td>
                <td>{{ $company->industry }}</td>
                
                <td> 
                    <a href="{{ url('/companies/' . $company->companyid . '/editcompanies') }}" >Edit</a>

                    <form action="{{ url('/companies/' . $company->companyid) }}" method="POST" style="display:inline-block;"
                        onsubmit="return confirm('Are you sure you want to delete this company?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>

            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
