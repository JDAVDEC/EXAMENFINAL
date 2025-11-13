<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function index()
    {
        $companies = Company::included()->filter()->sort()->getOrPaginate();
        return response()->json($companies);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'address'      => 'required|string|max:255',
            'phone'        => 'nullable|string',
            'users_iduser' => 'required|integer'
        ]);

        $company = Company::create($request->all());
        return response()->json($company);
    }

    public function show($id)
    {
        $company = Company::included()->findOrFail($id);
        return response()->json($company);
    }

    public function update(Request $request, Company $company)
    {
        $company->update($request->all());
        return response()->json($company);
    }

    public function destroy(Company $company)
    {
        $company->delete();
        return response()->json($company);
    }
}
