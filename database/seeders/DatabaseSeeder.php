<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ClientPortalPropertyRecord;
use App\Models\ClientPortalPropertyParty;
use App\Models\ClientPortalPropertyCash;
use App\Models\ClientPortalPropertyCrew;
use App\Models\ClientPortalPropertySupply;
use App\Models\ClientPortalPropertyDiary;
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
                'name' => 'Cleartable Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5700000424',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@client-portal-property.test'],
            [
                'name' => 'Mateo Santos Cleartable',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+57000004241',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@client-portal-property.test'],
            [
                'name' => 'Sofia Oliveira Cleartable',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+57000004242',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Cleartable',
            'legal_name' => 'Cleartable Client Portal Property',
            'tagline' => 'Client Portal Property in Medellin',
            'brand_color' => '#0f766e',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Colombia',
            'city' => 'Medellin',
            'currency' => 'COP',
            'address' => '524 Carrera 70, Medellin, Colombia',
            'timezone' => 'America/Bogota',
            'locale' => 'es_CO',
            'company_phone' => '+5700000424',
            'company_email' => 'hello@client-portal-property.test',
            'whatsapp' => '5700000424',
            'service_area' => 'Medellin, Colombia',
            'tax_name' => 'IVA',
            'tax_rate' => '19',
            'invoice_prefix' => 'CLEA-0424',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ClientPortalPropertyRecord::query()->updateOrCreate(
            ['property_code' => 'Client Portal Property record 1 · Mateo Santos Cleartable · Cleartable'],
            [
                'property_code' => 'Client Portal Property record 1 · Mateo Santos Cleartable · Cleartable',
                'address_line' => 'Medellin Address 1',
                'available_on' => '2026-12-20',
                'property_state' => 'vacant',
                'money_amount' => 3296.00,
                'window_end' => '2026-12-20 08:15:00'
            ]
        );
        ClientPortalPropertyRecord::query()->updateOrCreate(
            ['property_code' => 'Client Portal Property record 2 · Sofia Oliveira Cleartable · Cleartable'],
            [
                'property_code' => 'Client Portal Property record 2 · Sofia Oliveira Cleartable · Cleartable',
                'address_line' => 'Medellin Address 2',
                'available_on' => '2026-12-21',
                'property_state' => 'occupied',
                'money_amount' => 3320.00,
                'window_end' => '2026-12-21 09:15:00'
            ]
        );
        ClientPortalPropertyRecord::query()->updateOrCreate(
            ['property_code' => 'Client Portal Property record 3 · Camila Santos Cleartable · Cleartable'],
            [
                'property_code' => 'Client Portal Property record 3 · Camila Santos Cleartable · Cleartable',
                'address_line' => 'Medellin Address 3',
                'available_on' => '2026-12-22',
                'property_state' => 'listed',
                'money_amount' => 3344.00,
                'window_end' => '2026-12-22 10:15:00'
            ]
        );
        ClientPortalPropertyRecord::query()->updateOrCreate(
            ['property_code' => 'Client Portal Property record 4 · Andre Oliveira Cleartable · Cleartable'],
            [
                'property_code' => 'Client Portal Property record 4 · Andre Oliveira Cleartable · Cleartable',
                'address_line' => 'Medellin Address 4',
                'available_on' => '2026-12-23',
                'property_state' => 'maintenance',
                'money_amount' => 3368.00,
                'window_end' => '2026-12-23 11:15:00'
            ]
        );
        ClientPortalPropertyParty::query()->updateOrCreate(
            ['account_name' => 'Client Portal Property party 1 · Lucia Santos Cleartable · Cleartable'],
            [
                'account_name' => 'Client Portal Property party 1 · Lucia Santos Cleartable · Cleartable',
                'contact_name' => 'Lucia Santos Cleartable',
                'since_on' => '2026-12-20',
                'location_name' => 'Lucia Santos Cleartable',
                'tax_amount' => 3307.00,
                'approved_flag' => true
            ]
        );
        ClientPortalPropertyParty::query()->updateOrCreate(
            ['account_name' => 'Client Portal Property party 2 · Diego Oliveira Cleartable · Cleartable'],
            [
                'account_name' => 'Client Portal Property party 2 · Diego Oliveira Cleartable · Cleartable',
                'contact_name' => 'Diego Oliveira Cleartable',
                'since_on' => '2026-12-21',
                'location_name' => 'Diego Oliveira Cleartable',
                'tax_amount' => 3331.00,
                'approved_flag' => false
            ]
        );
        ClientPortalPropertyParty::query()->updateOrCreate(
            ['account_name' => 'Client Portal Property party 3 · Valentina Santos Cleartable · Cleartable'],
            [
                'account_name' => 'Client Portal Property party 3 · Valentina Santos Cleartable · Cleartable',
                'contact_name' => 'Valentina Santos Cleartable',
                'since_on' => '2026-12-22',
                'location_name' => 'Valentina Santos Cleartable',
                'tax_amount' => 3355.00,
                'approved_flag' => true
            ]
        );
        ClientPortalPropertyParty::query()->updateOrCreate(
            ['account_name' => 'Client Portal Property party 4 · Noah Oliveira Cleartable · Cleartable'],
            [
                'account_name' => 'Client Portal Property party 4 · Noah Oliveira Cleartable · Cleartable',
                'contact_name' => 'Noah Oliveira Cleartable',
                'since_on' => '2026-12-23',
                'location_name' => 'Noah Oliveira Cleartable',
                'tax_amount' => 3379.00,
                'approved_flag' => false
            ]
        );
        ClientPortalPropertyCash::query()->updateOrCreate(
            ['currency_code' => 'Client Portal Property cash 1 · Isabella Santos Cleartable · Cleartable'],
            [
                'currency_code' => 'Client Portal Property cash 1 · Isabella Santos Cleartable · Cleartable',
                'approved_flag' => true,
                'money_note' => 'Client Portal Property cash 1 · Isabella Santos Cleartable · Cleartable is a real estate row for Cleartable in Medellin, Colombia. The amount on this row is 3318.00 COP. It belongs on the Money · Cleartable book and is not reused by another application.',
                'net_amount' => 3318.00,
                'method_name' => 'cash',
                'money_state' => 'draft'
            ]
        );
        ClientPortalPropertyCash::query()->updateOrCreate(
            ['currency_code' => 'Client Portal Property cash 2 · Leo Oliveira Cleartable · Cleartable'],
            [
                'currency_code' => 'Client Portal Property cash 2 · Leo Oliveira Cleartable · Cleartable',
                'approved_flag' => false,
                'money_note' => 'Client Portal Property cash 2 · Leo Oliveira Cleartable · Cleartable is a real estate row for Cleartable in Medellin, Colombia. The amount on this row is 3342.00 COP. It belongs on the Money · Cleartable book and is not reused by another application.',
                'net_amount' => 3342.00,
                'method_name' => 'card',
                'money_state' => 'sent'
            ]
        );
        ClientPortalPropertyCash::query()->updateOrCreate(
            ['currency_code' => 'Client Portal Property cash 3 · Maya Santos Cleartable · Cleartable'],
            [
                'currency_code' => 'Client Portal Property cash 3 · Maya Santos Cleartable · Cleartable',
                'approved_flag' => true,
                'money_note' => 'Client Portal Property cash 3 · Maya Santos Cleartable · Cleartable is a real estate row for Cleartable in Medellin, Colombia. The amount on this row is 3366.00 COP. It belongs on the Money · Cleartable book and is not reused by another application.',
                'net_amount' => 3366.00,
                'method_name' => 'transfer',
                'money_state' => 'partial'
            ]
        );
        ClientPortalPropertyCash::query()->updateOrCreate(
            ['currency_code' => 'Client Portal Property cash 4 · Owen Oliveira Cleartable · Cleartable'],
            [
                'currency_code' => 'Client Portal Property cash 4 · Owen Oliveira Cleartable · Cleartable',
                'approved_flag' => false,
                'money_note' => 'Client Portal Property cash 4 · Owen Oliveira Cleartable · Cleartable is a real estate row for Cleartable in Medellin, Colombia. The amount on this row is 3390.00 COP. It belongs on the Money · Cleartable book and is not reused by another application.',
                'net_amount' => 3390.00,
                'method_name' => 'credit',
                'money_state' => 'paid'
            ]
        );
        ClientPortalPropertyCrew::query()->updateOrCreate(
            ['emergency_name' => 'Client Portal Property crew 1 · Mateo Santos Cleartable · Cleartable'],
            [
                'emergency_name' => 'Client Portal Property crew 1 · Mateo Santos Cleartable · Cleartable',
                'hired_on' => '2026-12-20',
                'hours_week' => 66,
                'active_crew' => true,
                'review_on' => '2026-12-20',
                'overtime_ok' => true
            ]
        );
        ClientPortalPropertyCrew::query()->updateOrCreate(
            ['emergency_name' => 'Client Portal Property crew 2 · Sofia Oliveira Cleartable · Cleartable'],
            [
                'emergency_name' => 'Client Portal Property crew 2 · Sofia Oliveira Cleartable · Cleartable',
                'hired_on' => '2026-12-21',
                'hours_week' => 71,
                'active_crew' => false,
                'review_on' => '2026-12-21',
                'overtime_ok' => false
            ]
        );
        ClientPortalPropertyCrew::query()->updateOrCreate(
            ['emergency_name' => 'Client Portal Property crew 3 · Camila Santos Cleartable · Cleartable'],
            [
                'emergency_name' => 'Client Portal Property crew 3 · Camila Santos Cleartable · Cleartable',
                'hired_on' => '2026-12-22',
                'hours_week' => 76,
                'active_crew' => true,
                'review_on' => '2026-12-22',
                'overtime_ok' => true
            ]
        );
        ClientPortalPropertyCrew::query()->updateOrCreate(
            ['emergency_name' => 'Client Portal Property crew 4 · Andre Oliveira Cleartable · Cleartable'],
            [
                'emergency_name' => 'Client Portal Property crew 4 · Andre Oliveira Cleartable · Cleartable',
                'hired_on' => '2026-12-23',
                'hours_week' => 81,
                'active_crew' => false,
                'review_on' => '2026-12-23',
                'overtime_ok' => false
            ]
        );
        ClientPortalPropertySupply::query()->updateOrCreate(
            ['currency_code' => 'Client Portal Property supply 1 · Lucia Santos Cleartable · Cleartable'],
            [
                'currency_code' => 'Client Portal Property supply 1 · Lucia Santos Cleartable · Cleartable',
                'lead_days' => 66,
                'preferred' => true,
                'min_order' => 66,
                'contract_until' => '2026-12-20',
                'supply_note' => 'Client Portal Property supply 1 · Lucia Santos Cleartable · Cleartable is a real estate row for Cleartable in Medellin, Colombia. The amount on this row is 3340.00 COP. It belongs on the Suppliers · Client Portal Property book and is not reused by another application.'
            ]
        );
        ClientPortalPropertySupply::query()->updateOrCreate(
            ['currency_code' => 'Client Portal Property supply 2 · Diego Oliveira Cleartable · Cleartable'],
            [
                'currency_code' => 'Client Portal Property supply 2 · Diego Oliveira Cleartable · Cleartable',
                'lead_days' => 71,
                'preferred' => false,
                'min_order' => 71,
                'contract_until' => '2026-12-21',
                'supply_note' => 'Client Portal Property supply 2 · Diego Oliveira Cleartable · Cleartable is a real estate row for Cleartable in Medellin, Colombia. The amount on this row is 3364.00 COP. It belongs on the Suppliers · Client Portal Property book and is not reused by another application.'
            ]
        );
        ClientPortalPropertySupply::query()->updateOrCreate(
            ['currency_code' => 'Client Portal Property supply 3 · Valentina Santos Cleartable · Cleartable'],
            [
                'currency_code' => 'Client Portal Property supply 3 · Valentina Santos Cleartable · Cleartable',
                'lead_days' => 76,
                'preferred' => true,
                'min_order' => 76,
                'contract_until' => '2026-12-22',
                'supply_note' => 'Client Portal Property supply 3 · Valentina Santos Cleartable · Cleartable is a real estate row for Cleartable in Medellin, Colombia. The amount on this row is 3388.00 COP. It belongs on the Suppliers · Client Portal Property book and is not reused by another application.'
            ]
        );
        ClientPortalPropertySupply::query()->updateOrCreate(
            ['currency_code' => 'Client Portal Property supply 4 · Noah Oliveira Cleartable · Cleartable'],
            [
                'currency_code' => 'Client Portal Property supply 4 · Noah Oliveira Cleartable · Cleartable',
                'lead_days' => 81,
                'preferred' => false,
                'min_order' => 81,
                'contract_until' => '2026-12-23',
                'supply_note' => 'Client Portal Property supply 4 · Noah Oliveira Cleartable · Cleartable is a real estate row for Cleartable in Medellin, Colombia. The amount on this row is 3412.00 COP. It belongs on the Suppliers · Client Portal Property book and is not reused by another application.'
            ]
        );
        ClientPortalPropertyDiary::query()->updateOrCreate(
            ['witness_name' => 'Client Portal Property diary 1 · Isabella Santos Cleartable · Cleartable'],
            [
                'witness_name' => 'Client Portal Property diary 1 · Isabella Santos Cleartable · Cleartable',
                'minutes_spent' => 66,
                'public_flag' => true,
                'next_step' => 'Medellin Next step 1',
                'closed_flag' => true,
                'entry_body' => 'Client Portal Property diary 1 · Isabella Santos Cleartable · Cleartable is a real estate row for Cleartable in Medellin, Colombia. The amount on this row is 3351.00 COP. It belongs on the Diary · Cleartable book and is not reused by another application.'
            ]
        );
        ClientPortalPropertyDiary::query()->updateOrCreate(
            ['witness_name' => 'Client Portal Property diary 2 · Leo Oliveira Cleartable · Cleartable'],
            [
                'witness_name' => 'Client Portal Property diary 2 · Leo Oliveira Cleartable · Cleartable',
                'minutes_spent' => 71,
                'public_flag' => false,
                'next_step' => 'Medellin Next step 2',
                'closed_flag' => false,
                'entry_body' => 'Client Portal Property diary 2 · Leo Oliveira Cleartable · Cleartable is a real estate row for Cleartable in Medellin, Colombia. The amount on this row is 3375.00 COP. It belongs on the Diary · Cleartable book and is not reused by another application.'
            ]
        );
        ClientPortalPropertyDiary::query()->updateOrCreate(
            ['witness_name' => 'Client Portal Property diary 3 · Maya Santos Cleartable · Cleartable'],
            [
                'witness_name' => 'Client Portal Property diary 3 · Maya Santos Cleartable · Cleartable',
                'minutes_spent' => 76,
                'public_flag' => true,
                'next_step' => 'Medellin Next step 3',
                'closed_flag' => true,
                'entry_body' => 'Client Portal Property diary 3 · Maya Santos Cleartable · Cleartable is a real estate row for Cleartable in Medellin, Colombia. The amount on this row is 3399.00 COP. It belongs on the Diary · Cleartable book and is not reused by another application.'
            ]
        );
        ClientPortalPropertyDiary::query()->updateOrCreate(
            ['witness_name' => 'Client Portal Property diary 4 · Owen Oliveira Cleartable · Cleartable'],
            [
                'witness_name' => 'Client Portal Property diary 4 · Owen Oliveira Cleartable · Cleartable',
                'minutes_spent' => 81,
                'public_flag' => false,
                'next_step' => 'Medellin Next step 4',
                'closed_flag' => false,
                'entry_body' => 'Client Portal Property diary 4 · Owen Oliveira Cleartable · Cleartable is a real estate row for Cleartable in Medellin, Colombia. The amount on this row is 3423.00 COP. It belongs on the Diary · Cleartable book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'client-portal-property-open'],
            [
                'title' => 'How Cleartable opens Client Portal Property',
                'excerpt' => 'Cleartable in Medellin: For real estate in Medellin, Cleartable uses Client Portal Property instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Cleartable in Medellin runs Client Portal Property from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'client-portal-property-monday'],
            [
                'title' => 'Client Portal Property Monday checklist',
                'category' => 'real estate',
                'body' => 'Open Client Portal Property, then Money · Cleartable, then Diary · Cleartable. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
