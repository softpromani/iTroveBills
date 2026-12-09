<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model
{
    use HasFactory,SoftDeletes;
    protected $guarded = [];
    protected $casts = [
        'brand_banner' => 'array', // Automatically JSON decode
    ];
    public function CompanyLut(){
        return $this->hasMany(CompanyLUT::class,'company_id','id');
    }

    public function Invoices(){
        return $this->hasMany(Invoice::class,'company_id','id');
    }
    public function CompanyStatus()
    {
        return $this->belongsTo(Status::class,'status');
    }
    public function country()
    {
        return $this->belongsTo(Country::class);
    }
    public function state()
    {
        return $this->belongsTo(State::class);
    }

    public function ThisYearInvoice(){
         // Calculate the start and end dates for the fiscal year
        $startOfYear = Carbon::now()->month >= 4
        ? Carbon::now()->startOfYear()->addMonths(3) // April 1 of the current year
        : Carbon::now()->subYear()->startOfYear()->addMonths(3); // April 1 of the previous year
        $endOfYear = $startOfYear->copy()->addYear()->subDay(); // March 31 of the next year

        // // Debug: Log the calculated dates
        // \Log::info('Fiscal Year Start: ' . $startOfYear);
        // \Log::info('Fiscal Year End: ' . $endOfYear);
        return $this->Invoices()->whereBetween('invoice_date', [$startOfYear, $endOfYear]);
    }
    // performa
    public function PerformaInvoices(){
        return $this->hasMany(PerformaInvoice::class,'company_id','id');
    }

    public function ThisYearPerformaInvoice(){
        // Calculate the start and end dates for the fiscal year
       $startOfYear = Carbon::now()->month >= 4
       ? Carbon::now()->startOfYear()->addMonths(3) // April 1 of the current year
       : Carbon::now()->subYear()->startOfYear()->addMonths(3); // April 1 of the previous year
       $endOfYear = $startOfYear->copy()->addYear()->subDay(); // March 31 of the next year

       // // Debug: Log the calculated dates
       // \Log::info('Fiscal Year Start: ' . $startOfYear);
       // \Log::info('Fiscal Year End: ' . $endOfYear);
       return $this->PerformaInvoices()->whereBetween('invoice_date', [$startOfYear, $endOfYear]);
   }
    // end performa

    // GST
    public function GstInvoices(){
        return $this->hasMany(GSTInvoice::class,'company_id','id');
    }

    public function ThisYearGstInvoice(){
        // Calculate the start and end dates for the fiscal year
       $startOfYear = Carbon::now()->month >= 4
       ? Carbon::now()->startOfYear()->addMonths(3) // April 1 of the current year
       : Carbon::now()->subYear()->startOfYear()->addMonths(3); // April 1 of the previous year
       $endOfYear = $startOfYear->copy()->addYear()->subDay(); // March 31 of the next year

       // // Debug: Log the calculated dates
       // \Log::info('Fiscal Year Start: ' . $startOfYear);
       // \Log::info('Fiscal Year End: ' . $endOfYear);
       return $this->GstInvoices()->whereBetween('invoice_date', [$startOfYear, $endOfYear]);
    }

    // Quotations
    public function Quotations(){
        return $this->hasMany(Quotation::class, 'company_id', 'id');
    }

    public function ThisYearQuotation(){
        $startOfYear = Carbon::now()->month >= 4
            ? Carbon::now()->startOfYear()->addMonths(3)
            : Carbon::now()->subYear()->startOfYear()->addMonths(3);
        $endOfYear = $startOfYear->copy()->addYear()->subDay();

        return $this->Quotations()->whereBetween('quotation_date', [$startOfYear, $endOfYear]);
    }
}
