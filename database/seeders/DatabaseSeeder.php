<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PurchaseOrderFoodRecord;
use App\Models\PurchaseOrderFoodParty;
use App\Models\PurchaseOrderFoodCash;
use App\Models\PurchaseOrderFoodCrew;
use App\Models\PurchaseOrderFoodSupply;
use App\Models\PurchaseOrderFoodDiary;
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
                'name' => 'Copperdesk Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4900000107',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@purchase-order-food.test'],
            [
                'name' => 'Elena Vogel Copperdesk',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+49000001071',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@purchase-order-food.test'],
            [
                'name' => 'Jonas Novak Copperdesk',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+49000001072',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Copperdesk',
            'legal_name' => 'Copperdesk Purchase Order Food',
            'tagline' => 'Purchase Order Food in Berlin',
            'brand_color' => '#be123c',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Germany',
            'city' => 'Berlin',
            'currency' => 'EUR',
            'address' => '207 Friedrichstrasse, Berlin, Germany',
            'timezone' => 'Europe/Berlin',
            'locale' => 'de_DE',
            'company_phone' => '+4900000107',
            'company_email' => 'hello@purchase-order-food.test',
            'whatsapp' => '4900000107',
            'service_area' => 'Berlin, Germany',
            'tax_name' => 'MwSt',
            'tax_rate' => '19',
            'invoice_prefix' => 'COPP-0107',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                PurchaseOrderFoodRecord::query()->updateOrCreate(
            ['po_number' => 'Purchase Order Food record 1 · Elena Vogel Copperdesk · Copperdesk'],
            [
                'po_number' => 'Purchase Order Food record 1 · Elena Vogel Copperdesk · Copperdesk',
                'vendor_name' => 'Elena Vogel Copperdesk',
                'needed_by' => '2026-12-27',
                'po_state' => 'draft',
                'ticket_no' => 'Berlin Ticket 1',
                'table_code' => 'Berlin Table 1'
            ]
        );
        PurchaseOrderFoodRecord::query()->updateOrCreate(
            ['po_number' => 'Purchase Order Food record 2 · Jonas Novak Copperdesk · Copperdesk'],
            [
                'po_number' => 'Purchase Order Food record 2 · Jonas Novak Copperdesk · Copperdesk',
                'vendor_name' => 'Jonas Novak Copperdesk',
                'needed_by' => '2026-12-01',
                'po_state' => 'sent',
                'ticket_no' => 'Berlin Ticket 2',
                'table_code' => 'Berlin Table 2'
            ]
        );
        PurchaseOrderFoodRecord::query()->updateOrCreate(
            ['po_number' => 'Purchase Order Food record 3 · Ines Vogel Copperdesk · Copperdesk'],
            [
                'po_number' => 'Purchase Order Food record 3 · Ines Vogel Copperdesk · Copperdesk',
                'vendor_name' => 'Ines Vogel Copperdesk',
                'needed_by' => '2026-12-02',
                'po_state' => 'partial',
                'ticket_no' => 'Berlin Ticket 3',
                'table_code' => 'Berlin Table 3'
            ]
        );
        PurchaseOrderFoodRecord::query()->updateOrCreate(
            ['po_number' => 'Purchase Order Food record 4 · Hugo Novak Copperdesk · Copperdesk'],
            [
                'po_number' => 'Purchase Order Food record 4 · Hugo Novak Copperdesk · Copperdesk',
                'vendor_name' => 'Hugo Novak Copperdesk',
                'needed_by' => '2026-12-03',
                'po_state' => 'received',
                'ticket_no' => 'Berlin Ticket 4',
                'table_code' => 'Berlin Table 4'
            ]
        );
        PurchaseOrderFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Purchase Order Food party 1 · Greta Vogel Copperdesk · Copperdesk'],
            [
                'guest_name' => 'Purchase Order Food party 1 · Greta Vogel Copperdesk · Copperdesk',
                'favourite_dish' => 'Berlin Favourite dish 1',
                'cover_count' => 19,
                'guest_note' => 'Purchase Order Food party 1 · Greta Vogel Copperdesk · Copperdesk is a restaurant row for Copperdesk in Berlin, Germany. The amount on this row is 2084.00 EUR. It belongs on the Accounts · Purchase Order Food book and is not reused by another application.',
                'since_on' => '2026-12-27',
                'priority_band' => 'low'
            ]
        );
        PurchaseOrderFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Purchase Order Food party 2 · Luca Novak Copperdesk · Copperdesk'],
            [
                'guest_name' => 'Purchase Order Food party 2 · Luca Novak Copperdesk · Copperdesk',
                'favourite_dish' => 'Berlin Favourite dish 2',
                'cover_count' => 24,
                'guest_note' => 'Purchase Order Food party 2 · Luca Novak Copperdesk · Copperdesk is a restaurant row for Copperdesk in Berlin, Germany. The amount on this row is 2108.00 EUR. It belongs on the Accounts · Purchase Order Food book and is not reused by another application.',
                'since_on' => '2026-12-01',
                'priority_band' => 'normal'
            ]
        );
        PurchaseOrderFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Purchase Order Food party 3 · Freya Vogel Copperdesk · Copperdesk'],
            [
                'guest_name' => 'Purchase Order Food party 3 · Freya Vogel Copperdesk · Copperdesk',
                'favourite_dish' => 'Berlin Favourite dish 3',
                'cover_count' => 29,
                'guest_note' => 'Purchase Order Food party 3 · Freya Vogel Copperdesk · Copperdesk is a restaurant row for Copperdesk in Berlin, Germany. The amount on this row is 2132.00 EUR. It belongs on the Accounts · Purchase Order Food book and is not reused by another application.',
                'since_on' => '2026-12-02',
                'priority_band' => 'high'
            ]
        );
        PurchaseOrderFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Purchase Order Food party 4 · Mateo Novak Copperdesk · Copperdesk'],
            [
                'guest_name' => 'Purchase Order Food party 4 · Mateo Novak Copperdesk · Copperdesk',
                'favourite_dish' => 'Berlin Favourite dish 4',
                'cover_count' => 34,
                'guest_note' => 'Purchase Order Food party 4 · Mateo Novak Copperdesk · Copperdesk is a restaurant row for Copperdesk in Berlin, Germany. The amount on this row is 2156.00 EUR. It belongs on the Accounts · Purchase Order Food book and is not reused by another application.',
                'since_on' => '2026-12-03',
                'priority_band' => 'urgent'
            ]
        );
        PurchaseOrderFoodCash::query()->updateOrCreate(
            ['money_title' => 'Purchase Order Food cash 1 · Clara Vogel Copperdesk · Copperdesk'],
            [
                'money_title' => 'Purchase Order Food cash 1 · Clara Vogel Copperdesk · Copperdesk',
                'due_on' => '2026-12-27',
                'paid_amount' => 2095.00,
                'reference_code' => 'Berlin Reference 1',
                'approved_flag' => true,
                'money_note' => 'Purchase Order Food cash 1 · Clara Vogel Copperdesk · Copperdesk is a restaurant row for Copperdesk in Berlin, Germany. The amount on this row is 2095.00 EUR. It belongs on the Money · Copperdesk book and is not reused by another application.'
            ]
        );
        PurchaseOrderFoodCash::query()->updateOrCreate(
            ['money_title' => 'Purchase Order Food cash 2 · Soren Novak Copperdesk · Copperdesk'],
            [
                'money_title' => 'Purchase Order Food cash 2 · Soren Novak Copperdesk · Copperdesk',
                'due_on' => '2026-12-01',
                'paid_amount' => 2119.00,
                'reference_code' => 'Berlin Reference 2',
                'approved_flag' => false,
                'money_note' => 'Purchase Order Food cash 2 · Soren Novak Copperdesk · Copperdesk is a restaurant row for Copperdesk in Berlin, Germany. The amount on this row is 2119.00 EUR. It belongs on the Money · Copperdesk book and is not reused by another application.'
            ]
        );
        PurchaseOrderFoodCash::query()->updateOrCreate(
            ['money_title' => 'Purchase Order Food cash 3 · Petra Vogel Copperdesk · Copperdesk'],
            [
                'money_title' => 'Purchase Order Food cash 3 · Petra Vogel Copperdesk · Copperdesk',
                'due_on' => '2026-12-02',
                'paid_amount' => 2143.00,
                'reference_code' => 'Berlin Reference 3',
                'approved_flag' => true,
                'money_note' => 'Purchase Order Food cash 3 · Petra Vogel Copperdesk · Copperdesk is a restaurant row for Copperdesk in Berlin, Germany. The amount on this row is 2143.00 EUR. It belongs on the Money · Copperdesk book and is not reused by another application.'
            ]
        );
        PurchaseOrderFoodCash::query()->updateOrCreate(
            ['money_title' => 'Purchase Order Food cash 4 · Nolan Novak Copperdesk · Copperdesk'],
            [
                'money_title' => 'Purchase Order Food cash 4 · Nolan Novak Copperdesk · Copperdesk',
                'due_on' => '2026-12-03',
                'paid_amount' => 2167.00,
                'reference_code' => 'Berlin Reference 4',
                'approved_flag' => false,
                'money_note' => 'Purchase Order Food cash 4 · Nolan Novak Copperdesk · Copperdesk is a restaurant row for Copperdesk in Berlin, Germany. The amount on this row is 2167.00 EUR. It belongs on the Money · Copperdesk book and is not reused by another application.'
            ]
        );
        PurchaseOrderFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Purchase Order Food crew 1 · Elena Vogel Copperdesk · Copperdesk'],
            [
                'crew_name' => 'Purchase Order Food crew 1 · Elena Vogel Copperdesk · Copperdesk',
                'hourly_rate' => 2106.00,
                'skill_name' => 'Elena Vogel Copperdesk',
                'crew_note' => 'Purchase Order Food crew 1 · Elena Vogel Copperdesk · Copperdesk is a restaurant row for Copperdesk in Berlin, Germany. The amount on this row is 2106.00 EUR. It belongs on the Crew · Berlin book and is not reused by another application.',
                'emergency_name' => 'Elena Vogel Copperdesk',
                'language_name' => 'Elena Vogel Copperdesk'
            ]
        );
        PurchaseOrderFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Purchase Order Food crew 2 · Jonas Novak Copperdesk · Copperdesk'],
            [
                'crew_name' => 'Purchase Order Food crew 2 · Jonas Novak Copperdesk · Copperdesk',
                'hourly_rate' => 2130.00,
                'skill_name' => 'Jonas Novak Copperdesk',
                'crew_note' => 'Purchase Order Food crew 2 · Jonas Novak Copperdesk · Copperdesk is a restaurant row for Copperdesk in Berlin, Germany. The amount on this row is 2130.00 EUR. It belongs on the Crew · Berlin book and is not reused by another application.',
                'emergency_name' => 'Jonas Novak Copperdesk',
                'language_name' => 'Jonas Novak Copperdesk'
            ]
        );
        PurchaseOrderFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Purchase Order Food crew 3 · Ines Vogel Copperdesk · Copperdesk'],
            [
                'crew_name' => 'Purchase Order Food crew 3 · Ines Vogel Copperdesk · Copperdesk',
                'hourly_rate' => 2154.00,
                'skill_name' => 'Ines Vogel Copperdesk',
                'crew_note' => 'Purchase Order Food crew 3 · Ines Vogel Copperdesk · Copperdesk is a restaurant row for Copperdesk in Berlin, Germany. The amount on this row is 2154.00 EUR. It belongs on the Crew · Berlin book and is not reused by another application.',
                'emergency_name' => 'Ines Vogel Copperdesk',
                'language_name' => 'Ines Vogel Copperdesk'
            ]
        );
        PurchaseOrderFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Purchase Order Food crew 4 · Hugo Novak Copperdesk · Copperdesk'],
            [
                'crew_name' => 'Purchase Order Food crew 4 · Hugo Novak Copperdesk · Copperdesk',
                'hourly_rate' => 2178.00,
                'skill_name' => 'Hugo Novak Copperdesk',
                'crew_note' => 'Purchase Order Food crew 4 · Hugo Novak Copperdesk · Copperdesk is a restaurant row for Copperdesk in Berlin, Germany. The amount on this row is 2178.00 EUR. It belongs on the Crew · Berlin book and is not reused by another application.',
                'emergency_name' => 'Hugo Novak Copperdesk',
                'language_name' => 'Hugo Novak Copperdesk'
            ]
        );
        PurchaseOrderFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'Purchase Order Food supply 1 · Greta Vogel Copperdesk · Copperdesk'],
            [
                'supplier_name' => 'Purchase Order Food supply 1 · Greta Vogel Copperdesk · Copperdesk',
                'last_cost' => 2117.00,
                'lead_days' => 19,
                'quality_ok' => true,
                'tax_number' => 'Berlin Tax number 1',
                'currency_code' => 'Berlin Currency 1'
            ]
        );
        PurchaseOrderFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'Purchase Order Food supply 2 · Luca Novak Copperdesk · Copperdesk'],
            [
                'supplier_name' => 'Purchase Order Food supply 2 · Luca Novak Copperdesk · Copperdesk',
                'last_cost' => 2141.00,
                'lead_days' => 24,
                'quality_ok' => false,
                'tax_number' => 'Berlin Tax number 2',
                'currency_code' => 'Berlin Currency 2'
            ]
        );
        PurchaseOrderFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'Purchase Order Food supply 3 · Freya Vogel Copperdesk · Copperdesk'],
            [
                'supplier_name' => 'Purchase Order Food supply 3 · Freya Vogel Copperdesk · Copperdesk',
                'last_cost' => 2165.00,
                'lead_days' => 29,
                'quality_ok' => true,
                'tax_number' => 'Berlin Tax number 3',
                'currency_code' => 'Berlin Currency 3'
            ]
        );
        PurchaseOrderFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'Purchase Order Food supply 4 · Mateo Novak Copperdesk · Copperdesk'],
            [
                'supplier_name' => 'Purchase Order Food supply 4 · Mateo Novak Copperdesk · Copperdesk',
                'last_cost' => 2189.00,
                'lead_days' => 34,
                'quality_ok' => false,
                'tax_number' => 'Berlin Tax number 4',
                'currency_code' => 'Berlin Currency 4'
            ]
        );
        PurchaseOrderFoodDiary::query()->updateOrCreate(
            ['entry_title' => 'Purchase Order Food diary 1 · Clara Vogel Copperdesk · Copperdesk'],
            [
                'entry_title' => 'Purchase Order Food diary 1 · Clara Vogel Copperdesk · Copperdesk',
                'location_name' => 'Clara Vogel Copperdesk',
                'entry_body' => 'Purchase Order Food diary 1 · Clara Vogel Copperdesk · Copperdesk is a restaurant row for Copperdesk in Berlin, Germany. The amount on this row is 2128.00 EUR. It belongs on the Diary · Copperdesk book and is not reused by another application.',
                'attachment_ref' => 'Berlin File reference 1',
                'cost_impact' => 2128.00,
                'diary_note' => 'Purchase Order Food diary 1 · Clara Vogel Copperdesk · Copperdesk is a restaurant row for Copperdesk in Berlin, Germany. The amount on this row is 2128.00 EUR. It belongs on the Diary · Copperdesk book and is not reused by another application.'
            ]
        );
        PurchaseOrderFoodDiary::query()->updateOrCreate(
            ['entry_title' => 'Purchase Order Food diary 2 · Soren Novak Copperdesk · Copperdesk'],
            [
                'entry_title' => 'Purchase Order Food diary 2 · Soren Novak Copperdesk · Copperdesk',
                'location_name' => 'Soren Novak Copperdesk',
                'entry_body' => 'Purchase Order Food diary 2 · Soren Novak Copperdesk · Copperdesk is a restaurant row for Copperdesk in Berlin, Germany. The amount on this row is 2152.00 EUR. It belongs on the Diary · Copperdesk book and is not reused by another application.',
                'attachment_ref' => 'Berlin File reference 2',
                'cost_impact' => 2152.00,
                'diary_note' => 'Purchase Order Food diary 2 · Soren Novak Copperdesk · Copperdesk is a restaurant row for Copperdesk in Berlin, Germany. The amount on this row is 2152.00 EUR. It belongs on the Diary · Copperdesk book and is not reused by another application.'
            ]
        );
        PurchaseOrderFoodDiary::query()->updateOrCreate(
            ['entry_title' => 'Purchase Order Food diary 3 · Petra Vogel Copperdesk · Copperdesk'],
            [
                'entry_title' => 'Purchase Order Food diary 3 · Petra Vogel Copperdesk · Copperdesk',
                'location_name' => 'Petra Vogel Copperdesk',
                'entry_body' => 'Purchase Order Food diary 3 · Petra Vogel Copperdesk · Copperdesk is a restaurant row for Copperdesk in Berlin, Germany. The amount on this row is 2176.00 EUR. It belongs on the Diary · Copperdesk book and is not reused by another application.',
                'attachment_ref' => 'Berlin File reference 3',
                'cost_impact' => 2176.00,
                'diary_note' => 'Purchase Order Food diary 3 · Petra Vogel Copperdesk · Copperdesk is a restaurant row for Copperdesk in Berlin, Germany. The amount on this row is 2176.00 EUR. It belongs on the Diary · Copperdesk book and is not reused by another application.'
            ]
        );
        PurchaseOrderFoodDiary::query()->updateOrCreate(
            ['entry_title' => 'Purchase Order Food diary 4 · Nolan Novak Copperdesk · Copperdesk'],
            [
                'entry_title' => 'Purchase Order Food diary 4 · Nolan Novak Copperdesk · Copperdesk',
                'location_name' => 'Nolan Novak Copperdesk',
                'entry_body' => 'Purchase Order Food diary 4 · Nolan Novak Copperdesk · Copperdesk is a restaurant row for Copperdesk in Berlin, Germany. The amount on this row is 2200.00 EUR. It belongs on the Diary · Copperdesk book and is not reused by another application.',
                'attachment_ref' => 'Berlin File reference 4',
                'cost_impact' => 2200.00,
                'diary_note' => 'Purchase Order Food diary 4 · Nolan Novak Copperdesk · Copperdesk is a restaurant row for Copperdesk in Berlin, Germany. The amount on this row is 2200.00 EUR. It belongs on the Diary · Copperdesk book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'purchase-order-food-open'],
            [
                'title' => 'How Copperdesk opens Purchase Order Food',
                'excerpt' => 'Copperdesk keeps Purchase Order Food on one screen so a restaurant team in Berlin can see jobs, stock, and cash together.',
                'body' => 'Copperdesk in Berlin runs Purchase Order Food from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'purchase-order-food-monday'],
            [
                'title' => 'Purchase Order Food Monday checklist',
                'category' => 'restaurant',
                'body' => 'Open Purchase Order Food, then Money · Copperdesk, then Diary · Copperdesk. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
