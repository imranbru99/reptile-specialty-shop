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
                'phone' => '(512) 555-0183',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@scalehavenreptiles.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(512) 555-0183',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'floor@scalehavenreptiles.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(512) 555-0183',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Scalehaven Reptiles',
            'company_phone' => '(512) 555-0183',
            'company_email' => 'hello@scalehavenreptiles.example',
            'whatsapp' => '15125550183',
            'service_area' => 'Austin, Round Rock, Cedar Park, San Marcos & Central Texas',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Husbandry Consult Hour', 'sku' => 'RP-CONS', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Bioactive Build — Mid', 'sku' => 'RP-BIO-M', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 480, 'stock_qty' => 999],
            ['name' => 'Feeder Cricket Lot', 'sku' => 'FD-CRK', 'category' => 'supplies', 'unit_cost' => 4, 'unit_price' => 12, 'stock_qty' => 90],
            ['name' => 'Dubia Roach Colony Starter', 'sku' => 'FD-DUB', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 45, 'stock_qty' => 35],
            ['name' => 'UVB Fixture Kit', 'sku' => 'EQ-UVB', 'category' => 'equipment', 'unit_cost' => 32, 'unit_price' => 89, 'stock_qty' => 40],
            ['name' => 'Ceramic Heat Emitter', 'sku' => 'EQ-CHE', 'category' => 'equipment', 'unit_cost' => 14, 'unit_price' => 38, 'stock_qty' => 55],
            ['name' => 'Coco Fiber Substrate Bag', 'sku' => 'SUP-SUB', 'category' => 'supplies', 'unit_cost' => 6, 'unit_price' => 18, 'stock_qty' => 70],
            ['name' => 'Ball Python Juvenile', 'sku' => 'AN-BP-J', 'category' => 'product', 'unit_cost' => 80, 'unit_price' => 220, 'stock_qty' => 12],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Diego Marquez', 'email' => 'diego@example.com', 'phone' => '(512) 555-3301', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78704', 'address' => '1800 S Congress Ave'],
            ['name' => 'Hannah Cole', 'email' => 'hannah@hillcountryexotics.com', 'phone' => '(512) 555-3310', 'company' => 'Hill Country Exotics', 'city' => 'Dripping Springs', 'state' => 'TX', 'zip' => '78620', 'address' => '400 Mercer St'],
            ['name' => 'Omar Patel', 'email' => 'ops@roundrockpets.com', 'phone' => '(512) 555-3399', 'company' => 'Round Rock Pets', 'city' => 'Round Rock', 'state' => 'TX', 'zip' => '78664', 'address' => '200 E Palm Valley'],
            ['name' => 'Sienna Brooks', 'email' => 'sienna.brooks@example.com', 'phone' => '(512) 555-3188', 'company' => null, 'city' => 'Cedar Park', 'state' => 'TX', 'zip' => '78613', 'address' => '500 Brushy Creek'],
            ['name' => 'Leo Nguyen', 'email' => 'leo@oakandpine.org', 'phone' => '(512) 555-3177', 'company' => 'Oak & Pine Realty', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78745', 'address' => '2100 W Ben White'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Bioactive build — 4x2x2 dragon', 'service_type' => 'bioactive', 'status' => 'scheduled', 'sq_ft' => 120, 'quoted_amount' => 520],
            ['customer' => 1, 'title' => 'Feeder subscription — Hill Country', 'service_type' => 'feeder', 'status' => 'in_progress', 'sq_ft' => 0, 'quoted_amount' => 360],
            ['customer' => 2, 'title' => 'Husbandry consult — first snake', 'service_type' => 'consult', 'status' => 'quoted', 'sq_ft' => 0, 'quoted_amount' => 95],
            ['customer' => 3, 'title' => 'Enclosure upgrade — adult BP', 'service_type' => 'upgrade', 'status' => 'completed', 'sq_ft' => 80, 'quoted_amount' => 410, 'final_amount' => 400],
            ['customer' => 4, 'title' => 'Special order — gecko morph', 'service_type' => 'special', 'status' => 'invoiced', 'sq_ft' => 0, 'quoted_amount' => 280, 'final_amount' => 275],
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
                    'notes' => 'Seeded demo job for Scalehaven ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2) : 0,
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
            ['title' => 'Consult — Marquez dragon setup'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Pickup — Hill Country feeders'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'pickup',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Bioactive Drainage That Survives Austin Summers',
                'excerpt' => 'Humidity without anaerobic substrate starts with layers.',
                'cover' => 'https://images.unsplash.com/photo-1534567153574-2b121cfaebad?auto=format&fit=crop&w=1200&q=80',
                'body' => "Scalehaven builds drainage planes before planting so bioactive tanks do not sour in Texas heat.",
            ],
            [
                'title' => 'How We Quarantine New Arrivals',
                'excerpt' => 'Sales-floor animals earn their place with logged notes.',
                'cover' => 'https://images.unsplash.com/photo-1504450874802-0ba2bcd9b5ae?auto=format&fit=crop&w=1200&q=80',
                'body' => "Every intake gets observation windows and stool notes before joining the public rack.",
            ],
            [
                'title' => 'Feeder Freshness Beats Bargain Bags',
                'excerpt' => 'Nutrition gaps show up as stuck sheds and skinny tails.',
                'cover' => 'https://images.unsplash.com/photo-1610621010730-d123017ee821?auto=format&fit=crop&w=1200&q=80',
                'body' => "Our feeder lots are dated so keepers know what they are feeding — not guessing from a cloudy tub.",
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
            ['category' => 'issues', 'title' => 'Animal not eating after purchase', 'body' => "1. Confirm temps with a gun thermometer.
2. Reduce handling for 7–10 days.
3. Review prey size.
4. Book a husbandry consult if refusal continues."],
            ['category' => 'issues', 'title' => 'Bioactive smells sour', 'body' => "Check drainage depth, remove waterlogged soil, refresh springtails, and verify ventilation."],
            ['category' => 'guides', 'title' => 'First-week checklist for a new lizard', 'body' => "1. Verify hotspot and cool side.
2. Offer water dish daily.
3. Limit handling.
4. Log appetite and stools."],
            ['category' => 'guides', 'title' => 'From consult to take-home', 'body' => "Consult.
Deposit if special order.
Quarantine complete.
Setup verified.
Invoice + care sheet."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create a setup/order job.
3. Schedule consults.
4. Track animals and feeders.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: orders, inventory, invoices, scheduling.
Staff: floor-facing animal and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Feeder lot qty zero but tubs on shelf', 'body' => "Adjust stock after physical count. Return unused lots from open jobs. Re-link SKUs to feeder programs."],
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
