<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(303) 555-0843',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@peakridgedx.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(303) 555-0843',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'ops@peakridgedx.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(303) 555-0843',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Peakridge Prostate Diagnostics',
            'company_phone' => '(303) 555-0843',
            'company_email' => 'hello@peakridgedx.example',
            'whatsapp' => '13035550843',
            'service_area' => 'Denver, Aurora, Boulder & Front Range',
            'tax_rate' => '8.31',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Multiparametric Prostate MRI', 'sku' => 'PR-MRI', 'category' => 'service', 'unit_cost' => 620, 'unit_price' => 2100, 'stock_qty' => 999],
            ['name' => 'PSA / Free-PSA Panel', 'sku' => 'PR-PSA', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 180, 'stock_qty' => 999],
            ['name' => 'MRI-US Fusion Biopsy', 'sku' => 'PR-FUS', 'category' => 'service', 'unit_cost' => 980, 'unit_price' => 3400, 'stock_qty' => 999],
            ['name' => 'Genomic Risk Panel', 'sku' => 'PR-GEN', 'category' => 'service', 'unit_cost' => 740, 'unit_price' => 2600, 'stock_qty' => 999],
            ['name' => 'Urodynamic Screening Visit', 'sku' => 'PR-URO', 'category' => 'service', 'unit_cost' => 160, 'unit_price' => 520, 'stock_qty' => 999],
            ['name' => 'Result Review Slot', 'sku' => 'PR-REV', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 380, 'stock_qty' => 999],
            ['name' => 'Biopsy Needle Kit', 'sku' => 'PR-NEE', 'category' => 'supplies', 'unit_cost' => 62, 'unit_price' => 0, 'stock_qty' => 45],
            ['name' => 'MRI Prep Bundle', 'sku' => 'PR-PREP', 'category' => 'supplies', 'unit_cost' => 28, 'unit_price' => 0, 'stock_qty' => 80],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Derek Hahn', 'email' => 'derek@example.com', 'phone' => '(303) 555-7401', 'company' => null, 'city' => 'Denver', 'state' => 'CO', 'zip' => '80238', 'address' => '8354 E Northfield Blvd'],
            ['name' => 'Carlos Mendez', 'email' => 'carlos@fronturology.example', 'phone' => '(303) 555-7410', 'company' => 'Front Range Urology', 'city' => 'Aurora', 'state' => 'CO', 'zip' => '80045', 'address' => '12605 E 16th Ave'],
            ['name' => 'Owen Brooks', 'email' => 'ops@boulderuro.org', 'phone' => '(303) 555-7499', 'company' => 'Boulder Urology Partners', 'city' => 'Boulder', 'state' => 'CO', 'zip' => '80302', 'address' => '4745 Arapahoe Ave'],
            ['name' => 'Nathan Kim', 'email' => 'nathan.kim@example.com', 'phone' => '(720) 555-4188', 'company' => null, 'city' => 'Lakewood', 'state' => 'CO', 'zip' => '80226', 'address' => '200 Wadsworth Blvd'],
            ['name' => 'Victor Alvarez', 'email' => 'victor@milehighmens.example', 'phone' => '(303) 555-4177', 'company' => 'Mile High Men\'s Health', 'city' => 'Denver', 'state' => 'CO', 'zip' => '80218', 'address' => '1960 N Ogden St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'mpMRI — Hahn', 'service_type' => 'mri', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 2100],
            ['customer' => 1, 'title' => 'Fusion biopsy — Front Range Urology', 'service_type' => 'fusion', 'status' => 'in_progress', 'sq_ft' => 3, 'quoted_amount' => 3400],
            ['customer' => 2, 'title' => 'PSA panel series — Boulder Urology', 'service_type' => 'psa', 'status' => 'quoted', 'sq_ft' => 4, 'quoted_amount' => 720],
            ['customer' => 3, 'title' => 'Genomic panel — Kim', 'service_type' => 'genomic', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 2600, 'final_amount' => 2600],
            ['customer' => 4, 'title' => 'Result review — Mile High', 'service_type' => 'review', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 380, 'final_amount' => 380],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for Peakridge ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.31/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.31/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.31/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'MRI prep — Hahn'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'imaging',
                'starts_at' => now()->addDays(1)->setTime(7, 0),
                'ends_at' => now()->addDays(1)->setTime(9, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Fusion biopsy — Front Range Urology'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'procedure',
                'starts_at' => now()->addDays(2)->setTime(10, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why PI-RADS Notes Belong on One Workup Board',
                'excerpt' => 'Targets get lost between portals.',
                'cover' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Peakridge keeps scoring and target maps on the diagnostic job before fusion day.",
            ],
            [
                'title' => 'PSA Trends Patients Can Actually See',
                'excerpt' => 'Single numbers miss the story.',
                'cover' => 'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?auto=format&fit=crop&w=1200&q=80',
                'body' => "Serial PSA panels publish trend views beside the pathway file.",
            ],
            [
                'title' => 'Fusion Biopsy Logistics Without Mystery Couriers',
                'excerpt' => 'Specimen handoffs delay decisions.',
                'cover' => 'https://images.unsplash.com/photo-1505751172876-fa1923c5c528?auto=format&fit=crop&w=1200&q=80',
                'body' => "We attach courier ETAs and pathology windows patients can follow.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'MRI prep incomplete on arrival', 'body' => "1. Pause check-in.
2. Confirm bowel prep and metal screening.
3. Reschedule same-day if possible.
4. Note on workup job."],
            ['category' => 'issues', 'title' => 'Fusion target map missing', 'body' => "Confirm MRI upload, regenerate map, delay biopsy until targets verified."],
            ['category' => 'guides', 'title' => 'First prostate diagnostic visit checklist', 'body' => "1. Bring prior PSA labs.
2. Medication list.
3. Arrive 30 minutes early.
4. Confirm MRI prep instructions."],
            ['category' => 'guides', 'title' => 'From elevated PSA to result review', 'body' => "PSA panel.
MRI.
Target map.
Fusion biopsy.
Pathology/genomics.
Review slot.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add patients/referrers.
2. Create workup jobs.
3. Schedule MRI/biopsy.
4. Track kits and prep bundles.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: workups, inventory, invoices, scheduling.
Staff: front-desk status updates."],
            ['category' => 'troubleshoot', 'title' => 'Needle kit stock shows zero', 'body' => "Check open fusion jobs still holding kits. Return on completed cases. Adjust after count."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }
    }
}
