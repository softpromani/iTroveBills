<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Casts\JsonCast;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class SellerCustomers extends Model
{
    use HasFactory,SoftDeletes;

    protected $appends=['customer_detail'];
    Protected $guarded = [];

    private const NON_UNIQUE_GST_VALUES = [
        '', 'NA', 'N/A', 'NONE', 'NIL', 'URD', 'UNREGISTERED', '-', '0',
    ];

    public function customerCompany()
    {
        return $this->belongsTo(Company::class, 'customer_company_id')->withTrashed();
    }

    public function getCustomerDetailAttribute(){
        return json_decode($this->customer_company_data,true);
    }

    // Scope for searching by customer name
    public function scopeSearchByName($query, $name)
    {
        return $query->whereRaw(
            "JSON_UNQUOTE(JSON_EXTRACT(customer_company_data, '$.name')) LIKE ?",
            ['%' . $name . '%']
        );
    }

    /**
     * Normalize tax_type to match companies.tax_type enum ('gst', 'tpn', 'pan').
     */
    public static function normalizeTaxType(?string $taxType): string
    {
        $normalized = strtolower(trim((string) $taxType));
        if ($normalized === 'tan') {
            return 'tpn';
        }

        return in_array($normalized, ['gst', 'tpn', 'pan'], true) ? $normalized : 'gst';
    }

    /**
     * Determine whether a GST/PAN/TAN value is specific enough to reuse an existing Company row.
     */
    public static function isReusableGstin(?string $gst): bool
    {
        $trimmed = strtoupper(trim((string) $gst));

        return !in_array($trimmed, self::NON_UNIQUE_GST_VALUES, true);
    }

    /**
     * Find an active/trashed Company by reusable GSTIN or create a new Company for the customer.
     */
    public static function resolveOrCreateCompany(array $details): Company
    {
        $gst = trim((string) ($details['gst'] ?? $details['gstin'] ?? ''));

        if (self::isReusableGstin($gst)) {
            $existing = Company::withTrashed()->where('gstin', $gst)->first();
            if ($existing) {
                if ($existing->trashed()) {
                    $existing->restore();
                }
                $updates = [];
                if (empty($existing->country_id) && !empty($details['country_id'])) {
                    $updates['country_id'] = $details['country_id'];
                }
                if (empty($existing->state_id) && !empty($details['state_id'])) {
                    $updates['state_id'] = $details['state_id'];
                }
                if (!empty($updates)) {
                    $existing->update($updates);
                }
                return $existing;
            }
        }

        return Company::create([
            'company_name' => trim((string) ($details['name'] ?? $details['customer_name'] ?? 'Customer')),
            'email' => trim((string) ($details['email'] ?? '')),
            'mobile' => trim((string) ($details['mobile'] ?? '')),
            'gstin' => $gst,
            'address' => trim((string) ($details['address'] ?? '')),
            'pin' => trim((string) ($details['pin'] ?? '')) ?: '000000',
            'country_id' => $details['country_id'] ?? null,
            'state_id' => $details['state_id'] ?? null,
            'status' => Status::moduleStatusId('Company', 'registerd'),
            'tax_type' => self::normalizeTaxType($details['tax_type'] ?? null),
        ]);
    }

    /**
     * Ensure a SellerCustomers record points to an existing, non-trashed Company.
     */
    public static function ensureCustomerCompany(self $sellerCustomer, array $fallbackDetails = []): int
    {
        $company = $sellerCustomer->customer_company_id
            ? Company::withTrashed()->find($sellerCustomer->customer_company_id)
            : null;

        if ($company) {
            if ($company->trashed()) {
                $company->restore();
            }
            return $company->id;
        }

        $details = array_merge($sellerCustomer->customer_detail ?? [], $fallbackDetails);
        $company = self::resolveOrCreateCompany($details);
        $sellerCustomer->update(['customer_company_id' => $company->id]);

        return $company->id;
    }

    /**
     * Build the dropdown list for bill forms while auto-repairing any customer missing a Company.
     */
    public static function dropdownListForSeller(int $sellerId)
    {
        $customers = self::with('customerCompany')
            ->where('seller_id', $sellerId)
            ->get();

        return $customers->map(function (self $customer) {
            $companyId = ($customer->customerCompany && !$customer->customerCompany->trashed())
                ? $customer->customer_company_id
                : self::ensureCustomerCompany($customer);

            $detail = $customer->customer_detail ?? [];

            return [
                'id' => $companyId,
                'name' => ($detail['name'] ?? 'Unknown') . '/' . ($detail['mobile'] ?? ''),
            ];
        });
    }

    /**
     * Ensure an invoice's customer_company_id references a valid Company (creating/restoring if needed).
     */
    public static function ensureBillCustomerCompanyId(int $sellerId, mixed $customerId, array $details = []): ?int
    {
        return DB::transaction(function () use ($sellerId, $customerId, $details) {
            if (!empty($customerId)) {
                $company = Company::withTrashed()->find($customerId);
                if ($company) {
                    if ($company->trashed()) {
                        $company->restore();
                    }
                    $updates = [];
                    if (empty($company->country_id) && !empty($details['country_id'])) {
                        $updates['country_id'] = $details['country_id'];
                    }
                    if (empty($company->state_id) && !empty($details['state_id'])) {
                        $updates['state_id'] = $details['state_id'];
                    }
                    if (!empty($updates)) {
                        $company->update($updates);
                    }
                    return $company->id;
                }

                $sellerCustomer = self::where('seller_id', $sellerId)
                    ->where('customer_company_id', $customerId)
                    ->first();
                if ($sellerCustomer) {
                    return self::ensureCustomerCompany($sellerCustomer, $details);
                }
            }

            $name = trim((string) ($details['name'] ?? $details['customer_name'] ?? ''));
            if ($name === '') {
                return null;
            }

            $company = self::resolveOrCreateCompany($details);
            self::firstOrCreate([
                'seller_id' => $sellerId,
                'customer_company_id' => $company->id,
            ], [
                'customer_company_data' => json_encode([
                    'name' => $name,
                    'email' => $details['email'] ?? '',
                    'mobile' => $details['mobile'] ?? '',
                    'gst' => $details['gst'] ?? '',
                    'address' => $details['address'] ?? '',
                ]),
            ]);

            return $company->id;
        });
    }
}
