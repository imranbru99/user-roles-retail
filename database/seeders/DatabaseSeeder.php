<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserRolesRetailRecord;
use App\Models\UserRolesRetailParty;
use App\Models\UserRolesRetailCash;
use App\Models\UserRolesRetailCrew;
use App\Models\UserRolesRetailSupply;
use App\Models\UserRolesRetailDiary;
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
                'name' => 'Velvetworks Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+35100000064',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@user-roles-retail.test'],
            [
                'name' => 'Elena Moreau Velvetworks',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+351000000641',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@user-roles-retail.test'],
            [
                'name' => 'Jonas Costa Velvetworks',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+351000000642',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Velvetworks',
            'legal_name' => 'Velvetworks User Roles Retail',
            'tagline' => 'User Roles Retail in Lisbon',
            'brand_color' => '#0f766e',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Portugal',
            'city' => 'Lisbon',
            'currency' => 'EUR',
            'address' => '164 Avenida da Liberdade, Lisbon, Portugal',
            'timezone' => 'Europe/Lisbon',
            'locale' => 'pt_PT',
            'company_phone' => '+35100000064',
            'company_email' => 'hello@user-roles-retail.test',
            'whatsapp' => '35100000064',
            'service_area' => 'Lisbon, Portugal',
            'tax_name' => 'IVA',
            'tax_rate' => '23',
            'invoice_prefix' => 'VELV-0064',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                UserRolesRetailRecord::query()->updateOrCreate(
            ['counter_name' => 'User Roles Retail record 1 · Elena Moreau Velvetworks · Velvetworks'],
            [
                'counter_name' => 'User Roles Retail record 1 · Elena Moreau Velvetworks · Velvetworks',
                'sku_code' => 'Lisbon SKU 1',
                'aisle_code' => 'Lisbon Aisle 1',
                'floor_note' => 'User Roles Retail record 1 · Elena Moreau Velvetworks · Velvetworks is a retail row for Velvetworks in Lisbon, Portugal. The amount on this row is 1256.00 EUR. It belongs on the User Roles Retail book and is not reused by another application.',
                'location_name' => 'Elena Moreau Velvetworks',
                'handler_name' => 'Elena Moreau Velvetworks'
            ]
        );
        UserRolesRetailRecord::query()->updateOrCreate(
            ['counter_name' => 'User Roles Retail record 2 · Jonas Costa Velvetworks · Velvetworks'],
            [
                'counter_name' => 'User Roles Retail record 2 · Jonas Costa Velvetworks · Velvetworks',
                'sku_code' => 'Lisbon SKU 2',
                'aisle_code' => 'Lisbon Aisle 2',
                'floor_note' => 'User Roles Retail record 2 · Jonas Costa Velvetworks · Velvetworks is a retail row for Velvetworks in Lisbon, Portugal. The amount on this row is 1280.00 EUR. It belongs on the User Roles Retail book and is not reused by another application.',
                'location_name' => 'Jonas Costa Velvetworks',
                'handler_name' => 'Jonas Costa Velvetworks'
            ]
        );
        UserRolesRetailRecord::query()->updateOrCreate(
            ['counter_name' => 'User Roles Retail record 3 · Ines Moreau Velvetworks · Velvetworks'],
            [
                'counter_name' => 'User Roles Retail record 3 · Ines Moreau Velvetworks · Velvetworks',
                'sku_code' => 'Lisbon SKU 3',
                'aisle_code' => 'Lisbon Aisle 3',
                'floor_note' => 'User Roles Retail record 3 · Ines Moreau Velvetworks · Velvetworks is a retail row for Velvetworks in Lisbon, Portugal. The amount on this row is 1304.00 EUR. It belongs on the User Roles Retail book and is not reused by another application.',
                'location_name' => 'Ines Moreau Velvetworks',
                'handler_name' => 'Ines Moreau Velvetworks'
            ]
        );
        UserRolesRetailRecord::query()->updateOrCreate(
            ['counter_name' => 'User Roles Retail record 4 · Hugo Costa Velvetworks · Velvetworks'],
            [
                'counter_name' => 'User Roles Retail record 4 · Hugo Costa Velvetworks · Velvetworks',
                'sku_code' => 'Lisbon SKU 4',
                'aisle_code' => 'Lisbon Aisle 4',
                'floor_note' => 'User Roles Retail record 4 · Hugo Costa Velvetworks · Velvetworks is a retail row for Velvetworks in Lisbon, Portugal. The amount on this row is 1328.00 EUR. It belongs on the User Roles Retail book and is not reused by another application.',
                'location_name' => 'Hugo Costa Velvetworks',
                'handler_name' => 'Hugo Costa Velvetworks'
            ]
        );
        UserRolesRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'User Roles Retail party 1 · Greta Moreau Velvetworks · Velvetworks'],
            [
                'shopper_name' => 'User Roles Retail party 1 · Greta Moreau Velvetworks · Velvetworks',
                'loyalty_code' => 'Lisbon Loyalty code 1',
                'visit_count' => 66,
                'last_visit_on' => '2026-12-11',
                'account_note' => 'User Roles Retail party 1 · Greta Moreau Velvetworks · Velvetworks is a retail row for Velvetworks in Lisbon, Portugal. The amount on this row is 1267.00 EUR. It belongs on the Accounts · User Roles Retail book and is not reused by another application.',
                'condition_note' => 'User Roles Retail party 1 · Greta Moreau Velvetworks · Velvetworks is a retail row for Velvetworks in Lisbon, Portugal. The amount on this row is 1267.00 EUR. It belongs on the Accounts · User Roles Retail book and is not reused by another application.'
            ]
        );
        UserRolesRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'User Roles Retail party 2 · Luca Costa Velvetworks · Velvetworks'],
            [
                'shopper_name' => 'User Roles Retail party 2 · Luca Costa Velvetworks · Velvetworks',
                'loyalty_code' => 'Lisbon Loyalty code 2',
                'visit_count' => 71,
                'last_visit_on' => '2026-12-12',
                'account_note' => 'User Roles Retail party 2 · Luca Costa Velvetworks · Velvetworks is a retail row for Velvetworks in Lisbon, Portugal. The amount on this row is 1291.00 EUR. It belongs on the Accounts · User Roles Retail book and is not reused by another application.',
                'condition_note' => 'User Roles Retail party 2 · Luca Costa Velvetworks · Velvetworks is a retail row for Velvetworks in Lisbon, Portugal. The amount on this row is 1291.00 EUR. It belongs on the Accounts · User Roles Retail book and is not reused by another application.'
            ]
        );
        UserRolesRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'User Roles Retail party 3 · Freya Moreau Velvetworks · Velvetworks'],
            [
                'shopper_name' => 'User Roles Retail party 3 · Freya Moreau Velvetworks · Velvetworks',
                'loyalty_code' => 'Lisbon Loyalty code 3',
                'visit_count' => 76,
                'last_visit_on' => '2026-12-13',
                'account_note' => 'User Roles Retail party 3 · Freya Moreau Velvetworks · Velvetworks is a retail row for Velvetworks in Lisbon, Portugal. The amount on this row is 1315.00 EUR. It belongs on the Accounts · User Roles Retail book and is not reused by another application.',
                'condition_note' => 'User Roles Retail party 3 · Freya Moreau Velvetworks · Velvetworks is a retail row for Velvetworks in Lisbon, Portugal. The amount on this row is 1315.00 EUR. It belongs on the Accounts · User Roles Retail book and is not reused by another application.'
            ]
        );
        UserRolesRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'User Roles Retail party 4 · Mateo Costa Velvetworks · Velvetworks'],
            [
                'shopper_name' => 'User Roles Retail party 4 · Mateo Costa Velvetworks · Velvetworks',
                'loyalty_code' => 'Lisbon Loyalty code 4',
                'visit_count' => 81,
                'last_visit_on' => '2026-12-14',
                'account_note' => 'User Roles Retail party 4 · Mateo Costa Velvetworks · Velvetworks is a retail row for Velvetworks in Lisbon, Portugal. The amount on this row is 1339.00 EUR. It belongs on the Accounts · User Roles Retail book and is not reused by another application.',
                'condition_note' => 'User Roles Retail party 4 · Mateo Costa Velvetworks · Velvetworks is a retail row for Velvetworks in Lisbon, Portugal. The amount on this row is 1339.00 EUR. It belongs on the Accounts · User Roles Retail book and is not reused by another application.'
            ]
        );
        UserRolesRetailCash::query()->updateOrCreate(
            ['money_title' => 'User Roles Retail cash 1 · Clara Moreau Velvetworks · Velvetworks'],
            [
                'money_title' => 'User Roles Retail cash 1 · Clara Moreau Velvetworks · Velvetworks',
                'issued_on' => '2026-12-11',
                'net_amount' => 1278.00,
                'money_state' => 'draft',
                'reference_code' => 'Lisbon Reference 1',
                'late_fee' => 1278.00
            ]
        );
        UserRolesRetailCash::query()->updateOrCreate(
            ['money_title' => 'User Roles Retail cash 2 · Soren Costa Velvetworks · Velvetworks'],
            [
                'money_title' => 'User Roles Retail cash 2 · Soren Costa Velvetworks · Velvetworks',
                'issued_on' => '2026-12-12',
                'net_amount' => 1302.00,
                'money_state' => 'sent',
                'reference_code' => 'Lisbon Reference 2',
                'late_fee' => 1302.00
            ]
        );
        UserRolesRetailCash::query()->updateOrCreate(
            ['money_title' => 'User Roles Retail cash 3 · Petra Moreau Velvetworks · Velvetworks'],
            [
                'money_title' => 'User Roles Retail cash 3 · Petra Moreau Velvetworks · Velvetworks',
                'issued_on' => '2026-12-13',
                'net_amount' => 1326.00,
                'money_state' => 'partial',
                'reference_code' => 'Lisbon Reference 3',
                'late_fee' => 1326.00
            ]
        );
        UserRolesRetailCash::query()->updateOrCreate(
            ['money_title' => 'User Roles Retail cash 4 · Nolan Costa Velvetworks · Velvetworks'],
            [
                'money_title' => 'User Roles Retail cash 4 · Nolan Costa Velvetworks · Velvetworks',
                'issued_on' => '2026-12-14',
                'net_amount' => 1350.00,
                'money_state' => 'paid',
                'reference_code' => 'Lisbon Reference 4',
                'late_fee' => 1350.00
            ]
        );
        UserRolesRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'User Roles Retail crew 1 · Elena Moreau Velvetworks · Velvetworks'],
            [
                'crew_name' => 'User Roles Retail crew 1 · Elena Moreau Velvetworks · Velvetworks',
                'shift_name' => 'open',
                'hired_on' => '2026-12-11',
                'station_name' => 'Elena Moreau Velvetworks',
                'overtime_ok' => true,
                'language_name' => 'Elena Moreau Velvetworks'
            ]
        );
        UserRolesRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'User Roles Retail crew 2 · Jonas Costa Velvetworks · Velvetworks'],
            [
                'crew_name' => 'User Roles Retail crew 2 · Jonas Costa Velvetworks · Velvetworks',
                'shift_name' => 'mid',
                'hired_on' => '2026-12-12',
                'station_name' => 'Jonas Costa Velvetworks',
                'overtime_ok' => false,
                'language_name' => 'Jonas Costa Velvetworks'
            ]
        );
        UserRolesRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'User Roles Retail crew 3 · Ines Moreau Velvetworks · Velvetworks'],
            [
                'crew_name' => 'User Roles Retail crew 3 · Ines Moreau Velvetworks · Velvetworks',
                'shift_name' => 'close',
                'hired_on' => '2026-12-13',
                'station_name' => 'Ines Moreau Velvetworks',
                'overtime_ok' => true,
                'language_name' => 'Ines Moreau Velvetworks'
            ]
        );
        UserRolesRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'User Roles Retail crew 4 · Hugo Costa Velvetworks · Velvetworks'],
            [
                'crew_name' => 'User Roles Retail crew 4 · Hugo Costa Velvetworks · Velvetworks',
                'shift_name' => 'night',
                'hired_on' => '2026-12-14',
                'station_name' => 'Hugo Costa Velvetworks',
                'overtime_ok' => false,
                'language_name' => 'Hugo Costa Velvetworks'
            ]
        );
        UserRolesRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'User Roles Retail supply 1 · Greta Moreau Velvetworks · Velvetworks'],
            [
                'supplier_name' => 'User Roles Retail supply 1 · Greta Moreau Velvetworks · Velvetworks',
                'sku_code' => 'Lisbon Supplier SKU 1',
                'preferred' => true,
                'contact_name' => 'Greta Moreau Velvetworks',
                'min_order' => 66,
                'currency_code' => 'Lisbon Currency 1'
            ]
        );
        UserRolesRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'User Roles Retail supply 2 · Luca Costa Velvetworks · Velvetworks'],
            [
                'supplier_name' => 'User Roles Retail supply 2 · Luca Costa Velvetworks · Velvetworks',
                'sku_code' => 'Lisbon Supplier SKU 2',
                'preferred' => false,
                'contact_name' => 'Luca Costa Velvetworks',
                'min_order' => 71,
                'currency_code' => 'Lisbon Currency 2'
            ]
        );
        UserRolesRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'User Roles Retail supply 3 · Freya Moreau Velvetworks · Velvetworks'],
            [
                'supplier_name' => 'User Roles Retail supply 3 · Freya Moreau Velvetworks · Velvetworks',
                'sku_code' => 'Lisbon Supplier SKU 3',
                'preferred' => true,
                'contact_name' => 'Freya Moreau Velvetworks',
                'min_order' => 76,
                'currency_code' => 'Lisbon Currency 3'
            ]
        );
        UserRolesRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'User Roles Retail supply 4 · Mateo Costa Velvetworks · Velvetworks'],
            [
                'supplier_name' => 'User Roles Retail supply 4 · Mateo Costa Velvetworks · Velvetworks',
                'sku_code' => 'Lisbon Supplier SKU 4',
                'preferred' => false,
                'contact_name' => 'Mateo Costa Velvetworks',
                'min_order' => 81,
                'currency_code' => 'Lisbon Currency 4'
            ]
        );
        UserRolesRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'User Roles Retail diary 1 · Clara Moreau Velvetworks · Velvetworks'],
            [
                'entry_title' => 'User Roles Retail diary 1 · Clara Moreau Velvetworks · Velvetworks',
                'owner_name' => 'Clara Moreau Velvetworks',
                'location_name' => 'Clara Moreau Velvetworks',
                'follow_up_on' => '2026-12-11',
                'entry_body' => 'User Roles Retail diary 1 · Clara Moreau Velvetworks · Velvetworks is a retail row for Velvetworks in Lisbon, Portugal. The amount on this row is 1311.00 EUR. It belongs on the Diary · Velvetworks book and is not reused by another application.',
                'witness_name' => 'Clara Moreau Velvetworks'
            ]
        );
        UserRolesRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'User Roles Retail diary 2 · Soren Costa Velvetworks · Velvetworks'],
            [
                'entry_title' => 'User Roles Retail diary 2 · Soren Costa Velvetworks · Velvetworks',
                'owner_name' => 'Soren Costa Velvetworks',
                'location_name' => 'Soren Costa Velvetworks',
                'follow_up_on' => '2026-12-12',
                'entry_body' => 'User Roles Retail diary 2 · Soren Costa Velvetworks · Velvetworks is a retail row for Velvetworks in Lisbon, Portugal. The amount on this row is 1335.00 EUR. It belongs on the Diary · Velvetworks book and is not reused by another application.',
                'witness_name' => 'Soren Costa Velvetworks'
            ]
        );
        UserRolesRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'User Roles Retail diary 3 · Petra Moreau Velvetworks · Velvetworks'],
            [
                'entry_title' => 'User Roles Retail diary 3 · Petra Moreau Velvetworks · Velvetworks',
                'owner_name' => 'Petra Moreau Velvetworks',
                'location_name' => 'Petra Moreau Velvetworks',
                'follow_up_on' => '2026-12-13',
                'entry_body' => 'User Roles Retail diary 3 · Petra Moreau Velvetworks · Velvetworks is a retail row for Velvetworks in Lisbon, Portugal. The amount on this row is 1359.00 EUR. It belongs on the Diary · Velvetworks book and is not reused by another application.',
                'witness_name' => 'Petra Moreau Velvetworks'
            ]
        );
        UserRolesRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'User Roles Retail diary 4 · Nolan Costa Velvetworks · Velvetworks'],
            [
                'entry_title' => 'User Roles Retail diary 4 · Nolan Costa Velvetworks · Velvetworks',
                'owner_name' => 'Nolan Costa Velvetworks',
                'location_name' => 'Nolan Costa Velvetworks',
                'follow_up_on' => '2026-12-14',
                'entry_body' => 'User Roles Retail diary 4 · Nolan Costa Velvetworks · Velvetworks is a retail row for Velvetworks in Lisbon, Portugal. The amount on this row is 1383.00 EUR. It belongs on the Diary · Velvetworks book and is not reused by another application.',
                'witness_name' => 'Nolan Costa Velvetworks'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'user-roles-retail-open'],
            [
                'title' => 'How Velvetworks opens User Roles Retail',
                'excerpt' => 'Velvetworks in Lisbon: For retail in Lisbon, Velvetworks uses User Roles Retail instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Velvetworks in Lisbon runs User Roles Retail from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'user-roles-retail-monday'],
            [
                'title' => 'User Roles Retail Monday checklist',
                'category' => 'retail',
                'body' => 'Open User Roles Retail, then Money · Velvetworks, then Diary · Velvetworks. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
