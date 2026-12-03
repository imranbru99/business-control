<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\BusinessControlRecord;
use App\Models\BusinessControlParty;
use App\Models\BusinessControlCash;
use App\Models\BusinessControlCrew;
use App\Models\BusinessControlSupply;
use App\Models\BusinessControlDiary;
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
                'name' => 'Yarrowpoint Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+25400000950',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@business-control.test'],
            [
                'name' => 'Amara Boateng Yarrowpoint',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+254000009501',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@business-control.test'],
            [
                'name' => 'Chika Osei Yarrowpoint',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+254000009502',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Yarrowpoint',
            'legal_name' => 'Yarrowpoint Business Control',
            'tagline' => 'Business Control in Nairobi',
            'brand_color' => '#14532d',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Kenya',
            'city' => 'Nairobi',
            'currency' => 'KES',
            'address' => '1050 Kenyatta Avenue, Nairobi, Kenya',
            'timezone' => 'Africa/Nairobi',
            'locale' => 'en_KE',
            'company_phone' => '+25400000950',
            'company_email' => 'hello@business-control.test',
            'whatsapp' => '25400000950',
            'service_area' => 'Nairobi, Kenya',
            'tax_name' => 'VAT',
            'tax_rate' => '16',
            'invoice_prefix' => 'YARR-0950',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                BusinessControlRecord::query()->updateOrCreate(
            ['job_title' => 'Business Control record 1 · Amara Boateng Yarrowpoint · Yarrowpoint'],
            [
                'job_title' => 'Business Control record 1 · Amara Boateng Yarrowpoint · Yarrowpoint',
                'booked_for' => '2026-12-06 08:15:00',
                'due_on' => '2026-12-06',
                'finished' => true,
                'balance_due' => 3690.00,
                'renewal_on' => '2026-12-06'
            ]
        );
        BusinessControlRecord::query()->updateOrCreate(
            ['job_title' => 'Business Control record 2 · Chika Osei Yarrowpoint · Yarrowpoint'],
            [
                'job_title' => 'Business Control record 2 · Chika Osei Yarrowpoint · Yarrowpoint',
                'booked_for' => '2026-12-07 09:15:00',
                'due_on' => '2026-12-07',
                'finished' => false,
                'balance_due' => 3714.00,
                'renewal_on' => '2026-12-07'
            ]
        );
        BusinessControlRecord::query()->updateOrCreate(
            ['job_title' => 'Business Control record 3 · Kwame Boateng Yarrowpoint · Yarrowpoint'],
            [
                'job_title' => 'Business Control record 3 · Kwame Boateng Yarrowpoint · Yarrowpoint',
                'booked_for' => '2026-12-08 10:15:00',
                'due_on' => '2026-12-08',
                'finished' => true,
                'balance_due' => 3738.00,
                'renewal_on' => '2026-12-08'
            ]
        );
        BusinessControlRecord::query()->updateOrCreate(
            ['job_title' => 'Business Control record 4 · Amina Osei Yarrowpoint · Yarrowpoint'],
            [
                'job_title' => 'Business Control record 4 · Amina Osei Yarrowpoint · Yarrowpoint',
                'booked_for' => '2026-12-09 11:15:00',
                'due_on' => '2026-12-09',
                'finished' => false,
                'balance_due' => 3762.00,
                'renewal_on' => '2026-12-09'
            ]
        );
        BusinessControlParty::query()->updateOrCreate(
            ['account_name' => 'Business Control party 1 · Jelani Boateng Yarrowpoint · Yarrowpoint'],
            [
                'account_name' => 'Business Control party 1 · Jelani Boateng Yarrowpoint · Yarrowpoint',
                'phone_no' => 'Nairobi Phone 1',
                'city_name' => 'Jelani Boateng Yarrowpoint',
                'opened_on' => '2026-12-06',
                'window_end' => '2026-12-06 08:15:00',
                'source_name' => 'Jelani Boateng Yarrowpoint'
            ]
        );
        BusinessControlParty::query()->updateOrCreate(
            ['account_name' => 'Business Control party 2 · Zuri Osei Yarrowpoint · Yarrowpoint'],
            [
                'account_name' => 'Business Control party 2 · Zuri Osei Yarrowpoint · Yarrowpoint',
                'phone_no' => 'Nairobi Phone 2',
                'city_name' => 'Zuri Osei Yarrowpoint',
                'opened_on' => '2026-12-07',
                'window_end' => '2026-12-07 09:15:00',
                'source_name' => 'Zuri Osei Yarrowpoint'
            ]
        );
        BusinessControlParty::query()->updateOrCreate(
            ['account_name' => 'Business Control party 3 · Kofi Boateng Yarrowpoint · Yarrowpoint'],
            [
                'account_name' => 'Business Control party 3 · Kofi Boateng Yarrowpoint · Yarrowpoint',
                'phone_no' => 'Nairobi Phone 3',
                'city_name' => 'Kofi Boateng Yarrowpoint',
                'opened_on' => '2026-12-08',
                'window_end' => '2026-12-08 10:15:00',
                'source_name' => 'Kofi Boateng Yarrowpoint'
            ]
        );
        BusinessControlParty::query()->updateOrCreate(
            ['account_name' => 'Business Control party 4 · Ayo Osei Yarrowpoint · Yarrowpoint'],
            [
                'account_name' => 'Business Control party 4 · Ayo Osei Yarrowpoint · Yarrowpoint',
                'phone_no' => 'Nairobi Phone 4',
                'city_name' => 'Ayo Osei Yarrowpoint',
                'opened_on' => '2026-12-09',
                'window_end' => '2026-12-09 11:15:00',
                'source_name' => 'Ayo Osei Yarrowpoint'
            ]
        );
        BusinessControlCash::query()->updateOrCreate(
            ['money_title' => 'Business Control cash 1 · Imani Boateng Yarrowpoint · Yarrowpoint'],
            [
                'money_title' => 'Business Control cash 1 · Imani Boateng Yarrowpoint · Yarrowpoint',
                'payer_name' => 'Imani Boateng Yarrowpoint',
                'due_on' => '2026-12-06',
                'tax_amount' => 3712.00,
                'receipt_sent' => true,
                'money_note' => 'Business Control cash 1 · Imani Boateng Yarrowpoint · Yarrowpoint is a local business row for Yarrowpoint in Nairobi, Kenya. The amount on this row is 3712.00 KES. It belongs on the Money · Yarrowpoint book and is not reused by another application.'
            ]
        );
        BusinessControlCash::query()->updateOrCreate(
            ['money_title' => 'Business Control cash 2 · Thabo Osei Yarrowpoint · Yarrowpoint'],
            [
                'money_title' => 'Business Control cash 2 · Thabo Osei Yarrowpoint · Yarrowpoint',
                'payer_name' => 'Thabo Osei Yarrowpoint',
                'due_on' => '2026-12-07',
                'tax_amount' => 3736.00,
                'receipt_sent' => false,
                'money_note' => 'Business Control cash 2 · Thabo Osei Yarrowpoint · Yarrowpoint is a local business row for Yarrowpoint in Nairobi, Kenya. The amount on this row is 3736.00 KES. It belongs on the Money · Yarrowpoint book and is not reused by another application.'
            ]
        );
        BusinessControlCash::query()->updateOrCreate(
            ['money_title' => 'Business Control cash 3 · Nia Boateng Yarrowpoint · Yarrowpoint'],
            [
                'money_title' => 'Business Control cash 3 · Nia Boateng Yarrowpoint · Yarrowpoint',
                'payer_name' => 'Nia Boateng Yarrowpoint',
                'due_on' => '2026-12-08',
                'tax_amount' => 3760.00,
                'receipt_sent' => true,
                'money_note' => 'Business Control cash 3 · Nia Boateng Yarrowpoint · Yarrowpoint is a local business row for Yarrowpoint in Nairobi, Kenya. The amount on this row is 3760.00 KES. It belongs on the Money · Yarrowpoint book and is not reused by another application.'
            ]
        );
        BusinessControlCash::query()->updateOrCreate(
            ['money_title' => 'Business Control cash 4 · Sefu Osei Yarrowpoint · Yarrowpoint'],
            [
                'money_title' => 'Business Control cash 4 · Sefu Osei Yarrowpoint · Yarrowpoint',
                'payer_name' => 'Sefu Osei Yarrowpoint',
                'due_on' => '2026-12-09',
                'tax_amount' => 3784.00,
                'receipt_sent' => false,
                'money_note' => 'Business Control cash 4 · Sefu Osei Yarrowpoint · Yarrowpoint is a local business row for Yarrowpoint in Nairobi, Kenya. The amount on this row is 3784.00 KES. It belongs on the Money · Yarrowpoint book and is not reused by another application.'
            ]
        );
        BusinessControlCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Control crew 1 · Amara Boateng Yarrowpoint · Yarrowpoint'],
            [
                'crew_name' => 'Business Control crew 1 · Amara Boateng Yarrowpoint · Yarrowpoint',
                'role_title' => 'Nairobi Role title 1',
                'phone_no' => 'Nairobi Phone 1',
                'hired_on' => '2026-12-06',
                'hours_week' => 52,
                'overtime_ok' => true
            ]
        );
        BusinessControlCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Control crew 2 · Chika Osei Yarrowpoint · Yarrowpoint'],
            [
                'crew_name' => 'Business Control crew 2 · Chika Osei Yarrowpoint · Yarrowpoint',
                'role_title' => 'Nairobi Role title 2',
                'phone_no' => 'Nairobi Phone 2',
                'hired_on' => '2026-12-07',
                'hours_week' => 57,
                'overtime_ok' => false
            ]
        );
        BusinessControlCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Control crew 3 · Kwame Boateng Yarrowpoint · Yarrowpoint'],
            [
                'crew_name' => 'Business Control crew 3 · Kwame Boateng Yarrowpoint · Yarrowpoint',
                'role_title' => 'Nairobi Role title 3',
                'phone_no' => 'Nairobi Phone 3',
                'hired_on' => '2026-12-08',
                'hours_week' => 62,
                'overtime_ok' => true
            ]
        );
        BusinessControlCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Control crew 4 · Amina Osei Yarrowpoint · Yarrowpoint'],
            [
                'crew_name' => 'Business Control crew 4 · Amina Osei Yarrowpoint · Yarrowpoint',
                'role_title' => 'Nairobi Role title 4',
                'phone_no' => 'Nairobi Phone 4',
                'hired_on' => '2026-12-09',
                'hours_week' => 67,
                'overtime_ok' => false
            ]
        );
        BusinessControlSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Control supply 1 · Jelani Boateng Yarrowpoint · Yarrowpoint'],
            [
                'supplier_name' => 'Business Control supply 1 · Jelani Boateng Yarrowpoint · Yarrowpoint',
                'item_name' => 'Jelani Boateng Yarrowpoint',
                'last_cost' => 3734.00,
                'min_order' => 52,
                'quality_ok' => true,
                'warehouse_name' => 'Jelani Boateng Yarrowpoint'
            ]
        );
        BusinessControlSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Control supply 2 · Zuri Osei Yarrowpoint · Yarrowpoint'],
            [
                'supplier_name' => 'Business Control supply 2 · Zuri Osei Yarrowpoint · Yarrowpoint',
                'item_name' => 'Zuri Osei Yarrowpoint',
                'last_cost' => 3758.00,
                'min_order' => 57,
                'quality_ok' => false,
                'warehouse_name' => 'Zuri Osei Yarrowpoint'
            ]
        );
        BusinessControlSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Control supply 3 · Kofi Boateng Yarrowpoint · Yarrowpoint'],
            [
                'supplier_name' => 'Business Control supply 3 · Kofi Boateng Yarrowpoint · Yarrowpoint',
                'item_name' => 'Kofi Boateng Yarrowpoint',
                'last_cost' => 3782.00,
                'min_order' => 62,
                'quality_ok' => true,
                'warehouse_name' => 'Kofi Boateng Yarrowpoint'
            ]
        );
        BusinessControlSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Control supply 4 · Ayo Osei Yarrowpoint · Yarrowpoint'],
            [
                'supplier_name' => 'Business Control supply 4 · Ayo Osei Yarrowpoint · Yarrowpoint',
                'item_name' => 'Ayo Osei Yarrowpoint',
                'last_cost' => 3806.00,
                'min_order' => 67,
                'quality_ok' => false,
                'warehouse_name' => 'Ayo Osei Yarrowpoint'
            ]
        );
        BusinessControlDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Control diary 1 · Imani Boateng Yarrowpoint · Yarrowpoint'],
            [
                'entry_title' => 'Business Control diary 1 · Imani Boateng Yarrowpoint · Yarrowpoint',
                'happened_on' => '2026-12-06',
                'follow_up_on' => '2026-12-06',
                'attachment_ref' => 'Nairobi File reference 1',
                'minutes_spent' => 52,
                'public_flag' => true
            ]
        );
        BusinessControlDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Control diary 2 · Thabo Osei Yarrowpoint · Yarrowpoint'],
            [
                'entry_title' => 'Business Control diary 2 · Thabo Osei Yarrowpoint · Yarrowpoint',
                'happened_on' => '2026-12-07',
                'follow_up_on' => '2026-12-07',
                'attachment_ref' => 'Nairobi File reference 2',
                'minutes_spent' => 57,
                'public_flag' => false
            ]
        );
        BusinessControlDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Control diary 3 · Nia Boateng Yarrowpoint · Yarrowpoint'],
            [
                'entry_title' => 'Business Control diary 3 · Nia Boateng Yarrowpoint · Yarrowpoint',
                'happened_on' => '2026-12-08',
                'follow_up_on' => '2026-12-08',
                'attachment_ref' => 'Nairobi File reference 3',
                'minutes_spent' => 62,
                'public_flag' => true
            ]
        );
        BusinessControlDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Control diary 4 · Sefu Osei Yarrowpoint · Yarrowpoint'],
            [
                'entry_title' => 'Business Control diary 4 · Sefu Osei Yarrowpoint · Yarrowpoint',
                'happened_on' => '2026-12-09',
                'follow_up_on' => '2026-12-09',
                'attachment_ref' => 'Nairobi File reference 4',
                'minutes_spent' => 67,
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'business-control-open'],
            [
                'title' => 'How Yarrowpoint opens Business Control',
                'excerpt' => 'Nairobi is where Yarrowpoint put Business Control. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Yarrowpoint in Nairobi runs Business Control from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'business-control-monday'],
            [
                'title' => 'Business Control Monday checklist',
                'category' => 'local business',
                'body' => 'Open Business Control, then Money · Yarrowpoint, then Diary · Yarrowpoint. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
