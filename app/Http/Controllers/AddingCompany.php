<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CompanyModel;
use Faker\Provider\ar_EG\Company;
use Illuminate\Support\Facades\Validator;

class AddingCompany extends Controller
{
    public function view()
    {
        $companies = CompanyModel::select('company')->distinct()->get();
        return view('components.pages.page-company', [
            'companies' => $companies,
        ]);
    }
    public function CreateCompany(Request $request)
    {
        $rules = [
            'data' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(['status' => 'failed']);
        }
        if ($request->data === null) {
            return response()->json([
                'status' => 'failed'
            ]);
        }
        foreach ($request->data as $item) {
            CompanyModel::create(['company' => $item['value']]);
        }
        return response()->json([
            'status' => 'success'
        ]);
    }
    public function getCompany()
    {
        return response()->json([
            'company' => CompanyModel::orderBy('id', 'DESC')->distinct()->get()
        ]);
    }
}
