<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        return view('admin.settings.index', [
            'schema' => $this->schema(),
            'settings' => Setting::query()->get()->groupBy('group'),
            'roles' => config('mis.roles'),
            'site' => config('site'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        foreach ($this->schema() as $group => $fields) {
            foreach ($fields as $key => $meta) {
                $type = $meta['type'] ?? 'string';

                if ($type === 'bool') {
                    Setting::set($key, $request->boolean($key), $group, 'bool');
                } elseif ($type === 'int') {
                    Setting::set($key, (int) $request->input($key, 0), $group, 'int');
                } else {
                    Setting::set($key, (string) $request->input($key, ''), $group, $type);
                }
            }
        }

        audit_log('settings.updated', null, 'Updated system settings');

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'System settings saved.');
    }

    /**
     * The editable settings schema, grouped into tabbed sections.
     *
     * @return array<string, array<string, array<string, mixed>>>
     */
    protected function schema(): array
    {
        return [
            'general' => [
                'villa_name' => ['label' => 'Villa name', 'type' => 'string', 'default' => config('site.brand.name')],
                'tagline' => ['label' => 'Tagline', 'type' => 'string', 'default' => config('site.brand.tagline')],
                'address' => ['label' => 'Address', 'type' => 'string', 'default' => config('site.contact.address')],
                'phone' => ['label' => 'Phone', 'type' => 'string', 'default' => config('site.contact.phone')],
                'phone_link' => ['label' => 'Phone link', 'type' => 'string', 'hint' => 'Dialable format, e.g. +255700000000', 'default' => config('site.contact.phone_link')],
                'email' => ['label' => 'Email', 'type' => 'string', 'default' => config('site.contact.email')],
                'currency' => ['label' => 'Currency', 'type' => 'select', 'default' => 'USD', 'options' => ['USD' => 'USD ($)', 'TZS' => 'TZS (TSh)', 'EUR' => 'EUR (€)', 'GBP' => 'GBP (£)', 'KES' => 'KES (KSh)']],
                'language' => ['label' => 'Default language', 'type' => 'select', 'default' => 'en', 'options' => ['en' => 'English', 'sw' => 'Kiswahili']],
                'timezone' => ['label' => 'Timezone', 'type' => 'select', 'default' => 'Africa/Nairobi', 'options' => ['Africa/Nairobi' => 'Africa/Nairobi', 'Africa/Dar_es_Salaam' => 'Africa/Dar_es_Salaam', 'UTC' => 'UTC']],
            ],
            'stays' => [
                'check_in_time' => ['label' => 'Check-in time', 'type' => 'time', 'default' => '14:00'],
                'check_out_time' => ['label' => 'Check-out time', 'type' => 'time', 'default' => '10:00'],
                'min_nights' => ['label' => 'Minimum nights', 'type' => 'int', 'default' => 1],
                'max_guests' => ['label' => 'Maximum guests', 'type' => 'int', 'default' => 6],
            ],
            'policies' => [
                'cancellation_policy' => ['label' => 'Cancellation policy', 'type' => 'text'],
                'house_rules' => ['label' => 'House rules', 'type' => 'text'],
                'terms' => ['label' => 'Terms & conditions', 'type' => 'text'],
                'check_in_instructions' => ['label' => 'Check-in instructions', 'type' => 'text'],
                'directions' => ['label' => 'Directions', 'type' => 'text'],
                'wifi_name' => ['label' => 'Wi-Fi network', 'type' => 'string'],
                'wifi_password' => ['label' => 'Wi-Fi password', 'type' => 'string'],
            ],
            'notifications' => [
                'sms_sender_id' => ['label' => 'SMS sender ID', 'type' => 'string'],
                'email_from_name' => ['label' => 'Email from name', 'type' => 'string', 'default' => config('site.brand.name')],
                'email_from_address' => ['label' => 'Email from address', 'type' => 'string', 'default' => config('site.contact.email')],
                'notify_owner_on_booking' => ['label' => 'Notify owner on new booking', 'type' => 'bool', 'default' => '1'],
                'payment_reminder_days' => ['label' => 'Payment reminder (days before arrival)', 'type' => 'int', 'default' => 3],
            ],
            'finance' => [
                'tax_percent' => ['label' => 'Tax percent', 'type' => 'string', 'hint' => 'Applied to stays, e.g. 18'],
                'tax_label' => ['label' => 'Tax label', 'type' => 'string', 'default' => 'VAT'],
                'require_security_deposit' => ['label' => 'Require a security deposit', 'type' => 'bool'],
                'security_deposit_amount' => ['label' => 'Security deposit amount', 'type' => 'string'],
            ],
            'invoice' => [
                'invoice_footer' => ['label' => 'Invoice footer', 'type' => 'text'],
                'receipt_footer' => ['label' => 'Receipt footer', 'type' => 'text'],
                'invoice_prefix' => ['label' => 'Invoice prefix', 'type' => 'string', 'default' => 'INV-'],
            ],
        ];
    }
}
