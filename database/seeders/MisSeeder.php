<?php

namespace Database\Seeders;

use App\Models\MessageTemplate;
use App\Models\RatePlan;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class MisSeeder extends Seeder
{
    public function run(): void
    {
        /* Default rate plan (M4) */
        RatePlan::updateOrCreate(
            ['slug' => 'standard'],
            [
                'name' => 'Standard nightly',
                'base_nightly' => 320,
                'weekend_nightly' => 380,
                'cleaning_fee' => 45,
                'extra_guest_fee' => 25,
                'extra_guest_after' => 4,
                'max_guests' => 8,
                'tax_percent' => 18,
                'long_stay_discount_percent' => 10,
                'long_stay_min_nights' => 7,
                'currency' => 'USD',
                'is_default' => true,
                'active' => true,
                'notes' => 'Rates shown in USD. Adjust seasonally from Rates & pricing.',
            ],
        );

        /* System settings (M16) */
        $settings = [
            ['group' => 'villa', 'key' => 'villa_name', 'value' => 'Kili Luxe Villa', 'type' => 'string'],
            ['group' => 'villa', 'key' => 'check_in_time', 'value' => '14:00', 'type' => 'string'],
            ['group' => 'villa', 'key' => 'check_out_time', 'value' => '10:00', 'type' => 'string'],
            ['group' => 'villa', 'key' => 'currency', 'value' => 'USD', 'type' => 'string'],
            ['group' => 'villa', 'key' => 'tax_percent', 'value' => '18', 'type' => 'string'],
            ['group' => 'villa', 'key' => 'wifi_name', 'value' => 'KiliLuxe-Guest', 'type' => 'string'],
            ['group' => 'villa', 'key' => 'wifi_password', 'value' => '', 'type' => 'string'],
            ['group' => 'villa', 'key' => 'directions', 'value' => 'Ng’ambo – Lombeta Street, Moshi, Tanzania.', 'type' => 'text'],
            ['group' => 'notifications', 'key' => 'sms_enabled', 'value' => '0', 'type' => 'boolean'],
            ['group' => 'notifications', 'key' => 'email_enabled', 'value' => '1', 'type' => 'boolean'],
            ['group' => 'notifications', 'key' => 'whatsapp_enabled', 'value' => '1', 'type' => 'boolean'],
            ['group' => 'policies', 'key' => 'cancellation_policy', 'value' => 'Free cancellation up to 7 days before arrival.', 'type' => 'text'],
        ];

        foreach ($settings as $row) {
            Setting::updateOrCreate(['key' => $row['key']], $row);
        }

        /* Message templates (M13) */
        $templates = [
            ['key' => 'booking_confirmed', 'name' => 'Booking confirmation', 'channel' => 'email', 'subject' => 'Your stay at {{site_name}} is confirmed'],
            ['key' => 'pre_arrival', 'name' => 'Pre-arrival details', 'channel' => 'email', 'subject' => 'Getting ready for your arrival'],
            ['key' => 'payment_reminder', 'name' => 'Payment reminder', 'channel' => 'email', 'subject' => 'A friendly reminder about your balance'],
            ['key' => 'welcome', 'name' => 'Welcome & house info', 'channel' => 'whatsapp', 'subject' => null],
            ['key' => 'thank_you', 'name' => 'Thank-you & review request', 'channel' => 'email', 'subject' => 'Thank you for staying with us'],
        ];

        foreach ($templates as $tpl) {
            foreach (['en', 'sw'] as $locale) {
                MessageTemplate::updateOrCreate(
                    ['key' => $tpl['key'], 'locale' => $locale],
                    [
                        'name' => $tpl['name'],
                        'channel' => $tpl['channel'],
                        'subject' => $locale === 'en' ? $tpl['subject'] : null,
                        'body' => $this->body($tpl['key'], $locale),
                        'active' => true,
                    ],
                );
            }
        }
    }

    protected function body(string $key, string $locale): string
    {
        $en = [
            'booking_confirmed' => "Hello {{guest_name}},\n\nYour booking {{reference}} at {{site_name}} is confirmed.\nCheck-in: {{check_in}} from {{check_in_time}}\nCheck-out: {{check_out}} by {{check_out_time}}\nTotal: {{total}}\nBalance: {{balance}}\n\nWe look forward to hosting you.\n{{site_name}} · {{phone}}",
            'pre_arrival' => "Hello {{guest_name}},\n\nWe are preparing for your arrival on {{check_in}}.\nDirections: {{directions}}\nWi-Fi: {{wifi_name}} / {{wifi_password}}\nCheck-in from {{check_in_time}}.\n\nSee you soon!",
            'payment_reminder' => "Hello {{guest_name}},\n\nA friendly reminder that {{balance}} remains outstanding on booking {{reference}}.\nYou can settle by mobile money, bank transfer or on arrival.\n\nThank you.",
            'welcome' => "Karibu {{site_name}}, {{guest_name}}!\nWi-Fi: {{wifi_name}} / {{wifi_password}}\nNeed anything? Call {{phone}}.",
            'thank_you' => "Hello {{guest_name}},\n\nThank you for staying at {{site_name}}. We would love a quick review of your stay.\n\nWarm regards.",
        ];

        $sw = [
            'booking_confirmed' => "Habari {{guest_name}},\n\nUhifadhi wako {{reference}} katika {{site_name}} umethibitishwa.\nKuingia: {{check_in}} kuanzia saa {{check_in_time}}\nKutoka: {{check_out}} kabla ya saa {{check_out_time}}\nJumla: {{total}}\nSalio: {{balance}}\n\nTunatarajia kukukaribisha.",
            'pre_arrival' => "Habari {{guest_name}},\n\nTunajiandaa kwa kuwasili kwako tarehe {{check_in}}.\nMaelekezo: {{directions}}\nWi-Fi: {{wifi_name}} / {{wifi_password}}\nKuingia kuanzia saa {{check_in_time}}.\n\nKaribu sana!",
            'payment_reminder' => "Habari {{guest_name}},\n\nTunakukumbusha kuwa salio la {{balance}} halijalipwa kwa uhifadhi {{reference}}.\nUnaweza kulipa kwa simu, benki au unapowasili.\n\nAsante.",
            'welcome' => "Karibu {{site_name}}, {{guest_name}}!\nWi-Fi: {{wifi_name}} / {{wifi_password}}\nUnahitaji msaada? Piga {{phone}}.",
            'thank_you' => "Habari {{guest_name}},\n\nAsante kwa kukaa {{site_name}}. Tungependa maoni yako kuhusu ukaaji wako.",
        ];

        return ($locale === 'sw' ? $sw : $en)[$key] ?? '';
    }
}
