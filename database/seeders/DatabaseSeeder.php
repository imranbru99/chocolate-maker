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
                'phone' => '(503) 555-0171',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@tempergrove.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(503) 555-0171',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'production@tempergrove.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(503) 555-0171',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Tempergrove Chocolate',
            'company_phone' => '(503) 555-0171',
            'company_email' => 'hello@tempergrove.example',
            'whatsapp' => '15035550171',
            'service_area' => 'Portland, Beaverton, Lake Oswego, Vancouver WA & Willamette Valley',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Tasting Flight Seat', 'sku' => 'CHOC-TASTE', 'category' => 'service', 'unit_cost' => 12, 'unit_price' => 35, 'stock_qty' => 999],
            ['name' => 'Origin Bar (70%)', 'sku' => 'CHOC-BAR70', 'category' => 'supplies', 'unit_cost' => 3, 'unit_price' => 12, 'stock_qty' => 300],
            ['name' => 'Custom Mold Run', 'sku' => 'CHOC-MOLD', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 220, 'stock_qty' => 999],
            ['name' => 'Bonbon Box (16)', 'sku' => 'CHOC-BON', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 48, 'stock_qty' => 999],
            ['name' => 'Wholesale Carton (24)', 'sku' => 'CHOC-WH', 'category' => 'supplies', 'unit_cost' => 48, 'unit_price' => 144, 'stock_qty' => 40],
            ['name' => 'Mold Tooling Set', 'sku' => 'EQ-MOLD', 'category' => 'equipment', 'unit_cost' => 120, 'unit_price' => 0, 'stock_qty' => 12],
            ['name' => 'Cocoa Butter Kit', 'sku' => 'SUP-CB', 'category' => 'supplies', 'unit_cost' => 22, 'unit_price' => 0, 'stock_qty' => 35],
            ['name' => 'Cafe Partnership Pack', 'sku' => 'CHOC-CAFE', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 95, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Elena Vargas', 'email' => 'elena@example.com', 'phone' => '(503) 555-3301', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97202', 'address' => '1000 SE Division St'],
            ['name' => 'Noah Brooks', 'email' => 'noah@divisioncafe.com', 'phone' => '(503) 555-3310', 'company' => 'Division Cafe', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97214', 'address' => '200 SE Hawthorne Blvd'],
            ['name' => 'Priya Shah', 'email' => 'ops@beavertonretail.org', 'phone' => '(503) 555-3399', 'company' => 'Beaverton Retail Desk', 'city' => 'Beaverton', 'state' => 'OR', 'zip' => '97005', 'address' => '300 SW 5th Ave'],
            ['name' => 'Marcus Cole', 'email' => 'marcus.cole@example.com', 'phone' => '(503) 555-3188', 'company' => null, 'city' => 'Lake Oswego', 'state' => 'OR', 'zip' => '97034', 'address' => '400 A Ave'],
            ['name' => 'Lila Park', 'email' => 'lila@vancouverwa.well', 'phone' => '(503) 555-3177', 'company' => 'Vancouver WA Wellness', 'city' => 'Vancouver', 'state' => 'WA', 'zip' => '98660', 'address' => '100 W 6th St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Tasting — Vargas group', 'service_type' => 'tasting', 'status' => 'scheduled', 'sq_ft' => 6, 'quoted_amount' => 210],
            ['customer' => 1, 'title' => 'Origin run — Division Cafe', 'service_type' => 'origin', 'status' => 'in_progress', 'sq_ft' => 120, 'quoted_amount' => 1440],
            ['customer' => 2, 'title' => 'Custom molds — Beaverton desk', 'service_type' => 'mold', 'status' => 'quoted', 'sq_ft' => 50, 'quoted_amount' => 220],
            ['customer' => 3, 'title' => 'Bonbon box — Cole gift', 'service_type' => 'bonbon', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 96, 'final_amount' => 96],
            ['customer' => 4, 'title' => 'Cafe pack — Vancouver WA', 'service_type' => 'cafe', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 95, 'final_amount' => 95],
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
                    'notes' => 'Seeded demo job for Tempergrove ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (0.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2) : 0,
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
            ['title' => 'Tasting flight — Vargas'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'tasting',
                'starts_at' => now()->addDays(1)->setTime(13, 0),
                'ends_at' => now()->addDays(1)->setTime(14, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Wholesale pickup — Division Cafe'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'wholesale',
                'starts_at' => now()->addDays(2)->setTime(10, 0),
                'ends_at' => now()->addDays(2)->setTime(11, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Reading a Temper Curve Without Panic',
                'excerpt' => 'Gloss is process, not magic.',
                'cover' => 'https://images.unsplash.com/photo-1511381939415-e44015466834?auto=format&fit=crop&w=1200&q=80',
                'body' => "Tempergrove logs temper windows on every pour so bloom stays rare.",
            ],
            [
                'title' => 'Origin Lots Guests Can Actually Trace',
                'excerpt' => 'Lot codes belong on the wrap.',
                'cover' => 'https://images.unsplash.com/photo-1606312619070-d48b4cbc43fd?auto=format&fit=crop&w=1200&q=80',
                'body' => "We print bean lot references so tasting notes match the bar in hand.",
            ],
            [
                'title' => 'Wholesale Cartons for Portland Retail',
                'excerpt' => 'Reorder cadence beats empty shelves.',
                'cover' => 'https://images.unsplash.com/photo-1548907040-4baa42d10919?auto=format&fit=crop&w=1200&q=80',
                'body' => "Partners see lot codes and suggested restock timing on invoices.",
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
            ['category' => 'issues', 'title' => 'Bloom on finished bars', 'body' => "1. Check temper log on the run.
2. Quarantine affected lots.
3. Adjust cooling protocol.
4. Update QC notes."],
            ['category' => 'issues', 'title' => 'Custom mold under count', 'body' => "Recount against the order, remake missing pieces, and never ship short."],
            ['category' => 'guides', 'title' => 'Prep for a tasting flight', 'body' => "1. Note dietary limits.
2. Arrive on time.
3. Capture preference votes.
4. Ask about wholesale if relevant."],
            ['category' => 'guides', 'title' => 'From roast to wrap', 'body' => "Roast.
Grind.
Temper.
Mold.
Wrap.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create a run/order job.
3. Schedule tastings.
4. Track molds and cocoa butter.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: runs, inventory, invoices, scheduling.
Staff: tasting room and production updates."],
            ['category' => 'troubleshoot', 'title' => 'Cocoa butter kit shows zero mid-run', 'body' => "Return unused kits on completed runs. Adjust stock after delivery. Check open jobs holding supplies."],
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
