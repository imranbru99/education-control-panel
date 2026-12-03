<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\EducationControlPanelRecord;
use App\Models\EducationControlPanelParty;
use App\Models\EducationControlPanelCash;
use App\Models\EducationControlPanelCrew;
use App\Models\EducationControlPanelSupply;
use App\Models\EducationControlPanelDiary;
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
                'name' => 'Anchorroom Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5500000377',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@education-control-panel.test'],
            [
                'name' => 'Mateo Almeida Anchorroom',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+55000003771',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@education-control-panel.test'],
            [
                'name' => 'Sofia Costa Anchorroom',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+55000003772',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Anchorroom',
            'legal_name' => 'Anchorroom Education Control Panel',
            'tagline' => 'Education Control Panel in Sao Paulo',
            'brand_color' => '#7c2d12',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Brazil',
            'city' => 'Sao Paulo',
            'currency' => 'BRL',
            'address' => '477 Avenida Paulista, Sao Paulo, Brazil',
            'timezone' => 'America/Sao_Paulo',
            'locale' => 'pt_BR',
            'company_phone' => '+5500000377',
            'company_email' => 'hello@education-control-panel.test',
            'whatsapp' => '5500000377',
            'service_area' => 'Sao Paulo, Brazil',
            'tax_name' => 'ICMS',
            'tax_rate' => '18',
            'invoice_prefix' => 'ANCH-0377',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                EducationControlPanelRecord::query()->updateOrCreate(
            ['student_code' => 'Education Control Panel record 1 · Mateo Almeida Anchorroom · Anchorroom'],
            [
                'student_code' => 'Education Control Panel record 1 · Mateo Almeida Anchorroom · Anchorroom',
                'course_name' => 'Mateo Almeida Anchorroom',
                'session_on' => '2026-12-27',
                'class_note' => 'Education Control Panel record 1 · Mateo Almeida Anchorroom · Anchorroom is a education row for Anchorroom in Sao Paulo, Brazil. The amount on this row is 2403.00 BRL. It belongs on the Education Control Panel book and is not reused by another application.',
                'channel_name' => 'Mateo Almeida Anchorroom',
                'money_amount' => 2403.00
            ]
        );
        EducationControlPanelRecord::query()->updateOrCreate(
            ['student_code' => 'Education Control Panel record 2 · Sofia Costa Anchorroom · Anchorroom'],
            [
                'student_code' => 'Education Control Panel record 2 · Sofia Costa Anchorroom · Anchorroom',
                'course_name' => 'Sofia Costa Anchorroom',
                'session_on' => '2026-12-01',
                'class_note' => 'Education Control Panel record 2 · Sofia Costa Anchorroom · Anchorroom is a education row for Anchorroom in Sao Paulo, Brazil. The amount on this row is 2427.00 BRL. It belongs on the Education Control Panel book and is not reused by another application.',
                'channel_name' => 'Sofia Costa Anchorroom',
                'money_amount' => 2427.00
            ]
        );
        EducationControlPanelRecord::query()->updateOrCreate(
            ['student_code' => 'Education Control Panel record 3 · Camila Almeida Anchorroom · Anchorroom'],
            [
                'student_code' => 'Education Control Panel record 3 · Camila Almeida Anchorroom · Anchorroom',
                'course_name' => 'Camila Almeida Anchorroom',
                'session_on' => '2026-12-02',
                'class_note' => 'Education Control Panel record 3 · Camila Almeida Anchorroom · Anchorroom is a education row for Anchorroom in Sao Paulo, Brazil. The amount on this row is 2451.00 BRL. It belongs on the Education Control Panel book and is not reused by another application.',
                'channel_name' => 'Camila Almeida Anchorroom',
                'money_amount' => 2451.00
            ]
        );
        EducationControlPanelRecord::query()->updateOrCreate(
            ['student_code' => 'Education Control Panel record 4 · Andre Costa Anchorroom · Anchorroom'],
            [
                'student_code' => 'Education Control Panel record 4 · Andre Costa Anchorroom · Anchorroom',
                'course_name' => 'Andre Costa Anchorroom',
                'session_on' => '2026-12-03',
                'class_note' => 'Education Control Panel record 4 · Andre Costa Anchorroom · Anchorroom is a education row for Anchorroom in Sao Paulo, Brazil. The amount on this row is 2475.00 BRL. It belongs on the Education Control Panel book and is not reused by another application.',
                'channel_name' => 'Andre Costa Anchorroom',
                'money_amount' => 2475.00
            ]
        );
        EducationControlPanelParty::query()->updateOrCreate(
            ['learner_name' => 'Education Control Panel party 1 · Lucia Almeida Anchorroom · Anchorroom'],
            [
                'learner_name' => 'Education Control Panel party 1 · Lucia Almeida Anchorroom · Anchorroom',
                'guardian_name' => 'Lucia Almeida Anchorroom',
                'attendance_pct' => 19,
                'active_student' => true,
                'since_on' => '2026-12-27',
                'tax_amount' => 2414.00
            ]
        );
        EducationControlPanelParty::query()->updateOrCreate(
            ['learner_name' => 'Education Control Panel party 2 · Diego Costa Anchorroom · Anchorroom'],
            [
                'learner_name' => 'Education Control Panel party 2 · Diego Costa Anchorroom · Anchorroom',
                'guardian_name' => 'Diego Costa Anchorroom',
                'attendance_pct' => 24,
                'active_student' => false,
                'since_on' => '2026-12-01',
                'tax_amount' => 2438.00
            ]
        );
        EducationControlPanelParty::query()->updateOrCreate(
            ['learner_name' => 'Education Control Panel party 3 · Valentina Almeida Anchorroom · Anchorroom'],
            [
                'learner_name' => 'Education Control Panel party 3 · Valentina Almeida Anchorroom · Anchorroom',
                'guardian_name' => 'Valentina Almeida Anchorroom',
                'attendance_pct' => 29,
                'active_student' => true,
                'since_on' => '2026-12-02',
                'tax_amount' => 2462.00
            ]
        );
        EducationControlPanelParty::query()->updateOrCreate(
            ['learner_name' => 'Education Control Panel party 4 · Noah Costa Anchorroom · Anchorroom'],
            [
                'learner_name' => 'Education Control Panel party 4 · Noah Costa Anchorroom · Anchorroom',
                'guardian_name' => 'Noah Costa Anchorroom',
                'attendance_pct' => 34,
                'active_student' => false,
                'since_on' => '2026-12-03',
                'tax_amount' => 2486.00
            ]
        );
        EducationControlPanelCash::query()->updateOrCreate(
            ['reference_code' => 'Education Control Panel cash 1 · Isabella Almeida Anchorroom · Anchorroom'],
            [
                'reference_code' => 'Education Control Panel cash 1 · Isabella Almeida Anchorroom · Anchorroom',
                'approved_flag' => true,
                'due_on' => '2026-12-27',
                'tax_amount' => 2425.00,
                'paid_amount' => 2425.00,
                'money_state' => 'draft'
            ]
        );
        EducationControlPanelCash::query()->updateOrCreate(
            ['reference_code' => 'Education Control Panel cash 2 · Leo Costa Anchorroom · Anchorroom'],
            [
                'reference_code' => 'Education Control Panel cash 2 · Leo Costa Anchorroom · Anchorroom',
                'approved_flag' => false,
                'due_on' => '2026-12-01',
                'tax_amount' => 2449.00,
                'paid_amount' => 2449.00,
                'money_state' => 'sent'
            ]
        );
        EducationControlPanelCash::query()->updateOrCreate(
            ['reference_code' => 'Education Control Panel cash 3 · Maya Almeida Anchorroom · Anchorroom'],
            [
                'reference_code' => 'Education Control Panel cash 3 · Maya Almeida Anchorroom · Anchorroom',
                'approved_flag' => true,
                'due_on' => '2026-12-02',
                'tax_amount' => 2473.00,
                'paid_amount' => 2473.00,
                'money_state' => 'partial'
            ]
        );
        EducationControlPanelCash::query()->updateOrCreate(
            ['reference_code' => 'Education Control Panel cash 4 · Owen Costa Anchorroom · Anchorroom'],
            [
                'reference_code' => 'Education Control Panel cash 4 · Owen Costa Anchorroom · Anchorroom',
                'approved_flag' => false,
                'due_on' => '2026-12-03',
                'tax_amount' => 2497.00,
                'paid_amount' => 2497.00,
                'money_state' => 'paid'
            ]
        );
        EducationControlPanelCrew::query()->updateOrCreate(
            ['station_name' => 'Education Control Panel crew 1 · Mateo Almeida Anchorroom · Anchorroom'],
            [
                'station_name' => 'Education Control Panel crew 1 · Mateo Almeida Anchorroom · Anchorroom',
                'review_on' => '2026-12-27',
                'crew_note' => 'Education Control Panel crew 1 · Mateo Almeida Anchorroom · Anchorroom is a education row for Anchorroom in Sao Paulo, Brazil. The amount on this row is 2436.00 BRL. It belongs on the Crew · Sao Paulo book and is not reused by another application.',
                'language_name' => 'Mateo Almeida Anchorroom',
                'hourly_rate' => 2436.00,
                'hired_on' => '2026-12-27'
            ]
        );
        EducationControlPanelCrew::query()->updateOrCreate(
            ['station_name' => 'Education Control Panel crew 2 · Sofia Costa Anchorroom · Anchorroom'],
            [
                'station_name' => 'Education Control Panel crew 2 · Sofia Costa Anchorroom · Anchorroom',
                'review_on' => '2026-12-01',
                'crew_note' => 'Education Control Panel crew 2 · Sofia Costa Anchorroom · Anchorroom is a education row for Anchorroom in Sao Paulo, Brazil. The amount on this row is 2460.00 BRL. It belongs on the Crew · Sao Paulo book and is not reused by another application.',
                'language_name' => 'Sofia Costa Anchorroom',
                'hourly_rate' => 2460.00,
                'hired_on' => '2026-12-01'
            ]
        );
        EducationControlPanelCrew::query()->updateOrCreate(
            ['station_name' => 'Education Control Panel crew 3 · Camila Almeida Anchorroom · Anchorroom'],
            [
                'station_name' => 'Education Control Panel crew 3 · Camila Almeida Anchorroom · Anchorroom',
                'review_on' => '2026-12-02',
                'crew_note' => 'Education Control Panel crew 3 · Camila Almeida Anchorroom · Anchorroom is a education row for Anchorroom in Sao Paulo, Brazil. The amount on this row is 2484.00 BRL. It belongs on the Crew · Sao Paulo book and is not reused by another application.',
                'language_name' => 'Camila Almeida Anchorroom',
                'hourly_rate' => 2484.00,
                'hired_on' => '2026-12-02'
            ]
        );
        EducationControlPanelCrew::query()->updateOrCreate(
            ['station_name' => 'Education Control Panel crew 4 · Andre Costa Anchorroom · Anchorroom'],
            [
                'station_name' => 'Education Control Panel crew 4 · Andre Costa Anchorroom · Anchorroom',
                'review_on' => '2026-12-03',
                'crew_note' => 'Education Control Panel crew 4 · Andre Costa Anchorroom · Anchorroom is a education row for Anchorroom in Sao Paulo, Brazil. The amount on this row is 2508.00 BRL. It belongs on the Crew · Sao Paulo book and is not reused by another application.',
                'language_name' => 'Andre Costa Anchorroom',
                'hourly_rate' => 2508.00,
                'hired_on' => '2026-12-03'
            ]
        );
        EducationControlPanelSupply::query()->updateOrCreate(
            ['contact_name' => 'Education Control Panel supply 1 · Lucia Almeida Anchorroom · Anchorroom'],
            [
                'contact_name' => 'Education Control Panel supply 1 · Lucia Almeida Anchorroom · Anchorroom',
                'quality_ok' => true,
                'supply_note' => 'Education Control Panel supply 1 · Lucia Almeida Anchorroom · Anchorroom is a education row for Anchorroom in Sao Paulo, Brazil. The amount on this row is 2447.00 BRL. It belongs on the Suppliers · Education Control Panel book and is not reused by another application.',
                'tax_number' => 'Sao Paulo Tax number 1',
                'pack_qty' => 19,
                'next_delivery' => '2026-12-27'
            ]
        );
        EducationControlPanelSupply::query()->updateOrCreate(
            ['contact_name' => 'Education Control Panel supply 2 · Diego Costa Anchorroom · Anchorroom'],
            [
                'contact_name' => 'Education Control Panel supply 2 · Diego Costa Anchorroom · Anchorroom',
                'quality_ok' => false,
                'supply_note' => 'Education Control Panel supply 2 · Diego Costa Anchorroom · Anchorroom is a education row for Anchorroom in Sao Paulo, Brazil. The amount on this row is 2471.00 BRL. It belongs on the Suppliers · Education Control Panel book and is not reused by another application.',
                'tax_number' => 'Sao Paulo Tax number 2',
                'pack_qty' => 24,
                'next_delivery' => '2026-12-01'
            ]
        );
        EducationControlPanelSupply::query()->updateOrCreate(
            ['contact_name' => 'Education Control Panel supply 3 · Valentina Almeida Anchorroom · Anchorroom'],
            [
                'contact_name' => 'Education Control Panel supply 3 · Valentina Almeida Anchorroom · Anchorroom',
                'quality_ok' => true,
                'supply_note' => 'Education Control Panel supply 3 · Valentina Almeida Anchorroom · Anchorroom is a education row for Anchorroom in Sao Paulo, Brazil. The amount on this row is 2495.00 BRL. It belongs on the Suppliers · Education Control Panel book and is not reused by another application.',
                'tax_number' => 'Sao Paulo Tax number 3',
                'pack_qty' => 29,
                'next_delivery' => '2026-12-02'
            ]
        );
        EducationControlPanelSupply::query()->updateOrCreate(
            ['contact_name' => 'Education Control Panel supply 4 · Noah Costa Anchorroom · Anchorroom'],
            [
                'contact_name' => 'Education Control Panel supply 4 · Noah Costa Anchorroom · Anchorroom',
                'quality_ok' => false,
                'supply_note' => 'Education Control Panel supply 4 · Noah Costa Anchorroom · Anchorroom is a education row for Anchorroom in Sao Paulo, Brazil. The amount on this row is 2519.00 BRL. It belongs on the Suppliers · Education Control Panel book and is not reused by another application.',
                'tax_number' => 'Sao Paulo Tax number 4',
                'pack_qty' => 34,
                'next_delivery' => '2026-12-03'
            ]
        );
        EducationControlPanelDiary::query()->updateOrCreate(
            ['owner_name' => 'Education Control Panel diary 1 · Isabella Almeida Anchorroom · Anchorroom'],
            [
                'owner_name' => 'Education Control Panel diary 1 · Isabella Almeida Anchorroom · Anchorroom',
                'severity' => 'info',
                'witness_name' => 'Isabella Almeida Anchorroom',
                'public_flag' => true,
                'next_step' => 'Sao Paulo Next step 1',
                'diary_note' => 'Education Control Panel diary 1 · Isabella Almeida Anchorroom · Anchorroom is a education row for Anchorroom in Sao Paulo, Brazil. The amount on this row is 2458.00 BRL. It belongs on the Diary · Anchorroom book and is not reused by another application.'
            ]
        );
        EducationControlPanelDiary::query()->updateOrCreate(
            ['owner_name' => 'Education Control Panel diary 2 · Leo Costa Anchorroom · Anchorroom'],
            [
                'owner_name' => 'Education Control Panel diary 2 · Leo Costa Anchorroom · Anchorroom',
                'severity' => 'watch',
                'witness_name' => 'Leo Costa Anchorroom',
                'public_flag' => false,
                'next_step' => 'Sao Paulo Next step 2',
                'diary_note' => 'Education Control Panel diary 2 · Leo Costa Anchorroom · Anchorroom is a education row for Anchorroom in Sao Paulo, Brazil. The amount on this row is 2482.00 BRL. It belongs on the Diary · Anchorroom book and is not reused by another application.'
            ]
        );
        EducationControlPanelDiary::query()->updateOrCreate(
            ['owner_name' => 'Education Control Panel diary 3 · Maya Almeida Anchorroom · Anchorroom'],
            [
                'owner_name' => 'Education Control Panel diary 3 · Maya Almeida Anchorroom · Anchorroom',
                'severity' => 'act',
                'witness_name' => 'Maya Almeida Anchorroom',
                'public_flag' => true,
                'next_step' => 'Sao Paulo Next step 3',
                'diary_note' => 'Education Control Panel diary 3 · Maya Almeida Anchorroom · Anchorroom is a education row for Anchorroom in Sao Paulo, Brazil. The amount on this row is 2506.00 BRL. It belongs on the Diary · Anchorroom book and is not reused by another application.'
            ]
        );
        EducationControlPanelDiary::query()->updateOrCreate(
            ['owner_name' => 'Education Control Panel diary 4 · Owen Costa Anchorroom · Anchorroom'],
            [
                'owner_name' => 'Education Control Panel diary 4 · Owen Costa Anchorroom · Anchorroom',
                'severity' => 'stop',
                'witness_name' => 'Owen Costa Anchorroom',
                'public_flag' => false,
                'next_step' => 'Sao Paulo Next step 4',
                'diary_note' => 'Education Control Panel diary 4 · Owen Costa Anchorroom · Anchorroom is a education row for Anchorroom in Sao Paulo, Brazil. The amount on this row is 2530.00 BRL. It belongs on the Diary · Anchorroom book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'education-control-panel-open'],
            [
                'title' => 'How Anchorroom opens Education Control Panel',
                'excerpt' => 'Education Control Panel is the operating desk Anchorroom uses in Sao Paulo for education work: customers, stock, money, and the people on the campus.',
                'body' => 'Anchorroom in Sao Paulo runs Education Control Panel from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'education-control-panel-monday'],
            [
                'title' => 'Education Control Panel Monday checklist',
                'category' => 'education',
                'body' => 'Open Education Control Panel, then Money · Anchorroom, then Diary · Anchorroom. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
