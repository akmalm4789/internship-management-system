<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;

class CompanyController extends Controller
{
    public function index() //View
    {
        $companies = Company::all();
        return view('companies', [
            'companies' => $companies
        ]);
    }

    //View add form
    public function create()
    {
        return view('companies.addnewcompanies');
    }

    //Insert data from form 
    public function store(Request $request) 
    {
        $validated = $request->validate([
            'company_name' => 'required',
            'company_email' => 'required|email|unique:companies,company_email',
            'company_address' => 'required',
            'industry' => 'required',
        ]);

        Company::create($validated);
        return redirect('/companies')->with('success', 'Company added successfully!');
    }

    //View edit form
    public function edit($id) 
    {
        $company = Company::find($id);

        if (!$company) {
            return redirect('/companies')->with('error', 'Company not found.');
        }

        return view('companies.editcompanies', ['company' => $company]);
    }

    //Insert new update data from edit form
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'company_name' => 'required',
            'company_email' => 'required|email|unique:companies,company_email,' . $id . ',companyid',
            'company_address' => 'required',
            'industry' => 'required',
        ]);

        $company = Company::find($id);

        if (!$company) {
            return redirect('/companies')->with('error', 'Company not found.');
        }

        $company->update($validated);

        return redirect('/companies')->with('success', 'Company updated successfully!');
    }

    //Delete data
    public function destroy($id)
    {
        $company = Company::find($id);

        if (!$company) {
            return redirect('/companies')->with('error', 'Company not found.');
        }

        $company->delete();

        return redirect('/companies')->with('success', 'Company deleted successfully!');
    }

    //Search data
    public function search(Request $request)
    {
        $companies = [];

        if ($request->has('search') && $request->search !== '') {
            $search = $request->search;

            $companies = Company::where('company_name', 'like', "%{$search}%")
                ->orWhere('company_email', 'like', "%{$search}%")
                ->orWhere('industry', 'like', "%{$search}%")
                ->get();
        }

        return view('companies.searchcompanies', [
            'companies' => $companies,
            'search' => $request->search
        ]);
    }
}
