<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\CompanyLUT;
use App\Models\Country;
use App\Models\Status;
use App\Rules\SecureFileUpload;
use App\Services\FileSecurityService;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class CompanyController extends Controller
{
    public function index()
    {
        $countries = Country::listWithStates();
        return Inertia::render('company/index', compact('countries'));
    }
    public function view_company()
    {
        $company_details = Company::where('seller_id',Auth::id())->paginate(10);
        $company_details->load('CompanyStatus', 'country', 'state');
        return Inertia::render('company/view', compact('company_details'));
    }
    public function store_company(Request $request)
    {
        $valid = $request->validate([
            'company_name'      => 'required|string|max:255',
            'email'             => 'required|email|unique:companies,email',
            'mobile'            => 'required',
            'address'           => 'required|string',
            'city'              => 'required|string',
            'pin'               => 'required',
            'country_id'        => 'required|exists:countries,id',
            'state_id'          => ['required', Rule::exists('states', 'id')->where('country_id', $request->country_id)],
            'gstin'             => 'required|unique:companies,gstin',
            'iec'               => 'required',
            'firm_type'         => 'required|string',
            'invoice_series'    => 'required',
            'gst_invoice_series' => 'required',
            'proforma_invoice_series' => 'required',
            'bank_name'         => 'required',
            'bank_branch'       => 'required',
            'bank_ifsc'         => 'required',
            'bank_account_no'   => 'required',
            'adcode'            => 'required',
            'logo'              => ['required', new SecureFileUpload(isImageOnly: true)],
            'sign'              => ['required', new SecureFileUpload(isImageOnly: true)],
            'bank_qr'           => ['nullable', new SecureFileUpload(allowPdf: true)],
            'brand_banner'      => ['nullable', 'array'],
            'brand_banner.*'    => ['nullable', new SecureFileUpload(isImageOnly: true)],
        ]);

        // Logo upload
        $upload_logo = null;
        if ($request->hasFile('logo')) {
            $logo = $request->file('logo');
            [$isValid, $error, $safeExt] = FileSecurityService::validate($logo, allowImages: true, allowPdf: false);
            if (!$isValid) {
                return redirect()->back()->withErrors(['logo' => $error])->withInput();
            }
            $logoName = FileSecurityService::generateSafeFilename($safeExt, 'logo');
            $path = $logo->storeAs('company_file/logo', $logoName, 'public');
            $upload_logo = 'storage/' . $path;
        }

        // Sign upload
        $upload_sign = null;
        if ($request->hasFile('sign')) {
            $sign = $request->file('sign');
            [$isValid, $error, $safeExt] = FileSecurityService::validate($sign, allowImages: true, allowPdf: false);
            if (!$isValid) {
                return redirect()->back()->withErrors(['sign' => $error])->withInput();
            }
            $signName = FileSecurityService::generateSafeFilename($safeExt, 'sign');
            $path = $sign->storeAs('company_file/sign', $signName, 'public');
            $upload_sign = 'storage/' . $path;
        }

        // Bank QR upload
        $upload_bank_qr = null;
        if ($request->hasFile('bank_qr')) {
            $bank_qr = $request->file('bank_qr');
            [$isValid, $error, $safeExt] = FileSecurityService::validate($bank_qr, allowImages: true, allowPdf: true);
            if (!$isValid) {
                return redirect()->back()->withErrors(['bank_qr' => $error])->withInput();
            }
            $bankQRName = FileSecurityService::generateSafeFilename($safeExt, 'bank_qr');
            // Save to storage/app/public/company_file/bank_qr/
            $path = $bank_qr->storeAs('company_file/bank_qr', $bankQRName, 'public');
            // Store web-accessible path (after running php artisan storage:link)
            $upload_bank_qr = 'storage/' . $path;
        }

        // New banners array
        $newBanners = [];
        // Handle Brand Banners
        if ($request->hasFile('brand_banner')) {
            // Upload new banners
            foreach ($request->brand_banner as $bannerFile) {
                if ($bannerFile instanceof \Illuminate\Http\UploadedFile) {
                    [$isValid, $error, $safeExt] = FileSecurityService::validate($bannerFile, allowImages: true, allowPdf: false);
                    if (!$isValid) {
                        return redirect()->back()->withErrors(['brand_banner' => $error])->withInput();
                    }
                    $bannerName = FileSecurityService::generateSafeFilename($safeExt, 'banner');
                    $path = $bannerFile->storeAs('company_file/inv_banner', $bannerName, 'public');
                    $newBanners[] = 'storage/' . $path;
                }
            }
        }

        $company = Company::create([
            'company_name'    => $request->company_name,
            'email'           => $request->email,
            'mobile'          => $request->mobile,
            'address'         => $request->address,
            'city'            => $request->city,
            'pin'             => $request->pin,
            'country_id'      => $request->country_id,
            'state_id'        => $request->state_id,
            'gstin'           => $request->gstin,
            'iec'             => $request->iec,
            'firm_type'       => $request->firm_type,
            'invoice_series'  => $request->invoice_series,
            'gst_invoice_series' => $request->gst_invoice_series,
            'proforma_invoice_series' => $request->proforma_invoice_series,
            'bank_name'       => $request->bank_name,
            'bank_branch'     => $request->bank_branch,
            'bank_ifsc'       => $request->bank_ifsc,
            'bank_account_no' => $request->bank_account_no,
            'ad_code'         => $request->adcode,
            'seller_id'       => Auth::id(),
            'status'          => Status::moduleStatusId('Company', 'active'),
            'logo'            => $upload_logo,
            'sign'            => $upload_sign,
            'bank_qr'         => $upload_bank_qr,
            'brand_banner'    => $newBanners,
        ]);

        if ($company) {
            return redirect()->route('company.index')->with('success', 'Company created successfully!');
        }

        return redirect()->route('company.index')->withErrors($valid);
    }

    public function delete_company($id){
        $company = Company::find($id);
        $company->delete();
        return redirect()->route('company.view')->with('success', 'Company deleted successfully!');
    }

    public function lut_commpany(Request $request,$id){
        $valid = $request->validate([
            'lut_no' => 'required',
            'starting_bill_no' => 'nullable',
            'expiry_date' => 'required',
        ]);
        if ($valid) {
          $lut = CompanyLUT::create([
                'company_id'=>$id,
                'status'=>Status::moduleStatusId('Company','active'),
                'expiry_date'=>$request->expiry_date,
                'lut_no'=>$request->lut_no,
                'starting_bill_count'=>$request->starting_bill_no,
            ]);

            if($lut){
                return redirect()->route('company.view')->with('success', 'Company LUT created successfully!');
            }
            return Redirect::route('company.view')->withErrors($valid);
        }
    }

    public function edit_company(Request $request){
        $edata = Company::find($request->id);
        $countries = Country::listWithStates();
        return Inertia::render('company/index', compact('edata', 'countries'));
    }


    public function update_company(Request $request, $id)
    {
        $valid = $request->validate([
            'company_name'      => 'required|string|max:255',
            'email'             => 'nullable|email',
            'mobile'            => 'required',
            'address'           => 'required|string',
            'city'              => 'required|string',
            'pin'               => 'required',
            'country_id'        => 'required|exists:countries,id',
            'state_id'          => ['required', Rule::exists('states', 'id')->where('country_id', $request->country_id)],
            'gstin'             => 'required',
            'iec'               => 'required',
            'firm_type'         => 'required|string',
            'invoice_series'    => 'required',
            'gst_invoice_series' => 'required',
            'proforma_invoice_series' => 'required',
            'bank_name'         => 'required',
            'bank_branch'       => 'required',
            'bank_ifsc'         => 'required',
            'bank_account_no'   => 'required',
            'adcode'            => 'required',
            'logo'              => $request->hasFile('logo') ? ['required', new SecureFileUpload(isImageOnly: true)] : ['nullable'],
            'sign'              => $request->hasFile('sign') ? ['required', new SecureFileUpload(isImageOnly: true)] : ['nullable'],
            'bank_qr'           => $request->hasFile('bank_qr') ? ['required', new SecureFileUpload(allowPdf: true)] : ['nullable'],
            'brand_banner'      => ['nullable', 'array'],
            'brand_banner.*'    => ['nullable', new SecureFileUpload(isImageOnly: true)],
        ]);

        $company = Company::findOrFail($id);

        // Existing banners are automatically cast to array by the model
        $existingBanners = $company->brand_banner ?? [];

        // New banners array
        $newBanners = [];

        // Handle Brand Banners
        if ($request->hasFile('brand_banner')) {
            // Delete old banners if any
            if (!empty($existingBanners)) {
                foreach ($existingBanners as $oldBanner) {
                    if (strpos($oldBanner, 'storage/') === 0) {
                        $relativePath = str_replace('storage/', '', $oldBanner);
                        if (Storage::disk('public')->exists($relativePath)) {
                            Storage::disk('public')->delete($relativePath);
                        }
                    } elseif (File::exists(public_path($oldBanner)) && !is_dir(public_path($oldBanner))) {
                         File::delete(public_path($oldBanner));
                    }
                }
            }

            // Upload new banners
            foreach ($request->brand_banner as $bannerFile) {
                if ($bannerFile instanceof \Illuminate\Http\UploadedFile) {
                    [$isValid, $error, $safeExt] = FileSecurityService::validate($bannerFile, allowImages: true, allowPdf: false);
                    if (!$isValid) {
                        return redirect()->back()->withErrors(['brand_banner' => $error])->withInput();
                    }
                    $bannerName = FileSecurityService::generateSafeFilename($safeExt, 'banner');
                    $path = $bannerFile->storeAs('company_file/inv_banner', $bannerName, 'public');
                    $newBanners[] = 'storage/' . $path;
                }
            }
        } else {
            // Keep existing banners if no new files uploaded
            $newBanners = $existingBanners;
        }

        // Handle Logo
        if ($request->hasFile('logo')) {
            if ($company->logo) {
                if (strpos($company->logo, 'storage/') === 0) {
                    if(Storage::disk('public')->exists(str_replace('storage/', '', $company->logo))) {
                        Storage::disk('public')->delete(str_replace('storage/', '', $company->logo));
                    }
                } elseif (File::exists(public_path($company->logo)) && !is_dir(public_path($company->logo))) {
                    File::delete(public_path($company->logo));
                }
            }
            $logo = $request->file('logo');
            [$isValid, $error, $safeExt] = FileSecurityService::validate($logo, allowImages: true, allowPdf: false);
            if (!$isValid) {
                return redirect()->back()->withErrors(['logo' => $error])->withInput();
            }
            $logoName = FileSecurityService::generateSafeFilename($safeExt, 'logo');
            $path = $logo->storeAs('company_file/logo', $logoName, 'public');
            $company->logo = 'storage/' . $path;
        }

        // Handle Sign
        if ($request->hasFile('sign')) {
            if ($company->sign) {
                if (strpos($company->sign, 'storage/') === 0) {
                     if (Storage::disk('public')->exists(str_replace('storage/', '', $company->sign))) {
                        Storage::disk('public')->delete(str_replace('storage/', '', $company->sign));
                     }
                } elseif (File::exists(public_path($company->sign)) && !is_dir(public_path($company->sign))) {
                    File::delete(public_path($company->sign));
                }
            }
            $sign = $request->file('sign');
            [$isValid, $error, $safeExt] = FileSecurityService::validate($sign, allowImages: true, allowPdf: false);
            if (!$isValid) {
                return redirect()->back()->withErrors(['sign' => $error])->withInput();
            }
            $signName = FileSecurityService::generateSafeFilename($safeExt, 'sign');
            $path = $sign->storeAs('company_file/sign', $signName, 'public');
            $company->sign = 'storage/' . $path;
        }

        // Handle Bank QR
        if ($request->hasFile('bank_qr')) {
            // Delete old file if exists
            if ($company->bank_qr && Storage::disk('public')->exists(str_replace('storage/', '', $company->bank_qr))) {
                Storage::disk('public')->delete(str_replace('storage/', '', $company->bank_qr));
            } elseif ($company->bank_qr && File::exists(public_path($company->bank_qr)) && !is_dir(public_path($company->bank_qr))) {
                File::delete(public_path($company->bank_qr));
            }

            $bank_qr = $request->file('bank_qr');
            [$isValid, $error, $safeExt] = FileSecurityService::validate($bank_qr, allowImages: true, allowPdf: true);
            if (!$isValid) {
                return redirect()->back()->withErrors(['bank_qr' => $error])->withInput();
            }
            $bankQRName = FileSecurityService::generateSafeFilename($safeExt, 'bank_qr');

            // Save in storage/app/public/company_file/bank_qr/
            $path = $bank_qr->storeAs('company_file/bank_qr', $bankQRName, 'public');

            // Save web-accessible path in DB
            $company->bank_qr = 'storage/' . $path;
        }

        // Update all fields
        $company->update([
            'company_name'      => $request->company_name,
            'email'             => $request->email,
            'mobile'            => $request->mobile,
            'address'           => $request->address,
            'city'              => $request->city,
            'pin'               => $request->pin,
            'country_id'        => $request->country_id,
            'state_id'          => $request->state_id,
            'gstin'             => $request->gstin,
            'iec'               => $request->iec,
            'firm_type'         => $request->firm_type,
            'invoice_series'    => $request->invoice_series,
            'gst_invoice_series' => $request->gst_invoice_series,
            'proforma_invoice_series' => $request->proforma_invoice_series,
            'bank_name'         => $request->bank_name,
            'bank_branch'       => $request->bank_branch,
            'bank_ifsc'         => $request->bank_ifsc,
            'bank_account_no'   => $request->bank_account_no,
            'ad_code'           => $request->adcode,
            'seller_id'         => Auth::id(),
            'logo'              => $company->logo,
            'sign'              => $company->sign,
            'bank_qr'           => $company->bank_qr,
            'brand_banner'      => $newBanners, // encode array to JSON
        ]);

        return redirect()->route('company.view')->with('success', 'Company updated successfully!');
    }

}
