<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RetailAnalyticsRecord;
use App\Models\RetailAnalyticsParty;
use App\Models\RetailAnalyticsCash;
use App\Models\RetailAnalyticsCrew;
use App\Models\RetailAnalyticsSupply;
use App\Models\RetailAnalyticsDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Metrolane Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+3900000019',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@retail-analytics.test'],
            [
                'name' => 'Elena Costa Metrolane',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+39000000191',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@retail-analytics.test'],
            [
                'name' => 'Jonas Moreau Metrolane',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+39000000192',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Metrolane',
            'legal_name' => 'Metrolane Retail Analytics',
            'tagline' => 'Retail Analytics in Rome',
            'brand_color' => '#b45309',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Italy',
            'city' => 'Rome',
            'currency' => 'EUR',
            'address' => '119 Via del Corso, Rome, Italy',
            'timezone' => 'Europe/Rome',
            'locale' => 'it_IT',
            'company_phone' => '+3900000019',
            'company_email' => 'hello@retail-analytics.test',
            'whatsapp' => '3900000019',
            'service_area' => 'Rome, Italy',
            'tax_name' => 'IVA',
            'tax_rate' => '22',
            'invoice_prefix' => 'METR-0019',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                RetailAnalyticsRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Analytics record 1 · Elena Costa · Metrolane'],
            [
                'counter_name' => 'Retail Analytics record 1 · Elena Costa · Metrolane',
                'sku_code' => 'Rome SKU 1',
                'aisle_code' => 'Rome Aisle 1',
                'shelf_price' => 401.00,
                'taxable_item' => true,
                'quantity_count' => 21
            ]
        );
        RetailAnalyticsRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Analytics record 2 · Jonas Moreau · Metrolane'],
            [
                'counter_name' => 'Retail Analytics record 2 · Jonas Moreau · Metrolane',
                'sku_code' => 'Rome SKU 2',
                'aisle_code' => 'Rome Aisle 2',
                'shelf_price' => 425.00,
                'taxable_item' => false,
                'quantity_count' => 26
            ]
        );
        RetailAnalyticsRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Analytics record 3 · Ines Costa · Metrolane'],
            [
                'counter_name' => 'Retail Analytics record 3 · Ines Costa · Metrolane',
                'sku_code' => 'Rome SKU 3',
                'aisle_code' => 'Rome Aisle 3',
                'shelf_price' => 449.00,
                'taxable_item' => true,
                'quantity_count' => 31
            ]
        );
        RetailAnalyticsRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Analytics record 4 · Hugo Moreau · Metrolane'],
            [
                'counter_name' => 'Retail Analytics record 4 · Hugo Moreau · Metrolane',
                'sku_code' => 'Rome SKU 4',
                'aisle_code' => 'Rome Aisle 4',
                'shelf_price' => 473.00,
                'taxable_item' => false,
                'quantity_count' => 36
            ]
        );
        RetailAnalyticsParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Analytics party 1 · Greta Costa · Metrolane'],
            [
                'shopper_name' => 'Retail Analytics party 1 · Greta Costa · Metrolane',
                'loyalty_code' => 'Rome Loyalty code 1',
                'visit_count' => 21,
                'lifetime_spend' => 412.00,
                'money_amount' => 412.00,
                'condition_note' => 'Retail Analytics party 1 · Greta Costa · Metrolane is a retail row for Metrolane in Rome, Italy. The amount on this row is 412.00 EUR. It belongs on the Accounts · Retail Analytics book and is not reused by another application.'
            ]
        );
        RetailAnalyticsParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Analytics party 2 · Luca Moreau · Metrolane'],
            [
                'shopper_name' => 'Retail Analytics party 2 · Luca Moreau · Metrolane',
                'loyalty_code' => 'Rome Loyalty code 2',
                'visit_count' => 26,
                'lifetime_spend' => 436.00,
                'money_amount' => 436.00,
                'condition_note' => 'Retail Analytics party 2 · Luca Moreau · Metrolane is a retail row for Metrolane in Rome, Italy. The amount on this row is 436.00 EUR. It belongs on the Accounts · Retail Analytics book and is not reused by another application.'
            ]
        );
        RetailAnalyticsParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Analytics party 3 · Freya Costa · Metrolane'],
            [
                'shopper_name' => 'Retail Analytics party 3 · Freya Costa · Metrolane',
                'loyalty_code' => 'Rome Loyalty code 3',
                'visit_count' => 31,
                'lifetime_spend' => 460.00,
                'money_amount' => 460.00,
                'condition_note' => 'Retail Analytics party 3 · Freya Costa · Metrolane is a retail row for Metrolane in Rome, Italy. The amount on this row is 460.00 EUR. It belongs on the Accounts · Retail Analytics book and is not reused by another application.'
            ]
        );
        RetailAnalyticsParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Analytics party 4 · Mateo Moreau · Metrolane'],
            [
                'shopper_name' => 'Retail Analytics party 4 · Mateo Moreau · Metrolane',
                'loyalty_code' => 'Rome Loyalty code 4',
                'visit_count' => 36,
                'lifetime_spend' => 484.00,
                'money_amount' => 484.00,
                'condition_note' => 'Retail Analytics party 4 · Mateo Moreau · Metrolane is a retail row for Metrolane in Rome, Italy. The amount on this row is 484.00 EUR. It belongs on the Accounts · Retail Analytics book and is not reused by another application.'
            ]
        );
        RetailAnalyticsCash::query()->updateOrCreate(
            ['money_title' => 'Retail Analytics cash 1 · Clara Costa · Metrolane'],
            [
                'money_title' => 'Retail Analytics cash 1 · Clara Costa · Metrolane',
                'payer_name' => 'Clara Costa',
                'net_amount' => 423.00,
                'paid_amount' => 423.00,
                'reference_code' => 'Rome Reference 1',
                'currency_code' => 'Rome Currency 1'
            ]
        );
        RetailAnalyticsCash::query()->updateOrCreate(
            ['money_title' => 'Retail Analytics cash 2 · Soren Moreau · Metrolane'],
            [
                'money_title' => 'Retail Analytics cash 2 · Soren Moreau · Metrolane',
                'payer_name' => 'Soren Moreau',
                'net_amount' => 447.00,
                'paid_amount' => 447.00,
                'reference_code' => 'Rome Reference 2',
                'currency_code' => 'Rome Currency 2'
            ]
        );
        RetailAnalyticsCash::query()->updateOrCreate(
            ['money_title' => 'Retail Analytics cash 3 · Petra Costa · Metrolane'],
            [
                'money_title' => 'Retail Analytics cash 3 · Petra Costa · Metrolane',
                'payer_name' => 'Petra Costa',
                'net_amount' => 471.00,
                'paid_amount' => 471.00,
                'reference_code' => 'Rome Reference 3',
                'currency_code' => 'Rome Currency 3'
            ]
        );
        RetailAnalyticsCash::query()->updateOrCreate(
            ['money_title' => 'Retail Analytics cash 4 · Nolan Moreau · Metrolane'],
            [
                'money_title' => 'Retail Analytics cash 4 · Nolan Moreau · Metrolane',
                'payer_name' => 'Nolan Moreau',
                'net_amount' => 495.00,
                'paid_amount' => 495.00,
                'reference_code' => 'Rome Reference 4',
                'currency_code' => 'Rome Currency 4'
            ]
        );
        RetailAnalyticsCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Analytics crew 1 · Elena Costa Metrolane · Metrolane'],
            [
                'crew_name' => 'Retail Analytics crew 1 · Elena Costa Metrolane · Metrolane',
                'role_title' => 'Rome Role title 1',
                'hired_on' => '2026-12-20',
                'hours_week' => 21,
                'overtime_ok' => true,
                'emergency_name' => 'Elena Costa Metrolane'
            ]
        );
        RetailAnalyticsCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Analytics crew 2 · Jonas Moreau Metrolane · Metrolane'],
            [
                'crew_name' => 'Retail Analytics crew 2 · Jonas Moreau Metrolane · Metrolane',
                'role_title' => 'Rome Role title 2',
                'hired_on' => '2026-12-21',
                'hours_week' => 26,
                'overtime_ok' => false,
                'emergency_name' => 'Jonas Moreau Metrolane'
            ]
        );
        RetailAnalyticsCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Analytics crew 3 · Ines Costa Metrolane · Metrolane'],
            [
                'crew_name' => 'Retail Analytics crew 3 · Ines Costa Metrolane · Metrolane',
                'role_title' => 'Rome Role title 3',
                'hired_on' => '2026-12-22',
                'hours_week' => 31,
                'overtime_ok' => true,
                'emergency_name' => 'Ines Costa Metrolane'
            ]
        );
        RetailAnalyticsCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Analytics crew 4 · Hugo Moreau Metrolane · Metrolane'],
            [
                'crew_name' => 'Retail Analytics crew 4 · Hugo Moreau Metrolane · Metrolane',
                'role_title' => 'Rome Role title 4',
                'hired_on' => '2026-12-23',
                'hours_week' => 36,
                'overtime_ok' => false,
                'emergency_name' => 'Hugo Moreau Metrolane'
            ]
        );
        RetailAnalyticsSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Analytics supply 1 · Greta Costa Metrolane · Metrolane'],
            [
                'supplier_name' => 'Retail Analytics supply 1 · Greta Costa Metrolane · Metrolane',
                'item_name' => 'Greta Costa Metrolane',
                'next_delivery' => '2026-12-20',
                'contact_name' => 'Greta Costa Metrolane',
                'quality_ok' => true,
                'warehouse_name' => 'Greta Costa Metrolane'
            ]
        );
        RetailAnalyticsSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Analytics supply 2 · Luca Moreau Metrolane · Metrolane'],
            [
                'supplier_name' => 'Retail Analytics supply 2 · Luca Moreau Metrolane · Metrolane',
                'item_name' => 'Luca Moreau Metrolane',
                'next_delivery' => '2026-12-21',
                'contact_name' => 'Luca Moreau Metrolane',
                'quality_ok' => false,
                'warehouse_name' => 'Luca Moreau Metrolane'
            ]
        );
        RetailAnalyticsSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Analytics supply 3 · Freya Costa Metrolane · Metrolane'],
            [
                'supplier_name' => 'Retail Analytics supply 3 · Freya Costa Metrolane · Metrolane',
                'item_name' => 'Freya Costa Metrolane',
                'next_delivery' => '2026-12-22',
                'contact_name' => 'Freya Costa Metrolane',
                'quality_ok' => true,
                'warehouse_name' => 'Freya Costa Metrolane'
            ]
        );
        RetailAnalyticsSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Analytics supply 4 · Mateo Moreau Metrolane · Metrolane'],
            [
                'supplier_name' => 'Retail Analytics supply 4 · Mateo Moreau Metrolane · Metrolane',
                'item_name' => 'Mateo Moreau Metrolane',
                'next_delivery' => '2026-12-23',
                'contact_name' => 'Mateo Moreau Metrolane',
                'quality_ok' => false,
                'warehouse_name' => 'Mateo Moreau Metrolane'
            ]
        );
        RetailAnalyticsDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Analytics diary 1 · Clara Costa Metrolane · Metrolane'],
            [
                'entry_title' => 'Retail Analytics diary 1 · Clara Costa Metrolane · Metrolane',
                'happened_on' => '2026-12-20',
                'severity' => 'info',
                'minutes_spent' => 21,
                'next_step' => 'Rome Next step 1',
                'diary_note' => 'Retail Analytics diary 1 · Clara Costa Metrolane · Metrolane is a retail row for Metrolane in Rome, Italy. The amount on this row is 456.00 EUR. It belongs on the Diary · Metrolane book and is not reused by another application.'
            ]
        );
        RetailAnalyticsDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Analytics diary 2 · Soren Moreau Metrolane · Metrolane'],
            [
                'entry_title' => 'Retail Analytics diary 2 · Soren Moreau Metrolane · Metrolane',
                'happened_on' => '2026-12-21',
                'severity' => 'watch',
                'minutes_spent' => 26,
                'next_step' => 'Rome Next step 2',
                'diary_note' => 'Retail Analytics diary 2 · Soren Moreau Metrolane · Metrolane is a retail row for Metrolane in Rome, Italy. The amount on this row is 480.00 EUR. It belongs on the Diary · Metrolane book and is not reused by another application.'
            ]
        );
        RetailAnalyticsDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Analytics diary 3 · Petra Costa Metrolane · Metrolane'],
            [
                'entry_title' => 'Retail Analytics diary 3 · Petra Costa Metrolane · Metrolane',
                'happened_on' => '2026-12-22',
                'severity' => 'act',
                'minutes_spent' => 31,
                'next_step' => 'Rome Next step 3',
                'diary_note' => 'Retail Analytics diary 3 · Petra Costa Metrolane · Metrolane is a retail row for Metrolane in Rome, Italy. The amount on this row is 504.00 EUR. It belongs on the Diary · Metrolane book and is not reused by another application.'
            ]
        );
        RetailAnalyticsDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Analytics diary 4 · Nolan Moreau Metrolane · Metrolane'],
            [
                'entry_title' => 'Retail Analytics diary 4 · Nolan Moreau Metrolane · Metrolane',
                'happened_on' => '2026-12-23',
                'severity' => 'stop',
                'minutes_spent' => 36,
                'next_step' => 'Rome Next step 4',
                'diary_note' => 'Retail Analytics diary 4 · Nolan Moreau Metrolane · Metrolane is a retail row for Metrolane in Rome, Italy. The amount on this row is 528.00 EUR. It belongs on the Diary · Metrolane book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'retail-analytics-open'],
            [
                'title' => 'How Metrolane opens Retail Analytics',
                'excerpt' => 'Metrolane keeps Retail Analytics on one screen so a retail team in Rome can see jobs, stock, and cash together.',
                'body' => 'Metrolane in Rome runs Retail Analytics from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'retail-analytics-monday'],
            [
                'title' => 'Retail Analytics Monday checklist',
                'category' => 'retail',
                'body' => 'Open Retail Analytics, then Money · Metrolane, then Diary · Metrolane. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
