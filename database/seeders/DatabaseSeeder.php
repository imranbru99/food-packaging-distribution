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
                'phone' => '(317) 555-0614',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@cratewell.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(317) 555-0614',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'dispatch@cratewell.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(317) 555-0614',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Cratewell Foods',
            'company_phone' => '(317) 555-0614',
            'company_email' => 'hello@cratewell.example',
            'whatsapp' => '13175550614',
            'service_area' => 'Indianapolis, Carmel, Greenwood & Central Indiana corridors',
            'tax_rate' => '7.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Primary Pack Line Hour', 'sku' => 'CW-PRIM', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 180, 'stock_qty' => 999],
            ['name' => 'Case Pack Lot', 'sku' => 'CW-CASE', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Cold Route Stop', 'sku' => 'CW-COLD', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 75, 'stock_qty' => 999],
            ['name' => 'Cross-Dock Slot', 'sku' => 'CW-XDOC', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 55, 'stock_qty' => 999],
            ['name' => 'Corrugate Bundle', 'sku' => 'SUP-BOX', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 0, 'stock_qty' => 200],
            ['name' => 'Temp Logger Pack', 'sku' => 'SUP-TEMP', 'category' => 'supplies', 'unit_cost' => 8, 'unit_price' => 0, 'stock_qty' => 60],
            ['name' => 'Retail Insert Kit', 'sku' => 'RTL-INS', 'category' => 'retail', 'unit_cost' => 5, 'unit_price' => 18, 'stock_qty' => 140],
            ['name' => 'Pallet Jack Day Kit', 'sku' => 'EQ-PAL', 'category' => 'equipment', 'unit_cost' => 6, 'unit_price' => 0, 'stock_qty' => 20],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Rachel Quinn', 'email' => 'rachel@midwestgrocer.example', 'phone' => '(317) 555-4701', 'company' => 'Midwest Grocer Co-op', 'city' => 'Indianapolis', 'state' => 'IN', 'zip' => '46204', 'address' => '100 N Illinois St'],
            ['name' => 'Derek Holt', 'email' => 'derek@carmelmeals.example', 'phone' => '(317) 555-4710', 'company' => 'Carmel Meals', 'city' => 'Carmel', 'state' => 'IN', 'zip' => '46032', 'address' => '500 E Main St'],
            ['name' => 'Priya Nair', 'email' => 'ops@greenwoodfresh.example', 'phone' => '(317) 555-4799', 'company' => 'Greenwood Fresh', 'city' => 'Greenwood', 'state' => 'IN', 'zip' => '46143', 'address' => '800 US-31'],
            ['name' => 'Ben Ortiz', 'email' => 'ben.ortiz@example.com', 'phone' => '(317) 555-4488', 'company' => 'Ortiz Snacks LLC', 'city' => 'Indianapolis', 'state' => 'IN', 'zip' => '46268', 'address' => '4200 W 96th St'],
            ['name' => 'Hannah Lee', 'email' => 'hannah@circlecitybrands.example', 'phone' => '(317) 555-4477', 'company' => 'Circle City Brands', 'city' => 'Indianapolis', 'state' => 'IN', 'zip' => '46202', 'address' => '300 E Fall Creek'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Retail kits — Midwest Grocer', 'service_type' => 'retail', 'status' => 'scheduled', 'sq_ft' => 400, 'quoted_amount' => 7200],
            ['customer' => 1, 'title' => 'Cold route — Carmel Meals', 'service_type' => 'cold', 'status' => 'in_progress', 'sq_ft' => 28, 'quoted_amount' => 2100],
            ['customer' => 2, 'title' => 'Case pack — Greenwood Fresh', 'service_type' => 'secondary', 'status' => 'quoted', 'sq_ft' => 600, 'quoted_amount' => 5400],
            ['customer' => 3, 'title' => 'Primary line — Ortiz Snacks', 'service_type' => 'primary', 'status' => 'completed', 'sq_ft' => 12, 'quoted_amount' => 2160, 'final_amount' => 2160],
            ['customer' => 4, 'title' => 'Fulfillment — Circle City Brands', 'service_type' => 'fulfill', 'status' => 'invoiced', 'sq_ft' => 180, 'quoted_amount' => 3600, 'final_amount' => 3600],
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
                    'notes' => 'Seeded demo job for Cratewell ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.00/100), 2) : 0,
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
            ['title' => 'Dock window — Carmel Meals'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'service',
                'starts_at' => now()->addDays(1)->setTime(7, 0),
                'ends_at' => now()->addDays(1)->setTime(9, 0),
                'status' => 'scheduled',
                'location' => $customers[1]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Pack consult — Greenwood'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Lot IDs Beat Mystery Pallets',
                'excerpt' => 'Recalls and retail audits need paper trails.',
                'cover' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Cratewell keeps lot notes on every ticket so buyers can answer questions fast.",
            ],
            [
                'title' => 'Central Indiana Routes and Dock Reality',
                'excerpt' => 'ETAs fail when docks are fantasies.',
                'cover' => 'https://images.unsplash.com/photo-1566576912321-d58ddd7a6088?auto=format&fit=crop&w=1200&q=80',
                'body' => "We pace stops around how Indy and Carmel docks actually open.",
            ],
            [
                'title' => 'Retail-Ready Kits That Save Floor Labor',
                'excerpt' => 'Display packs should not invent work.',
                'cover' => 'https://images.unsplash.com/photo-1553413077-190dd305871c?auto=format&fit=crop&w=1200&q=80',
                'body' => "Kits include count sheets and insert placement before the truck leaves.",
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
            ['category' => 'issues', 'title' => 'Cases arrived crushed', 'body' => "Confirm stack pattern and void fill on the ticket. Photograph dock condition on receipt."],
            ['category' => 'issues', 'title' => 'Cold route temp exception', 'body' => "Check logger notes on the load ticket. Prefer morning windows in summer heat."],
            ['category' => 'guides', 'title' => 'Prep for a packaging run', 'body' => "1. Confirm SKU specs.
2. Share label artwork.
3. Set lot rules.
4. Lock ship window."],
            ['category' => 'guides', 'title' => 'From pack line to dock', 'body' => "Stage.
Pack.
Label.
Temp check.
Load.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add buyer accounts.
2. Create a load ticket.
3. Schedule dock windows.
4. Track packaging stock.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: loads, inventory, invoices, scheduling.
Staff: dock notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Corrugate stock shows zero mid-week', 'body' => "Reconcile open pack tickets holding materials. Restock high-use sizes. Adjust stock_qty after count."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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

        $this->call(BusinessOpsSeeder::class);
    }
}
