<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

/**
 * Renders the "Site Content" screens straight from config/site_content.php,
 * so adding an editable field there is enough — no new blade required.
 */
class ContentController extends Controller
{
    /** All sections, with current values filled in. */
    public function index(): View
    {
        return view('admin.content.index', [
            'sections' => $this->sections(),
        ]);
    }

    /** Edit one section. */
    public function edit(string $section): View
    {
        return view('admin.content.edit', [
            'section' => $this->section($section),
            'all'     => $this->sections(),
        ]);
    }

    public function update(Request $request, string $section): RedirectResponse
    {
        $definition = $this->section($section);

        $rules = [];
        foreach ($definition['fields'] as $field) {
            $key = $field['key'];

            $rules[$key] = match ($field['type']) {
                'image'   => 'nullable|string|max:500',
                'html'    => 'nullable|string|max:4000',
                'lines'   => 'nullable|string|max:8000',
                'textarea' => 'nullable|string|max:4000',
                default   => 'nullable|string|max:500',
            };
            $rules[$key . '_file'] = $field['type'] === 'image' ? 'nullable|image|max:6144' : 'nullable';
        }

        $data = $request->validate($rules);

        foreach ($definition['fields'] as $field) {
            $key  = $field['key'];
            $type = $field['type'];

            if ($type === 'image') {
                $file = $request->file($key . '_file');

                if ($file && $file->isValid()) {
                    ImageUploader::delete(Setting::get($key));
                    Setting::set($key, ImageUploader::upload($file, 'content'));
                    continue;
                }

                Setting::set($key, $data[$key] !== '' ? $data[$key] : null);
                continue;
            }

            // HTML forms submit textarea line breaks as CRLF; normalize so
            // untouched values keep matching the config defaults (clean "edited" flag).
            Setting::set($key, str_replace("\r\n", "\n", (string) $data[$key]));
        }

        return redirect()->route('admin.content.edit', $section)
            ->with('admin_ok', ucfirst($definition['label']) . ' saved.');
    }

    /* ------------------------------------------------------------------ */

    private function sections(): array
    {
        $sections = config('site_content.sections', []);

        foreach ($sections as $slug => &$section) {
            $section['slug'] = $slug;

            foreach ($section['fields'] as &$field) {
                $current   = Setting::get($field['key']);
                $field['value'] = $current ?? $field['default'];
                $field['dirty'] = $current !== null && $current !== $field['default'];
            }
            unset($field);
        }
        unset($section);

        return $sections;
    }

    private function section(string $slug): array
    {
        $sections = $this->sections();

        abort_unless(isset($sections[$slug]), 404);

        return $sections[$slug];
    }

    /**
     * Out-of-India uplift (international delivery) edit screen.
     * Uses the same Setting::get/set + cache-clear wiring as the rest of the
     * site-content editor, so every change is visible at request time.
     */
    public function uplift(): View
    {
        return view('admin.content.uplift', [
            'pct'  => (float) Setting::upliftPct(),
            'ship' => (float) Setting::upliftShip(),
        ]);
    }

    public function upliftUpdate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'uplift_pct'  => 'required|numeric|min:0|max:100',
            'uplift_ship' => 'required|numeric|min:0|max:99999',
        ]);

        Setting::set('uplift_pct', (string) $validated['uplift_pct']);
        Setting::set('uplift_ship', (string) $validated['uplift_ship']);

        return redirect()->route('admin.uplift')
            ->with('admin_ok', 'International delivery pricing updated.');
    }

    /**
     * Razorpay payment settings — the owner sets their Key Id / Secret here
     * (or leaves blank to use the .env fallback). Takes effect immediately.
     */
    public function razorpay(): View
    {
        $keyId = Setting::razorpayKeyId();

        return view('admin.content.razorpay', [
            'keyId'     => $keyId,
            'hasSecret' => Setting::razorpaySecret() !== '',
            'enabled'   => Setting::razorpayEnabled(),
            'configured' => $keyId !== '' && Setting::razorpaySecret() !== '',
        ]);
    }

    public function razorpayUpdate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'razorpay_key_id'  => ['nullable', 'string', 'max:120', 'regex:/^rzp_(test|live)_[A-Za-z0-9]+$/i'],
            'razorpay_secret'  => ['nullable', 'string', 'max:120'],
            'razorpay_enabled' => ['nullable', 'in:1'],
        ]);

        if (!empty($validated['razorpay_key_id'])) {
            Setting::set('razorpay_key_id', trim($validated['razorpay_key_id']));
        }

        // Empty secret = keep the stored one (so the owner can toggle without
        // re-pasting the secret every time).
        if (!empty($validated['razorpay_secret'])) {
            Setting::set('razorpay_secret', trim($validated['razorpay_secret']));
        }

        Setting::set('razorpay_enabled', isset($validated['razorpay_enabled']) ? '1' : '0');

        return redirect()->route('admin.razorpay')
            ->with('admin_ok', 'Razorpay settings saved.');
    }

    /* ----------------------------------------------------------------
     * Order notifications & bill details
     * ---------------------------------------------------------------- */

    /** Where order alerts go, plus the header/footer printed on bills. */
    public function notifications(): View
    {
        return view('admin.content.notifications', [
            'notifyEmail' => Setting::orderNotifyEmail(),
            'fromAddress' => (string) config('mail.from.address'),
            'legalName'   => Setting::invoiceLegalName(),
            'gstin'       => Setting::invoiceGstin(),
            'note'        => Setting::invoiceNote(),
            'mailer'      => (string) config('mail.default'),
            'smtpUser'    => (string) config('mail.mailers.smtp.username', ''),
            'mailState'   => $this->mailState(),
        ]);
    }

    public function notificationsUpdate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'order_notify_email' => 'required|email|max:190',
            'invoice_legal_name' => 'nullable|string|max:190',
            'invoice_gstin'      => 'nullable|string|max:20',
            'invoice_note'       => 'nullable|string|max:500',
        ]);

        Setting::set('order_notify_email', $validated['order_notify_email']);

        // Blank = clear the override so the config/.env default takes over again.
        Setting::set('invoice_legal_name', ($validated['invoice_legal_name'] ?? '') !== '' ? $validated['invoice_legal_name'] : null);
        Setting::set('invoice_gstin', ($validated['invoice_gstin'] ?? '') !== '' ? strtoupper($validated['invoice_gstin']) : null);
        Setting::set('invoice_note', ($validated['invoice_note'] ?? '') !== '' ? $validated['invoice_note'] : null);

        return redirect()->route('admin.notifications')
            ->with('admin_ok', 'Notification & bill settings saved.');
    }

    /**
     * Send a real test message so the owner can confirm delivery before
     * relying on it. Talks to the active mailer directly — for the failover
     * mailer we hit SMTP on purpose, so a credential problem is reported here
     * instead of being silently swallowed by the log fallback.
     */
    public function notificationsTest(Request $request): RedirectResponse
    {
        $to     = Setting::orderNotifyEmail();
        $mailer = (string) config('mail.default');
        $driver = $mailer === 'failover' ? 'smtp' : $mailer;

        $body = "This is a test message from your Sringaar store.\n\n"
              . "If you are reading this, order notifications are working.\n"
              . "Sent to: {$to}\n"
              . 'Timestamp: ' . now()->format('d M Y, H:i:s');

        try {
            Mail::mailer($driver)->raw($body, function ($message) use ($to): void {
                $message->to($to)->subject('Sringaar test email');
            });
        } catch (\Throwable $e) {
            return back()->withErrors([
                'order_notify_email' => 'Could not send via ' . $driver . ': ' . $e->getMessage(),
            ]);
        }

        return back()->with(
            'admin_ok',
            $driver === 'log'
                ? 'Mail is still on the "log" driver — written to storage/logs/laravel.log instead of delivered. Add SMTP credentials in .env to send for real.'
                : "Test email sent via {$driver} to {$to}."
        );
    }

    /**
     * What kind of mailer is in play. Credentials being present does not
     * prove delivery works — only the "Send test email" button does that —
     * so we never claim mail is ready just because a password exists.
     *
     * @return 'log'|'unconfigured'|'configured'
     */
    private function mailState(): string
    {
        $mailer = (string) config('mail.default');

        if (in_array($mailer, ['log', 'array'], true)) {
            return 'log';
        }

        $username = (string) config('mail.mailers.smtp.username', '');
        $password = (string) config('mail.mailers.smtp.password', '');

        return ($username !== '' && $password !== '') ? 'configured' : 'unconfigured';
    }
}
