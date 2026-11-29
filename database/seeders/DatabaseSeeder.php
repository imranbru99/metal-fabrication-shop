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
                'phone' => '(412) 555-0657',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@sparkweldworks.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(412) 555-0657',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'floor@sparkweldworks.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(412) 555-0657',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Sparkweld Works',
            'company_phone' => '(412) 555-0657',
            'company_email' => 'hello@sparkweldworks.example',
            'whatsapp' => '14125550657',
            'service_area' => 'Pittsburgh, Allegheny County, Western PA & regional industrial accounts',
            'tax_rate' => '7.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Laser Cut Hour', 'sku' => 'SW-CUT-HR', 'category' => 'service', 'unit_cost' => 85.0, 'unit_price' => 145.0, 'stock_qty' => 999],
            ['name' => 'Weld Hour', 'sku' => 'SW-WELD-HR', 'category' => 'service', 'unit_cost' => 75.0, 'unit_price' => 135.0, 'stock_qty' => 999],
            ['name' => 'Brake Form Hour', 'sku' => 'SW-BRK-HR', 'category' => 'service', 'unit_cost' => 70.0, 'unit_price' => 125.0, 'stock_qty' => 999],
            ['name' => 'Structural Assembly', 'sku' => 'SW-ASM', 'category' => 'service', 'unit_cost' => 200.0, 'unit_price' => 680.0, 'stock_qty' => 999],
            ['name' => 'Rush Repair Fee', 'sku' => 'SW-RUSH', 'category' => 'service', 'unit_cost' => 150.0, 'unit_price' => 450.0, 'stock_qty' => 999],
            ['name' => 'Mild Steel Plate (sq ft)', 'sku' => 'MAT-PLT', 'category' => 'inventory', 'unit_cost' => 4.2, 'unit_price' => 0, 'stock_qty' => 800],
            ['name' => 'Tube Stock Bundle', 'sku' => 'MAT-TUBE', 'category' => 'inventory', 'unit_cost' => 95.0, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Welding Wire Spool', 'sku' => 'CONS-WIRE', 'category' => 'inventory', 'unit_cost' => 28.0, 'unit_price' => 0, 'stock_qty' => 55],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Ray Hoffman', 'email' => 'ray@alleghenyplant.co', 'phone' => '(412) 555-9301', 'company' => 'Allegheny Plant Co', 'city' => 'Pittsburgh', 'state' => 'PA', 'zip' => '15222', 'address' => '2000 Penn Ave'],
            ['name' => 'Gina Torres', 'email' => 'gina.torres@example.com', 'phone' => '(412) 555-9310', 'company' => null, 'city' => 'Homestead', 'state' => 'PA', 'zip' => '15120', 'address' => '100 E 8th Ave'],
            ['name' => 'Brett Keller', 'email' => 'ops@three-riversfab.co', 'phone' => '(412) 555-9399', 'company' => 'Three Rivers Fab', 'city' => 'Pittsburgh', 'state' => 'PA', 'zip' => '15233', 'address' => '1400 Western Ave'],
            ['name' => 'Nora Quinn', 'email' => 'nora.quinn@example.com', 'phone' => '(412) 555-9388', 'company' => null, 'city' => 'Cranberry', 'state' => 'PA', 'zip' => '16066', 'address' => '20111 Route 19'],
            ['name' => 'Sam Patel', 'email' => 'sam@steelcitymaintenance.co', 'phone' => '(412) 555-9377', 'company' => 'Steel City Maintenance', 'city' => 'McKees Rocks', 'state' => 'PA', 'zip' => '15136', 'address' => '50 Island Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Plate nest — Allegheny Plant', 'service_type' => 'cut', 'status' => 'scheduled', 'sq_ft' => 120, 'quoted_amount' => 4200],
            ['customer' => 1, 'title' => 'Frame weld-up — Torres', 'service_type' => 'weld', 'status' => 'in_progress', 'sq_ft' => 18, 'quoted_amount' => 2430],
            ['customer' => 2, 'title' => 'Structural skid — Three Rivers', 'service_type' => 'structural', 'status' => 'quoted', 'sq_ft' => 4, 'quoted_amount' => 6800],
            ['customer' => 3, 'title' => 'Rush bracket — Quinn line', 'service_type' => 'rush', 'status' => 'completed', 'sq_ft' => 6, 'quoted_amount' => 980, 'final_amount' => 980],
            ['customer' => 4, 'title' => 'Brake parts — Steel City', 'service_type' => 'brake', 'status' => 'invoiced', 'sq_ft' => 40, 'quoted_amount' => 2800, 'final_amount' => 2800],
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
                    'notes' => 'Seeded demo job for Sparkweld ERP.',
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
            ['title' => 'Print review — Allegheny'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'cut',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Dock pickup — Three Rivers'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'structural',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Travelers Beat Grease-Pencil Notes',
                'excerpt' => 'Shop memory fails under rush load.',
                'cover' => 'https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?auto=format&fit=crop&w=1200&q=80',
                'body' => "Sparkweld attaches cut, weld, and QC steps to every job so status is visible.",
            ],
            [
                'title' => 'Heat Lots on Every Plate Issue',
                'excerpt' => 'Traceability is not optional for plant work.',
                'cover' => 'https://images.unsplash.com/photo-1581094794329-c8112c4e5190?auto=format&fit=crop&w=1200&q=80',
                'body' => "Material issues log heat lots before the first pierce.",
            ],
            [
                'title' => 'Rush Jobs Without Chaos',
                'excerpt' => 'Overtime needs a ticket, not a shout.',
                'cover' => 'https://images.unsplash.com/photo-1565043589221-1a6fd9ae45c7?auto=format&fit=crop&w=1200&q=80',
                'body' => "Rush repair jobs jump the queue with clear overtime and material holds.",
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
            ['category' => 'issues', 'title' => 'Cut parts out of tolerance', 'body' => "1. Hold the nest.
2. Recheck machine offsets.
3. Compare to print.
4. Recut or scrap with traveler note."],
            ['category' => 'issues', 'title' => 'Weld porosity on production frame', 'body' => "Pause the lot, review gas and WPS notes, and rework before powder coat."],
            ['category' => 'guides', 'title' => 'From print to ship', 'body' => "1. Quote print.
2. Lock material.
3. Nest/cut.
4. Form/weld.
5. QC.
6. Coat if needed.
7. Invoice and ship."],
            ['category' => 'guides', 'title' => 'Rush repair kickoff', 'body' => "Confirm downtime cost.
Lock material.
Assign overtime.
Update traveler priority."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add plant clients.
2. Create a fab job.
3. Schedule cut/weld and dock dates.
4. Track plate and wire.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: floor and traveler updates."],
            ['category' => 'troubleshoot', 'title' => 'Plate stock zero but racks have sheets', 'body' => "Adjust after receiving. Link open nests to reserved plate. Recount weekly."],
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
