<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RetailKpiTrackerRecord;
use App\Models\RetailKpiTrackerParty;
use App\Models\RetailKpiTrackerCash;
use App\Models\RetailKpiTrackerCrew;
use App\Models\RetailKpiTrackerSupply;
use App\Models\RetailKpiTrackerDiary;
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
                'name' => 'Primeworks Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4600000067',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@retail-kpi-tracker.test'],
            [
                'name' => 'Elena Vogel Primeworks',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+46000000671',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@retail-kpi-tracker.test'],
            [
                'name' => 'Jonas Novak Primeworks',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+46000000672',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Primeworks',
            'legal_name' => 'Primeworks Retail KPI Tracker',
            'tagline' => 'Retail KPI Tracker in Stockholm',
            'brand_color' => '#b45309',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Sweden',
            'city' => 'Stockholm',
            'currency' => 'SEK',
            'address' => '167 Drottninggatan, Stockholm, Sweden',
            'timezone' => 'Europe/Stockholm',
            'locale' => 'sv_SE',
            'company_phone' => '+4600000067',
            'company_email' => 'hello@retail-kpi-tracker.test',
            'whatsapp' => '4600000067',
            'service_area' => 'Stockholm, Sweden',
            'tax_name' => 'Moms',
            'tax_rate' => '25',
            'invoice_prefix' => 'PRIM-0067',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                RetailKpiTrackerRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail KPI Tracker record 1 · Elena Vogel Primeworks · Primeworks'],
            [
                'counter_name' => 'Retail KPI Tracker record 1 · Elena Vogel Primeworks · Primeworks',
                'sku_code' => 'Stockholm SKU 1',
                'aisle_code' => 'Stockholm Aisle 1',
                'floor_note' => 'Retail KPI Tracker record 1 · Elena Vogel Primeworks · Primeworks is a retail row for Primeworks in Stockholm, Sweden. The amount on this row is 1313.00 SEK. It belongs on the Retail KPI Tracker book and is not reused by another application.',
                'window_start' => '2026-12-14 08:15:00',
                'source_name' => 'Elena Vogel Primeworks'
            ]
        );
        RetailKpiTrackerRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail KPI Tracker record 2 · Jonas Novak Primeworks · Primeworks'],
            [
                'counter_name' => 'Retail KPI Tracker record 2 · Jonas Novak Primeworks · Primeworks',
                'sku_code' => 'Stockholm SKU 2',
                'aisle_code' => 'Stockholm Aisle 2',
                'floor_note' => 'Retail KPI Tracker record 2 · Jonas Novak Primeworks · Primeworks is a retail row for Primeworks in Stockholm, Sweden. The amount on this row is 1337.00 SEK. It belongs on the Retail KPI Tracker book and is not reused by another application.',
                'window_start' => '2026-12-15 09:15:00',
                'source_name' => 'Jonas Novak Primeworks'
            ]
        );
        RetailKpiTrackerRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail KPI Tracker record 3 · Ines Vogel Primeworks · Primeworks'],
            [
                'counter_name' => 'Retail KPI Tracker record 3 · Ines Vogel Primeworks · Primeworks',
                'sku_code' => 'Stockholm SKU 3',
                'aisle_code' => 'Stockholm Aisle 3',
                'floor_note' => 'Retail KPI Tracker record 3 · Ines Vogel Primeworks · Primeworks is a retail row for Primeworks in Stockholm, Sweden. The amount on this row is 1361.00 SEK. It belongs on the Retail KPI Tracker book and is not reused by another application.',
                'window_start' => '2026-12-16 10:15:00',
                'source_name' => 'Ines Vogel Primeworks'
            ]
        );
        RetailKpiTrackerRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail KPI Tracker record 4 · Hugo Novak Primeworks · Primeworks'],
            [
                'counter_name' => 'Retail KPI Tracker record 4 · Hugo Novak Primeworks · Primeworks',
                'sku_code' => 'Stockholm SKU 4',
                'aisle_code' => 'Stockholm Aisle 4',
                'floor_note' => 'Retail KPI Tracker record 4 · Hugo Novak Primeworks · Primeworks is a retail row for Primeworks in Stockholm, Sweden. The amount on this row is 1385.00 SEK. It belongs on the Retail KPI Tracker book and is not reused by another application.',
                'window_start' => '2026-12-17 11:15:00',
                'source_name' => 'Hugo Novak Primeworks'
            ]
        );
        RetailKpiTrackerParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail KPI Tracker party 1 · Greta Vogel Primeworks · Primeworks'],
            [
                'shopper_name' => 'Retail KPI Tracker party 1 · Greta Vogel Primeworks · Primeworks',
                'loyalty_code' => 'Stockholm Loyalty code 1',
                'visit_count' => 69,
                'last_visit_on' => '2026-12-14',
                'opened_on' => '2026-12-14',
                'balance_due' => 1324.00
            ]
        );
        RetailKpiTrackerParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail KPI Tracker party 2 · Luca Novak Primeworks · Primeworks'],
            [
                'shopper_name' => 'Retail KPI Tracker party 2 · Luca Novak Primeworks · Primeworks',
                'loyalty_code' => 'Stockholm Loyalty code 2',
                'visit_count' => 74,
                'last_visit_on' => '2026-12-15',
                'opened_on' => '2026-12-15',
                'balance_due' => 1348.00
            ]
        );
        RetailKpiTrackerParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail KPI Tracker party 3 · Freya Vogel Primeworks · Primeworks'],
            [
                'shopper_name' => 'Retail KPI Tracker party 3 · Freya Vogel Primeworks · Primeworks',
                'loyalty_code' => 'Stockholm Loyalty code 3',
                'visit_count' => 79,
                'last_visit_on' => '2026-12-16',
                'opened_on' => '2026-12-16',
                'balance_due' => 1372.00
            ]
        );
        RetailKpiTrackerParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail KPI Tracker party 4 · Mateo Novak Primeworks · Primeworks'],
            [
                'shopper_name' => 'Retail KPI Tracker party 4 · Mateo Novak Primeworks · Primeworks',
                'loyalty_code' => 'Stockholm Loyalty code 4',
                'visit_count' => 84,
                'last_visit_on' => '2026-12-17',
                'opened_on' => '2026-12-17',
                'balance_due' => 1396.00
            ]
        );
        RetailKpiTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Retail KPI Tracker cash 1 · Clara Vogel Primeworks · Primeworks'],
            [
                'money_title' => 'Retail KPI Tracker cash 1 · Clara Vogel Primeworks · Primeworks',
                'issued_on' => '2026-12-14',
                'net_amount' => 1335.00,
                'currency_code' => 'Stockholm Currency 1',
                'approved_flag' => true,
                'money_note' => 'Retail KPI Tracker cash 1 · Clara Vogel Primeworks · Primeworks is a retail row for Primeworks in Stockholm, Sweden. The amount on this row is 1335.00 SEK. It belongs on the Money · Primeworks book and is not reused by another application.'
            ]
        );
        RetailKpiTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Retail KPI Tracker cash 2 · Soren Novak Primeworks · Primeworks'],
            [
                'money_title' => 'Retail KPI Tracker cash 2 · Soren Novak Primeworks · Primeworks',
                'issued_on' => '2026-12-15',
                'net_amount' => 1359.00,
                'currency_code' => 'Stockholm Currency 2',
                'approved_flag' => false,
                'money_note' => 'Retail KPI Tracker cash 2 · Soren Novak Primeworks · Primeworks is a retail row for Primeworks in Stockholm, Sweden. The amount on this row is 1359.00 SEK. It belongs on the Money · Primeworks book and is not reused by another application.'
            ]
        );
        RetailKpiTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Retail KPI Tracker cash 3 · Petra Vogel Primeworks · Primeworks'],
            [
                'money_title' => 'Retail KPI Tracker cash 3 · Petra Vogel Primeworks · Primeworks',
                'issued_on' => '2026-12-16',
                'net_amount' => 1383.00,
                'currency_code' => 'Stockholm Currency 3',
                'approved_flag' => true,
                'money_note' => 'Retail KPI Tracker cash 3 · Petra Vogel Primeworks · Primeworks is a retail row for Primeworks in Stockholm, Sweden. The amount on this row is 1383.00 SEK. It belongs on the Money · Primeworks book and is not reused by another application.'
            ]
        );
        RetailKpiTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Retail KPI Tracker cash 4 · Nolan Novak Primeworks · Primeworks'],
            [
                'money_title' => 'Retail KPI Tracker cash 4 · Nolan Novak Primeworks · Primeworks',
                'issued_on' => '2026-12-17',
                'net_amount' => 1407.00,
                'currency_code' => 'Stockholm Currency 4',
                'approved_flag' => false,
                'money_note' => 'Retail KPI Tracker cash 4 · Nolan Novak Primeworks · Primeworks is a retail row for Primeworks in Stockholm, Sweden. The amount on this row is 1407.00 SEK. It belongs on the Money · Primeworks book and is not reused by another application.'
            ]
        );
        RetailKpiTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail KPI Tracker crew 1 · Elena Vogel Primeworks · Primeworks'],
            [
                'crew_name' => 'Retail KPI Tracker crew 1 · Elena Vogel Primeworks · Primeworks',
                'shift_name' => 'open',
                'hours_week' => 69,
                'active_crew' => true,
                'skill_name' => 'Elena Vogel Primeworks',
                'badge_code' => 'Stockholm Badge 1'
            ]
        );
        RetailKpiTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail KPI Tracker crew 2 · Jonas Novak Primeworks · Primeworks'],
            [
                'crew_name' => 'Retail KPI Tracker crew 2 · Jonas Novak Primeworks · Primeworks',
                'shift_name' => 'mid',
                'hours_week' => 74,
                'active_crew' => false,
                'skill_name' => 'Jonas Novak Primeworks',
                'badge_code' => 'Stockholm Badge 2'
            ]
        );
        RetailKpiTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail KPI Tracker crew 3 · Ines Vogel Primeworks · Primeworks'],
            [
                'crew_name' => 'Retail KPI Tracker crew 3 · Ines Vogel Primeworks · Primeworks',
                'shift_name' => 'close',
                'hours_week' => 79,
                'active_crew' => true,
                'skill_name' => 'Ines Vogel Primeworks',
                'badge_code' => 'Stockholm Badge 3'
            ]
        );
        RetailKpiTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail KPI Tracker crew 4 · Hugo Novak Primeworks · Primeworks'],
            [
                'crew_name' => 'Retail KPI Tracker crew 4 · Hugo Novak Primeworks · Primeworks',
                'shift_name' => 'night',
                'hours_week' => 84,
                'active_crew' => false,
                'skill_name' => 'Hugo Novak Primeworks',
                'badge_code' => 'Stockholm Badge 4'
            ]
        );
        RetailKpiTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail KPI Tracker supply 1 · Greta Vogel Primeworks · Primeworks'],
            [
                'supplier_name' => 'Retail KPI Tracker supply 1 · Greta Vogel Primeworks · Primeworks',
                'sku_code' => 'Stockholm Supplier SKU 1',
                'contact_name' => 'Greta Vogel Primeworks',
                'min_order' => 69,
                'contract_until' => '2026-12-14',
                'quality_ok' => true
            ]
        );
        RetailKpiTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail KPI Tracker supply 2 · Luca Novak Primeworks · Primeworks'],
            [
                'supplier_name' => 'Retail KPI Tracker supply 2 · Luca Novak Primeworks · Primeworks',
                'sku_code' => 'Stockholm Supplier SKU 2',
                'contact_name' => 'Luca Novak Primeworks',
                'min_order' => 74,
                'contract_until' => '2026-12-15',
                'quality_ok' => false
            ]
        );
        RetailKpiTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail KPI Tracker supply 3 · Freya Vogel Primeworks · Primeworks'],
            [
                'supplier_name' => 'Retail KPI Tracker supply 3 · Freya Vogel Primeworks · Primeworks',
                'sku_code' => 'Stockholm Supplier SKU 3',
                'contact_name' => 'Freya Vogel Primeworks',
                'min_order' => 79,
                'contract_until' => '2026-12-16',
                'quality_ok' => true
            ]
        );
        RetailKpiTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail KPI Tracker supply 4 · Mateo Novak Primeworks · Primeworks'],
            [
                'supplier_name' => 'Retail KPI Tracker supply 4 · Mateo Novak Primeworks · Primeworks',
                'sku_code' => 'Stockholm Supplier SKU 4',
                'contact_name' => 'Mateo Novak Primeworks',
                'min_order' => 84,
                'contract_until' => '2026-12-17',
                'quality_ok' => false
            ]
        );
        RetailKpiTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail KPI Tracker diary 1 · Clara Vogel Primeworks · Primeworks'],
            [
                'entry_title' => 'Retail KPI Tracker diary 1 · Clara Vogel Primeworks · Primeworks',
                'owner_name' => 'Clara Vogel Primeworks',
                'location_name' => 'Clara Vogel Primeworks',
                'closed_flag' => true,
                'witness_name' => 'Clara Vogel Primeworks',
                'minutes_spent' => 69
            ]
        );
        RetailKpiTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail KPI Tracker diary 2 · Soren Novak Primeworks · Primeworks'],
            [
                'entry_title' => 'Retail KPI Tracker diary 2 · Soren Novak Primeworks · Primeworks',
                'owner_name' => 'Soren Novak Primeworks',
                'location_name' => 'Soren Novak Primeworks',
                'closed_flag' => false,
                'witness_name' => 'Soren Novak Primeworks',
                'minutes_spent' => 74
            ]
        );
        RetailKpiTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail KPI Tracker diary 3 · Petra Vogel Primeworks · Primeworks'],
            [
                'entry_title' => 'Retail KPI Tracker diary 3 · Petra Vogel Primeworks · Primeworks',
                'owner_name' => 'Petra Vogel Primeworks',
                'location_name' => 'Petra Vogel Primeworks',
                'closed_flag' => true,
                'witness_name' => 'Petra Vogel Primeworks',
                'minutes_spent' => 79
            ]
        );
        RetailKpiTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail KPI Tracker diary 4 · Nolan Novak Primeworks · Primeworks'],
            [
                'entry_title' => 'Retail KPI Tracker diary 4 · Nolan Novak Primeworks · Primeworks',
                'owner_name' => 'Nolan Novak Primeworks',
                'location_name' => 'Nolan Novak Primeworks',
                'closed_flag' => false,
                'witness_name' => 'Nolan Novak Primeworks',
                'minutes_spent' => 84
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'retail-kpi-tracker-open'],
            [
                'title' => 'How Primeworks opens Retail KPI Tracker',
                'excerpt' => 'Primeworks keeps Retail KPI Tracker on one screen so a retail team in Stockholm can see jobs, stock, and cash together.',
                'body' => 'Primeworks in Stockholm runs Retail KPI Tracker from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'retail-kpi-tracker-monday'],
            [
                'title' => 'Retail KPI Tracker Monday checklist',
                'category' => 'retail',
                'body' => 'Open Retail KPI Tracker, then Money · Primeworks, then Diary · Primeworks. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
