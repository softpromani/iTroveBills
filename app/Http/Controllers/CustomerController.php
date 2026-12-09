<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Country;
use App\Models\SellerCustomers;
use App\Models\Status;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class CustomerController extends Controller
{
    public function index()
    {
        $inv_tax_type = Status::where('for_module', 'inv_tex_type')->get();
        $countries = Country::listWithStates();
        return Inertia::render('Customers/index', compact('inv_tax_type', 'countries'));
    }

    public function search_seller_customer($data)
    {
        $searchdata = Company::where('gstin', $data)->first();
        $inv_tax_type = Status::where('for_module', 'inv_tex_type')->get();
        $countries = Country::listWithStates();
        return Inertia::render('Customers/index', compact('inv_tax_type', 'searchdata', 'countries'));
    }

    public function store_customer(Request $request)
    {
        $valid = $request->validate([
            'name' => 'required',
            'email' => 'required',
            'mobile' => 'required',
            'gst' => 'required',
            'address' => 'required',
            'pin' => 'required',
            'country_id' => 'required|exists:countries,id',
            'state_id' => ['required', Rule::exists('states', 'id')->where('country_id', $request->country_id)],
            'tax_type' => 'required',
            'opening_balance' => 'nullable|numeric',
        ]);
        if ($valid) {
            $seller_id = Auth::id();
            DB::transaction(function () use ($request, $valid, $seller_id) {
                $customer_company_id = SellerCustomers::resolveOrCreateCompany($valid)->id;

                // Find or create a SellerCustomers record based on seller_id and customer_company_id
                SellerCustomers::firstOrCreate([
                    'seller_id' => $seller_id,
                    'customer_company_id' => $customer_company_id,
                ], [
                    'seller_id' => $seller_id,
                    'customer_company_id' => $customer_company_id,
                    'customer_company_data' => json_encode($request->all()),
                    'opening_balance' => $request->opening_balance ?? 0,
                ]);
            });

            return redirect()->route('company.customer')->with('success', 'Customer Added Successfully');
        }

        return Redirect::route('company.customer')->withErrors($valid);
    }

    public function view_customer(){
        $customers = SellerCustomers::with('customerCompany')
            ->where('seller_id', Auth::id())
            ->paginate(10);

        $customers->getCollection()->each(function ($customer) {
            if (!$customer->customerCompany || $customer->customerCompany->trashed()) {
                SellerCustomers::ensureCustomerCompany($customer);
            }
        });

        return Inertia::render('Customers/view', compact('customers'));
    }

    public function edit_customer(Request $request){
        $edit_customers = SellerCustomers::with('customerCompany')->find($request->customer_id);
        $inv_tax_type = Status::where('for_module', 'inv_tex_type')->get();
        $countries = Country::listWithStates();
        return inertia('Customers/Edit',compact('edit_customers','inv_tax_type', 'countries'));
    }

    public function update_customer(Request $request,$id){
        $valid = $request->validate([
            'name' => 'required',
            'email' => 'required',
            'mobile' => 'required',
            'gst' => 'required',
            'address' => 'required',
            'pin' => 'required',
            'country_id' => 'required|exists:countries,id',
            'state_id' => ['required', Rule::exists('states', 'id')->where('country_id', $request->country_id)],
            'tax_type' => 'required',
            'opening_balance' => 'nullable|numeric',
        ]);
        if($valid){
            DB::transaction(function () use ($request, $valid, $id) {
                $sellerCustomer = SellerCustomers::findOrFail($id);
                $sellerCustomer->update([
                    'customer_company_data' => json_encode($request->all()),
                    'opening_balance' => $request->opening_balance ?? 0,
                ]);

                $companyId = SellerCustomers::ensureCustomerCompany($sellerCustomer, $valid);
                $company = Company::find($companyId);
                if ($company && $company->seller_id === null) {
                    $company->update([
                        'company_name' => $request->name,
                        'email' => $request->email,
                        'mobile' => $request->mobile,
                        'gstin' => trim((string) $request->gst),
                        'address' => $request->address,
                        'pin' => $request->pin,
                        'country_id' => $request->country_id,
                        'state_id' => $request->state_id,
                        'tax_type' => SellerCustomers::normalizeTaxType($request->tax_type),
                    ]);
                } elseif ($company) {
                    $company->update([
                        'country_id' => $company->country_id ?: $request->country_id,
                        'state_id' => $company->state_id ?: $request->state_id,
                    ]);
                }
            });
            return redirect()->route('company.customer.view')->with('success', 'Customer updated successfully');

        }
        return Redirect::route('company.customer')->withErrors($valid);
    }

    public function delete_customer($id){
        $customer = SellerCustomers::find($id);
        $customer->delete();
        return redirect()->route('company.customer.view')->with('success', 'Customer deleted successfully');
    }

}
