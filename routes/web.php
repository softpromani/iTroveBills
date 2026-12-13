<?php

use App\Http\Controllers\CompanyController;
use App\Http\Controllers\CustomerBillController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\GSTInvoiceController;
use App\Http\Controllers\LedgerController;
use App\Http\Controllers\LedgerReportController;
use App\Http\Controllers\PartyController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\HsnSacMasterController;
use App\Http\Controllers\MailController;
use App\Http\Controllers\MastergstController;
use App\Http\Controllers\MasterGstConfigController;
use App\Http\Controllers\PaymentRequestController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubscriptionPackController;
use App\Http\Controllers\PlainBillController;
use App\Http\Controllers\PlainLedgerController;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\SellerCustomers;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
})->name('home');

Route::get('/privacy-policy', function () {
    return Inertia::render('PrivacyPolicy');
})->name('privacy.policy');

Route::get('/terms-of-service', function () {
    return Inertia::render('TermsOfService');
})->name('terms.service');

Route::get('/cookie-policy', function () {
    return Inertia::render('CookiePolicy');
})->name('cookie.policy');

Route::get('/dashboard', function (Illuminate\Http\Request $request) {
    $user = Auth::user();

    // 1. Get available firms (companies)
    $companies = $user->companies()->get();
    $selectedFirm = $request->query('firm_id');
    
    if ($selectedFirm) {
        $companyIds = [$selectedFirm];
    } else {
        $companyIds = $companies->pluck('id');
    }

    // 2. Financial Year (Session) Logic
    $currentMonth = now()->month;
    $currentYear  = now()->year;
    $defaultFinancialYear = $currentMonth < 4 ? $currentYear - 1 : $currentYear;
    
    $selectedSession = $request->query('session');
    if ($selectedSession && preg_match('/^(\d{4})-\d{2}$/', $selectedSession, $matches)) {
        $financialYear = (int)$matches[1];
    } else {
        $financialYear = $defaultFinancialYear;
    }

    $startDate = \Carbon\Carbon::createFromDate($financialYear, 4, 1)->startOfDay();
    $endDate   = \Carbon\Carbon::createFromDate($financialYear + 1, 3, 31)->endOfDay();

    // 3. Generate Sessions List (last 5 years)
    $sessions = [];
    for ($i = 0; $i < 5; $i++) {
        $yr = $defaultFinancialYear - $i;
        $sessions[] = $yr . '-' . substr($yr + 1, -2);
    }
    // Also include selected session if not in list
    $currentSessionLabel = $financialYear . '-' . substr($financialYear + 1, -2);
    if (!in_array($currentSessionLabel, $sessions)) {
        array_unshift($sessions, $currentSessionLabel);
    }

    // 4. Calculate Stats
    // Export Invoices
    $exportRevenue = \App\Models\Invoice::whereIn('company_id', $companyIds)
        ->whereBetween('invoice_date', [$startDate, $endDate])
        ->sum('total_ammount');

    $exportPaid = Payment::where('paymentable_type', \App\Models\Invoice::class)
        ->whereIn('paymentable_id', function($q) use ($companyIds, $startDate, $endDate) {
            $q->select('id')->from('invoices')
              ->whereIn('company_id', $companyIds)
              ->whereBetween('invoice_date', [$startDate, $endDate]);
        })
        ->selectRaw('SUM(CASE WHEN paid_amount > total_amount THEN total_amount ELSE paid_amount END) as paid')
        ->value('paid') ?? 0;

    $exportDue = max(0, $exportRevenue - $exportPaid);

    $exportCustomers = \App\Models\Invoice::whereIn('company_id', $companyIds)
        ->whereBetween('invoice_date', [$startDate, $endDate])
        ->distinct('customer_company_id')
        ->count('customer_company_id');

    // GST Invoices
    $gstInvoicesList = \App\Models\GSTInvoice::whereIn('company_id', $companyIds)
        ->whereBetween('invoice_date', [$startDate, $endDate])
        ->get();

    $gstRevenue = $gstInvoicesList->sum(function($inv) {
        return \App\Models\GSTInvoice::calculateRoundedTotal($inv->subtotal_amount);
    });

    $gstPaid = Payment::where('paymentable_type', \App\Models\GSTInvoice::class)
        ->whereIn('paymentable_id', function($q) use ($companyIds, $startDate, $endDate) {
            $q->select('id')->from('g_s_t_invoices')
              ->whereIn('company_id', $companyIds)
              ->whereBetween('invoice_date', [$startDate, $endDate]);
        })
        ->selectRaw('SUM(CASE WHEN paid_amount > total_amount THEN total_amount ELSE paid_amount END) as paid')
        ->value('paid') ?? 0;

    $gstDue = max(0, $gstRevenue - $gstPaid);

    $gstCustomers = \App\Models\GSTInvoice::whereIn('company_id', $companyIds)
        ->whereBetween('invoice_date', [$startDate, $endDate])
        ->distinct('customer_company_id')
        ->count('customer_company_id');

    // Total unique customers count across all records (irrespective of session, year, or firm filter)
    $allUserCompanyIds = $user->companies()->pluck('id');
    $sellerCustomersTotal = \App\Models\SellerCustomers::where('seller_id', $user->id)->count();

    $exportCustIds = \App\Models\Invoice::whereIn('company_id', $allUserCompanyIds)->pluck('customer_company_id');
    $gstCustIds = \App\Models\GSTInvoice::whereIn('company_id', $allUserCompanyIds)->pluck('customer_company_id');
    $sellerCustCompanyIds = \App\Models\SellerCustomers::where('seller_id', $user->id)->pluck('customer_company_id');

    $allUniqueCustCompanyIds = $exportCustIds->concat($gstCustIds)->concat($sellerCustCompanyIds)->filter()->unique()->count();
    $totalCustomersCount = max($sellerCustomersTotal, $allUniqueCustCompanyIds);

    $totalRevenue = $exportRevenue + $gstRevenue;
    $totalPaid = $exportPaid + $gstPaid;
    $totalDue = $totalRevenue - $totalPaid;

    $stats = [
        'exportRevenue' => $exportRevenue,
        'exportPaid' => $exportPaid,
        'exportDue' => $exportDue,
        'exportCustomers' => $exportCustomers,

        'gstRevenue' => $gstRevenue,
        'gstPaid' => $gstPaid,
        'gstDue' => $gstDue,
        'gstCustomers' => $gstCustomers,

        'totalRevenue' => $totalRevenue,
        'totalPaid' => $totalPaid,
        'totalDue' => $totalDue,
        'totalCustomers' => $totalCustomersCount,
    ];

    $recentActivity = \App\Models\Invoice::with(['company', 'payment'])
                        ->whereIn('company_id', $companyIds)
                        ->whereBetween('invoice_date', [$startDate, $endDate])
                        ->latest('created_at')
                        ->take(5)
                        ->get()
                        ->map(function ($invoice) {
                            $invoice->payment_status = $invoice->payment ? $invoice->payment->status : 'due';
                            return $invoice;
                        });

    // Get user's subscription information
    $subscription = $user->subscriptions()
                         ->with(['sellerSubscription'])
                         ->latest()
                         ->first();

    return Inertia::render('Dashboard', [
        'stats' => $stats,
        'recentActivity' => $recentActivity,
        'subscription' => $subscription,
        'companies' => $companies,
        'sessions' => $sessions,
        'filters' => [
            'firm_id' => $selectedFirm,
            'session' => $currentSessionLabel
        ]
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('master_gst_auth',[MastergstController::class,'master_gst_auth'])->name('master.gst.auth');
Route::middleware('auth')->group(function () {
    
    Route::get('create-eway-bill',[MastergstController::class,'create_eway_bill'])->name('create.eway.bill');
    Route::post('generate-eway-bill',[MastergstController::class,'generate_eway_bill'])->name('generate.eway.bill');

    Route::get('subscription', [SubscriptionPackController::class, 'index'])->name('subscription.index');
    Route::get('buy/subscription', [SubscriptionPackController::class, 'subscription'])->name('subscription.subscription');
    Route::get('users', [UserController::class, 'index'])->name('users.index');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/company', [CompanyController::class, 'index'])->name('company.index');
    Route::get('/view-company', [CompanyController::class, 'view_company'])->name('company.view');
    Route::post('/store-company', [CompanyController::class, 'store_company'])->name('company.store');
    Route::post('/delete-company/{id}', [CompanyController::class, 'delete_company'])->name('company.delete');
    Route::get('/edit-company', [CompanyController::class, 'edit_company'])->name('company.edit');
    Route::post('/update-company/{id}', [CompanyController::class, 'update_company'])->name('company.update');
    Route::post('/lut-company/{id}', [CompanyController::class, 'lut_commpany'])->name('company.lut');
    Route::get('/company-customer', [CustomerController::class, 'index'])->name('company.customer');
    Route::get('/company-customer-view', [CustomerController::class, 'view_customer'])->name('company.customer.view');
    Route::post('/store-customer', [CustomerController::class, 'store_customer'])->name('company.customer.store');
    Route::post('/delete-customer/{id}', [CustomerController::class, 'delete_customer'])->name('company.customer.delete');
    Route::get('/edit-customer', [CustomerController::class, 'edit_customer'])->name('company.customer.edit');
    Route::post('/update-customer/{id}', [CustomerController::class, 'update_customer'])->name('company.customer.update');
    Route::get('search-customer/{searchdata}',[CustomerController::class,'search_seller_customer'])->name('search.seller.customer');
    
    Route::get('/master-gst-settings', [MasterGstConfigController::class, 'index'])->name('mastergst.settings.index');
    Route::post('/master-gst-settings', [MasterGstConfigController::class, 'store'])->name('mastergst.settings.store');

    Route::get('customer-bill',[CustomerBillController::class,'index'])->name('customer.bill');
    Route::get('customer-bill-edit',[CustomerBillController::class,'edit'])->name('customer.bill.edit');
    Route::post('customer-bill-update',[CustomerBillController::class,'update'])->name('customer.bill.update');
    Route::get('customer-detail-bill',[CustomerBillController::class,'index_details'])->name('customer.detail.bill');
    Route::post('customer-store-bill',[CustomerBillController::class,'store'])->name('customer.store.bill');
    Route::get('invoice-list',[CustomerBillController::class,'invoice_list'])->name('invoice.list');
    Route::post('bill-mail',[MailController::class,'billmail'])->name('bill.sendmail');

    Route::resource('payment-request', PaymentRequestController::class);

    // performa invoices
    Route::group(['prefix'=>'performa','as'=>'performa.'],function(){
        Route::get('customer-bill',[CustomerBillController::class,'performa_index'])->name('customer.bill');
        Route::get('customer-bill-edit',[CustomerBillController::class,'performa_edit'])->name('customer.bill.edit');
        Route::post('customer-bill-update',[CustomerBillController::class,'performa_update'])->name('customer.bill.update');
        Route::get('customer-detail-bill',[CustomerBillController::class,'performa_index_details'])->name('customer.detail.bill');
        Route::post('customer-store-bill',[CustomerBillController::class,'performa_store'])->name('customer.store.bill');
        Route::get('invoice-list',[CustomerBillController::class,'performa_invoice_list'])->name('invoice.list');
        Route::post('bill-mail',[MailController::class,'performa_billmail'])->name('bill.sendmail');
    });

    // GST invoices
    Route::group(['prefix'=>'gst','as'=>'gst.'],function(){
        Route::get('customer-bill',[GSTInvoiceController::class,'gst_index'])->name('customer.bill');
        Route::get('customer-bill-edit',[GSTInvoiceController::class,'gst_edit'])->name('customer.bill.edit');
        Route::post('customer-bill-update/{invoice_id}',[GSTInvoiceController::class,'gst_update'])->name('customer.bill.update');
        Route::get('customer-detail-bill',[GSTInvoiceController::class,'gst_index_details'])->name('customer.detail.bill');
        Route::post('customer-store-bill',[GSTInvoiceController::class,'gst_store'])->name('customer.store.bill');
        Route::get('invoice-list',[GSTInvoiceController::class,'gst_invoice_list'])->name('invoice.list');
        Route::post('bill-mail',[MailController::class,'gst_billmail'])->name('bill.sendmail');
    });


    Route::get('fix-payment-data',[CustomerBillController::class,'fixPaymentData']);

    //Customer My Bill Route
    Route::get('my-bill', [CustomerBillController::class, 'myBill'])->name('customer.mybill');

    // Ledger routes
    Route::resource('ledgers', LedgerController::class);
    Route::resource('parties', PartyController::class);
    Route::resource('products', ProductController::class);
    Route::get('/products-search', [ProductController::class, 'search'])->name('products.search');
    Route::get('ledger-report', [LedgerReportController::class, 'index'])->name('ledger.report.index');
    Route::get('ledger-report/generate', [LedgerReportController::class, 'generate'])->name('ledger.report.generate');

    // Data Reset Routes
    Route::get('/api/reset-data-options', [\App\Http\Controllers\ResetDataController::class, 'getOptions'])->name('reset.data.options');
    Route::post('/reset-invoice-data', [\App\Http\Controllers\ResetDataController::class, 'resetInvoiceData'])->name('reset.invoice.data');

    // routes/web.php
    Route::get('/hsn/search', [HsnSacMasterController::class, 'search'])->name('hsn.search');
    
    // Plain Bill Specific Routes
    Route::group(['prefix' => 'book', 'as' => 'book.', 'middleware' => ['plainbill.auth']], function() {
        Route::get('/', [PlainBillController::class, 'index'])->name('index');
        Route::post('/auth', [PlainBillController::class, 'auth'])->name('auth');
        Route::get('/list', [PlainBillController::class, 'list'])->name('list');
        Route::post('/store', [PlainBillController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [PlainBillController::class, 'edit'])->name('edit');
        Route::post('/update/{id}', [PlainBillController::class, 'update'])->name('update');
        Route::get('/view-invoice', [PlainBillController::class, 'template'])->name('view.invoice');
        Route::post('/bill-mail', [MailController::class, 'plain_billmail'])->name('bill.sendmail');
    });

    // Plain Ledger Specific Routes
    Route::group(['prefix' => 'ink', 'as' => 'ink.', 'middleware' => ['plainbill.auth']], function() {
        Route::get('/', [PlainLedgerController::class, 'index'])->name('index');
        Route::post('/auth', [PlainLedgerController::class, 'auth'])->name('auth');
        Route::get('/create', [PlainLedgerController::class, 'create'])->name('create');
        Route::post('/store', [PlainLedgerController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [PlainLedgerController::class, 'edit'])->name('edit');
        Route::post('/update/{id}', [PlainLedgerController::class, 'update'])->name('update');
        Route::delete('/destroy/{id}', [PlainLedgerController::class, 'destroy'])->name('destroy');
        Route::get('/report', [PlainLedgerController::class, 'report'])->name('report');
        Route::get('/report/generate', [PlainLedgerController::class, 'generate_report'])->name('report.generate');
    });

    // Quotation Routes
    Route::group(['prefix' => 'quotations', 'as' => 'quotation.'], function () {
        Route::get('/create', [\App\Http\Controllers\QuotationController::class, 'index'])->name('create');
        Route::get('/list', [\App\Http\Controllers\QuotationController::class, 'list'])->name('list');
        Route::post('/store', [\App\Http\Controllers\QuotationController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [\App\Http\Controllers\QuotationController::class, 'edit'])->name('edit');
        Route::post('/update/{id}', [\App\Http\Controllers\QuotationController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [\App\Http\Controllers\QuotationController::class, 'destroy'])->name('destroy');
        Route::post('/mail', [\App\Http\Controllers\QuotationController::class, 'send_mail'])->name('sendmail');
    });

});
Route::get('quotations/view/{id}', [\App\Http\Controllers\QuotationController::class, 'template'])->name('quotation.view');
Route::get('view-invoice',[CustomerBillController::class,'template'])->name('view.invoice');
Route::get('performa/view-invoice',[CustomerBillController::class,'performa_template'])->name('performa.view.invoice');
Route::get('gst/view-invoice',[GSTInvoiceController::class,'gst_template'])->name('gst.view.invoice');

require __DIR__.'/auth.php';
