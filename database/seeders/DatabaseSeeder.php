<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\GradeBookRecord;
use App\Models\GradeBookParty;
use App\Models\GradeBookCash;
use App\Models\GradeBookCrew;
use App\Models\GradeBookSupply;
use App\Models\GradeBookDiary;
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
                'name' => 'Umberandco Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+97100000347',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@grade-book.test'],
            [
                'name' => 'Omar Rahal Umberandco',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+971000003471',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@grade-book.test'],
            [
                'name' => 'Layla Farouk Umberandco',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+971000003472',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Umberandco',
            'legal_name' => 'Umberandco Grade Book',
            'tagline' => 'Grade Book in Dubai',
            'brand_color' => '#be123c',
            'logo_path' => 'brand/logo.svg',
            'country' => 'United Arab Emirates',
            'city' => 'Dubai',
            'currency' => 'AED',
            'address' => '447 Sheikh Zayed Road, Dubai, United Arab Emirates',
            'timezone' => 'Asia/Dubai',
            'locale' => 'en_AE',
            'company_phone' => '+97100000347',
            'company_email' => 'hello@grade-book.test',
            'whatsapp' => '97100000347',
            'service_area' => 'Dubai, United Arab Emirates',
            'tax_name' => 'VAT',
            'tax_rate' => '5',
            'invoice_prefix' => 'UMBE-0347',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                GradeBookRecord::query()->updateOrCreate(
            ['student_code' => 'Grade Book record 1 · Omar Rahal Umberandco · Umberandco'],
            [
                'student_code' => 'Grade Book record 1 · Omar Rahal Umberandco · Umberandco',
                'course_name' => 'Omar Rahal Umberandco',
                'fee_balance' => 1833.00,
                'money_amount' => 1833.00,
                'handler_name' => 'Omar Rahal Umberandco',
                'renewal_on' => '2026-12-24'
            ]
        );
        GradeBookRecord::query()->updateOrCreate(
            ['student_code' => 'Grade Book record 2 · Layla Farouk Umberandco · Umberandco'],
            [
                'student_code' => 'Grade Book record 2 · Layla Farouk Umberandco · Umberandco',
                'course_name' => 'Layla Farouk Umberandco',
                'fee_balance' => 1857.00,
                'money_amount' => 1857.00,
                'handler_name' => 'Layla Farouk Umberandco',
                'renewal_on' => '2026-12-25'
            ]
        );
        GradeBookRecord::query()->updateOrCreate(
            ['student_code' => 'Grade Book record 3 · Hassan Rahal Umberandco · Umberandco'],
            [
                'student_code' => 'Grade Book record 3 · Hassan Rahal Umberandco · Umberandco',
                'course_name' => 'Hassan Rahal Umberandco',
                'fee_balance' => 1881.00,
                'money_amount' => 1881.00,
                'handler_name' => 'Hassan Rahal Umberandco',
                'renewal_on' => '2026-12-26'
            ]
        );
        GradeBookRecord::query()->updateOrCreate(
            ['student_code' => 'Grade Book record 4 · Yara Farouk Umberandco · Umberandco'],
            [
                'student_code' => 'Grade Book record 4 · Yara Farouk Umberandco · Umberandco',
                'course_name' => 'Yara Farouk Umberandco',
                'fee_balance' => 1905.00,
                'money_amount' => 1905.00,
                'handler_name' => 'Yara Farouk Umberandco',
                'renewal_on' => '2026-12-27'
            ]
        );
        GradeBookParty::query()->updateOrCreate(
            ['learner_name' => 'Grade Book party 1 · Karim Rahal Umberandco · Umberandco'],
            [
                'learner_name' => 'Grade Book party 1 · Karim Rahal Umberandco · Umberandco',
                'guardian_name' => 'Karim Rahal Umberandco',
                'attendance_pct' => 79,
                'enrolled_on' => '2026-12-24',
                'contact_name' => 'Karim Rahal Umberandco',
                'opened_on' => '2026-12-24'
            ]
        );
        GradeBookParty::query()->updateOrCreate(
            ['learner_name' => 'Grade Book party 2 · Hiba Farouk Umberandco · Umberandco'],
            [
                'learner_name' => 'Grade Book party 2 · Hiba Farouk Umberandco · Umberandco',
                'guardian_name' => 'Hiba Farouk Umberandco',
                'attendance_pct' => 84,
                'enrolled_on' => '2026-12-25',
                'contact_name' => 'Hiba Farouk Umberandco',
                'opened_on' => '2026-12-25'
            ]
        );
        GradeBookParty::query()->updateOrCreate(
            ['learner_name' => 'Grade Book party 3 · Samir Rahal Umberandco · Umberandco'],
            [
                'learner_name' => 'Grade Book party 3 · Samir Rahal Umberandco · Umberandco',
                'guardian_name' => 'Samir Rahal Umberandco',
                'attendance_pct' => 89,
                'enrolled_on' => '2026-12-26',
                'contact_name' => 'Samir Rahal Umberandco',
                'opened_on' => '2026-12-26'
            ]
        );
        GradeBookParty::query()->updateOrCreate(
            ['learner_name' => 'Grade Book party 4 · Dina Farouk Umberandco · Umberandco'],
            [
                'learner_name' => 'Grade Book party 4 · Dina Farouk Umberandco · Umberandco',
                'guardian_name' => 'Dina Farouk Umberandco',
                'attendance_pct' => 4,
                'enrolled_on' => '2026-12-27',
                'contact_name' => 'Dina Farouk Umberandco',
                'opened_on' => '2026-12-27'
            ]
        );
        GradeBookCash::query()->updateOrCreate(
            ['reference_code' => 'Grade Book cash 1 · Rashid Rahal Umberandco · Umberandco'],
            [
                'reference_code' => 'Grade Book cash 1 · Rashid Rahal Umberandco · Umberandco',
                'receipt_sent' => true,
                'late_fee' => 1855.00,
                'approved_flag' => true,
                'issued_on' => '2026-12-24',
                'paid_amount' => 1855.00
            ]
        );
        GradeBookCash::query()->updateOrCreate(
            ['reference_code' => 'Grade Book cash 2 · Salma Farouk Umberandco · Umberandco'],
            [
                'reference_code' => 'Grade Book cash 2 · Salma Farouk Umberandco · Umberandco',
                'receipt_sent' => false,
                'late_fee' => 1879.00,
                'approved_flag' => false,
                'issued_on' => '2026-12-25',
                'paid_amount' => 1879.00
            ]
        );
        GradeBookCash::query()->updateOrCreate(
            ['reference_code' => 'Grade Book cash 3 · Farid Rahal Umberandco · Umberandco'],
            [
                'reference_code' => 'Grade Book cash 3 · Farid Rahal Umberandco · Umberandco',
                'receipt_sent' => true,
                'late_fee' => 1903.00,
                'approved_flag' => true,
                'issued_on' => '2026-12-26',
                'paid_amount' => 1903.00
            ]
        );
        GradeBookCash::query()->updateOrCreate(
            ['reference_code' => 'Grade Book cash 4 · Amira Farouk Umberandco · Umberandco'],
            [
                'reference_code' => 'Grade Book cash 4 · Amira Farouk Umberandco · Umberandco',
                'receipt_sent' => false,
                'late_fee' => 1927.00,
                'approved_flag' => false,
                'issued_on' => '2026-12-27',
                'paid_amount' => 1927.00
            ]
        );
        GradeBookCrew::query()->updateOrCreate(
            ['skill_name' => 'Grade Book crew 1 · Omar Rahal Umberandco · Umberandco'],
            [
                'skill_name' => 'Grade Book crew 1 · Omar Rahal Umberandco · Umberandco',
                'review_on' => '2026-12-24',
                'overtime_ok' => true,
                'crew_note' => 'Grade Book crew 1 · Omar Rahal Umberandco · Umberandco is a education row for Umberandco in Dubai, United Arab Emirates. The amount on this row is 1866.00 AED. It belongs on the Crew · Dubai book and is not reused by another application.',
                'language_name' => 'Omar Rahal Umberandco',
                'shift_name' => 'open'
            ]
        );
        GradeBookCrew::query()->updateOrCreate(
            ['skill_name' => 'Grade Book crew 2 · Layla Farouk Umberandco · Umberandco'],
            [
                'skill_name' => 'Grade Book crew 2 · Layla Farouk Umberandco · Umberandco',
                'review_on' => '2026-12-25',
                'overtime_ok' => false,
                'crew_note' => 'Grade Book crew 2 · Layla Farouk Umberandco · Umberandco is a education row for Umberandco in Dubai, United Arab Emirates. The amount on this row is 1890.00 AED. It belongs on the Crew · Dubai book and is not reused by another application.',
                'language_name' => 'Layla Farouk Umberandco',
                'shift_name' => 'mid'
            ]
        );
        GradeBookCrew::query()->updateOrCreate(
            ['skill_name' => 'Grade Book crew 3 · Hassan Rahal Umberandco · Umberandco'],
            [
                'skill_name' => 'Grade Book crew 3 · Hassan Rahal Umberandco · Umberandco',
                'review_on' => '2026-12-26',
                'overtime_ok' => true,
                'crew_note' => 'Grade Book crew 3 · Hassan Rahal Umberandco · Umberandco is a education row for Umberandco in Dubai, United Arab Emirates. The amount on this row is 1914.00 AED. It belongs on the Crew · Dubai book and is not reused by another application.',
                'language_name' => 'Hassan Rahal Umberandco',
                'shift_name' => 'close'
            ]
        );
        GradeBookCrew::query()->updateOrCreate(
            ['skill_name' => 'Grade Book crew 4 · Yara Farouk Umberandco · Umberandco'],
            [
                'skill_name' => 'Grade Book crew 4 · Yara Farouk Umberandco · Umberandco',
                'review_on' => '2026-12-27',
                'overtime_ok' => false,
                'crew_note' => 'Grade Book crew 4 · Yara Farouk Umberandco · Umberandco is a education row for Umberandco in Dubai, United Arab Emirates. The amount on this row is 1938.00 AED. It belongs on the Crew · Dubai book and is not reused by another application.',
                'language_name' => 'Yara Farouk Umberandco',
                'shift_name' => 'night'
            ]
        );
        GradeBookSupply::query()->updateOrCreate(
            ['currency_code' => 'Grade Book supply 1 · Karim Rahal Umberandco · Umberandco'],
            [
                'currency_code' => 'Grade Book supply 1 · Karim Rahal Umberandco · Umberandco',
                'pack_qty' => 79,
                'last_cost' => 1877.00,
                'lead_days' => 79,
                'quality_ok' => true,
                'supply_note' => 'Grade Book supply 1 · Karim Rahal Umberandco · Umberandco is a education row for Umberandco in Dubai, United Arab Emirates. The amount on this row is 1877.00 AED. It belongs on the Suppliers · Grade Book book and is not reused by another application.'
            ]
        );
        GradeBookSupply::query()->updateOrCreate(
            ['currency_code' => 'Grade Book supply 2 · Hiba Farouk Umberandco · Umberandco'],
            [
                'currency_code' => 'Grade Book supply 2 · Hiba Farouk Umberandco · Umberandco',
                'pack_qty' => 84,
                'last_cost' => 1901.00,
                'lead_days' => 84,
                'quality_ok' => false,
                'supply_note' => 'Grade Book supply 2 · Hiba Farouk Umberandco · Umberandco is a education row for Umberandco in Dubai, United Arab Emirates. The amount on this row is 1901.00 AED. It belongs on the Suppliers · Grade Book book and is not reused by another application.'
            ]
        );
        GradeBookSupply::query()->updateOrCreate(
            ['currency_code' => 'Grade Book supply 3 · Samir Rahal Umberandco · Umberandco'],
            [
                'currency_code' => 'Grade Book supply 3 · Samir Rahal Umberandco · Umberandco',
                'pack_qty' => 89,
                'last_cost' => 1925.00,
                'lead_days' => 89,
                'quality_ok' => true,
                'supply_note' => 'Grade Book supply 3 · Samir Rahal Umberandco · Umberandco is a education row for Umberandco in Dubai, United Arab Emirates. The amount on this row is 1925.00 AED. It belongs on the Suppliers · Grade Book book and is not reused by another application.'
            ]
        );
        GradeBookSupply::query()->updateOrCreate(
            ['currency_code' => 'Grade Book supply 4 · Dina Farouk Umberandco · Umberandco'],
            [
                'currency_code' => 'Grade Book supply 4 · Dina Farouk Umberandco · Umberandco',
                'pack_qty' => 4,
                'last_cost' => 1949.00,
                'lead_days' => 4,
                'quality_ok' => false,
                'supply_note' => 'Grade Book supply 4 · Dina Farouk Umberandco · Umberandco is a education row for Umberandco in Dubai, United Arab Emirates. The amount on this row is 1949.00 AED. It belongs on the Suppliers · Grade Book book and is not reused by another application.'
            ]
        );
        GradeBookDiary::query()->updateOrCreate(
            ['owner_name' => 'Grade Book diary 1 · Rashid Rahal Umberandco · Umberandco'],
            [
                'owner_name' => 'Grade Book diary 1 · Rashid Rahal Umberandco · Umberandco',
                'location_name' => 'Rashid Rahal Umberandco',
                'entry_body' => 'Grade Book diary 1 · Rashid Rahal Umberandco · Umberandco is a education row for Umberandco in Dubai, United Arab Emirates. The amount on this row is 1888.00 AED. It belongs on the Diary · Umberandco book and is not reused by another application.',
                'attachment_ref' => 'Dubai File reference 1',
                'cost_impact' => 1888.00,
                'next_step' => 'Dubai Next step 1'
            ]
        );
        GradeBookDiary::query()->updateOrCreate(
            ['owner_name' => 'Grade Book diary 2 · Salma Farouk Umberandco · Umberandco'],
            [
                'owner_name' => 'Grade Book diary 2 · Salma Farouk Umberandco · Umberandco',
                'location_name' => 'Salma Farouk Umberandco',
                'entry_body' => 'Grade Book diary 2 · Salma Farouk Umberandco · Umberandco is a education row for Umberandco in Dubai, United Arab Emirates. The amount on this row is 1912.00 AED. It belongs on the Diary · Umberandco book and is not reused by another application.',
                'attachment_ref' => 'Dubai File reference 2',
                'cost_impact' => 1912.00,
                'next_step' => 'Dubai Next step 2'
            ]
        );
        GradeBookDiary::query()->updateOrCreate(
            ['owner_name' => 'Grade Book diary 3 · Farid Rahal Umberandco · Umberandco'],
            [
                'owner_name' => 'Grade Book diary 3 · Farid Rahal Umberandco · Umberandco',
                'location_name' => 'Farid Rahal Umberandco',
                'entry_body' => 'Grade Book diary 3 · Farid Rahal Umberandco · Umberandco is a education row for Umberandco in Dubai, United Arab Emirates. The amount on this row is 1936.00 AED. It belongs on the Diary · Umberandco book and is not reused by another application.',
                'attachment_ref' => 'Dubai File reference 3',
                'cost_impact' => 1936.00,
                'next_step' => 'Dubai Next step 3'
            ]
        );
        GradeBookDiary::query()->updateOrCreate(
            ['owner_name' => 'Grade Book diary 4 · Amira Farouk Umberandco · Umberandco'],
            [
                'owner_name' => 'Grade Book diary 4 · Amira Farouk Umberandco · Umberandco',
                'location_name' => 'Amira Farouk Umberandco',
                'entry_body' => 'Grade Book diary 4 · Amira Farouk Umberandco · Umberandco is a education row for Umberandco in Dubai, United Arab Emirates. The amount on this row is 1960.00 AED. It belongs on the Diary · Umberandco book and is not reused by another application.',
                'attachment_ref' => 'Dubai File reference 4',
                'cost_impact' => 1960.00,
                'next_step' => 'Dubai Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'grade-book-open'],
            [
                'title' => 'How Umberandco opens Grade Book',
                'excerpt' => 'Umberandco keeps Grade Book on one screen so a education team in Dubai can see jobs, stock, and cash together.',
                'body' => 'Umberandco in Dubai runs Grade Book from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'grade-book-monday'],
            [
                'title' => 'Grade Book Monday checklist',
                'category' => 'education',
                'body' => 'Open Grade Book, then Money · Umberandco, then Diary · Umberandco. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
