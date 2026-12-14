<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    /** Read a setting with a default; cached for the request-friendly lifetime. */
    public static function get(string $key, ?string $default = null): ?string
    {
        return Cache::remember('setting:' . $key, 3600, function () use ($key, $default) {
            $row = static::query()->where('key', $key)->first();

            return $row?->value ?? $default;
        });
    }

    /** Write (or create) a setting and clear its cache. */
    public static function set(string $key, ?string $value): void
    {
        static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget('setting:' . $key);
    }

    /**
     * Editable storefront copy. Falls back to the defaults declared in
     * config/site_content.php so the storefront never renders blank text.
     */
    public static function text(string $key): string
    {
        $default = config('site_content.defaults.' . $key, '');

        return (string) static::get($key, $default);
    }

    /** Read the out-of-India uplift percent; defaults to config('uplift.uplift_pct') as a float string. */
    public static function upliftPct(): string
    {
        $default = (string) config('uplift.uplift_pct', 10);
        return (string) static::get('uplift_pct', $default);
    }

    /** Read the out-of-India flat shipping charge; defaults to config('uplift.uplift_ship') as a float string. */
    public static function upliftShip(): string
    {
        $default = (string) config('uplift.uplift_ship', 200);
        return (string) static::get('uplift_ship', $default);
    }

    /* ----------------------------------------------------------------
     * Razorpay credentials (admin-editable; .env values act as fallback).
     * ---------------------------------------------------------------- */

    /** Razorpay Key Id — falls back to config('services.razorpay.key_id') (RAZORPAY_KEY_ID env). */
    public static function razorpayKeyId(): string
    {
        return (string) static::get('razorpay_key_id', (string) config('services.razorpay.key_id', ''));
    }

    /** Razorpay Secret — falls back to config('services.razorpay.secret') (RAZORPAY_SECRET env). */
    public static function razorpaySecret(): string
    {
        return (string) static::get('razorpay_secret', (string) config('services.razorpay.secret', ''));
    }

    /** Whether online payment is enabled. Defaults to on once keys exist, off otherwise. */
    public static function razorpayEnabled(): bool
    {
        $default = static::razorpayKeyId() !== '' && static::razorpaySecret() !== '' ? '1' : '0';
        return static::get('razorpay_enabled', $default) === '1';
    }

    /* ----------------------------------------------------------------
     * Order notifications and customer bills
     * ---------------------------------------------------------------- */

    /**
     * Where "new order" alerts are emailed.
     *
     * Dashboard setting first (Admin → Notifications), then ADMIN_EMAIL from
     * config/shop.php, then the global From address — so a notification always
     * has somewhere to go, even before the owner has configured anything.
     */
    public static function orderNotifyEmail(): string
    {
        $email = (string) static::get('order_notify_email', (string) config('shop.notify_email', ''));

        if ($email === '') {
            $email = (string) config('mail.from.address', '');
        }

        return $email;
    }

    /** Shop / legal name printed at the top of every bill. */
    public static function invoiceLegalName(): string
    {
        return (string) static::get('invoice_legal_name', (string) config('shop.invoice.legal_name', ''));
    }

    /** Optional GSTIN printed on the bill. Empty string when not supplied. */
    public static function invoiceGstin(): string
    {
        return (string) static::get('invoice_gstin', (string) config('shop.invoice.gstin', ''));
    }

    /** Closing note on the bill. */
    public static function invoiceNote(): string
    {
        return (string) static::get('invoice_note', (string) config('shop.invoice.note', ''));
    }
}
