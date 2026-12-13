<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Schema;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Return all active products for a user ordered by name.
     */
    public static function listForUser(int $userId)
    {
        if (!Schema::hasTable('products')) {
            return collect();
        }

        return static::where('user_id', $userId)
            ->orderBy('name')
            ->get(['id', 'name', 'hsn_code']);
    }

    /**
     * Ensure any product written onto an invoice exists in the user's products catalog.
     */
    public static function syncFromInvoiceItems(int $userId, array $items): void
    {
        if (!Schema::hasTable('products')) {
            return;
        }
        foreach ($items as $row) {
            $name = trim((string) ($row[0] ?? ''));
            if ($name === '') {
                continue;
            }

            $hsnCode = trim((string) ($row[1] ?? ''));
            $existing = static::withTrashed()
                ->where('user_id', $userId)
                ->whereRaw('LOWER(name) = ?', [mb_strtolower($name)])
                ->first();

            if ($existing) {
                if ($existing->trashed()) {
                    $existing->restore();
                }
                if ($hsnCode !== '' && empty($existing->hsn_code)) {
                    $existing->update(['hsn_code' => $hsnCode]);
                }
                continue;
            }

            static::create([
                'user_id' => $userId,
                'name' => $name,
                'hsn_code' => $hsnCode !== '' ? $hsnCode : null,
            ]);
        }
    }
}
