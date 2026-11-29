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
                'phone' => '(512) 555-0142',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@heelcrafttraining.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(512) 555-0142',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'trainers@heelcrafttraining.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(512) 555-0142',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Heelcraft Training Co',
            'company_phone' => '(512) 555-0142',
            'company_email' => 'hello@heelcrafttraining.example',
            'whatsapp' => '15125550142',
            'service_area' => 'Austin, Round Rock, Cedar Park, Pflugerville & Central Texas',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Training Eval Visit', 'sku' => 'DT-EVAL', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => '6-Week Obedience Block', 'sku' => 'DT-OB6', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 420, 'stock_qty' => 999],
            ['name' => 'Private Lesson Hour', 'sku' => 'DT-PRIV', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 125, 'stock_qty' => 999],
            ['name' => 'Flat Clip Leash', 'sku' => 'EQ-LEASH', 'category' => 'equipment', 'unit_cost' => 8, 'unit_price' => 28, 'stock_qty' => 40],
            ['name' => 'Treat Pouch Kit', 'sku' => 'EQ-POUCH', 'category' => 'equipment', 'unit_cost' => 6, 'unit_price' => 22, 'stock_qty' => 55],
            ['name' => 'Clicker Pack', 'sku' => 'SUP-CLK', 'category' => 'supplies', 'unit_cost' => 2, 'unit_price' => 8, 'stock_qty' => 120],
            ['name' => 'Crate Comfort Guide Pack', 'sku' => 'SUP-CRATE', 'category' => 'supplies', 'unit_cost' => 5, 'unit_price' => 18, 'stock_qty' => 60],
            ['name' => 'Board & Train Eval Fee', 'sku' => 'DT-BTE', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 150, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Ava Brooks', 'email' => 'ava@example.com', 'phone' => '(512) 555-3301', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78704', 'address' => '1200 S Lamar Blvd'],
            ['name' => 'Liam Hart', 'email' => 'liam@southpawrealty.com', 'phone' => '(512) 555-3310', 'company' => 'Southpaw Realty', 'city' => 'Round Rock', 'state' => 'TX', 'zip' => '78664', 'address' => '300 E Main St'],
            ['name' => 'Nora Ellis', 'email' => 'ops@cedarparkkennels.com', 'phone' => '(512) 555-3399', 'company' => 'Cedar Park Kennels', 'city' => 'Cedar Park', 'state' => 'TX', 'zip' => '78613', 'address' => '500 N Bell Blvd'],
            ['name' => 'Owen Park', 'email' => 'owen.park@example.com', 'phone' => '(512) 555-3188', 'company' => null, 'city' => 'Pflugerville', 'state' => 'TX', 'zip' => '78660', 'address' => '100 E Pecan St'],
            ['name' => 'Chloe Ng', 'email' => 'chloe@oakandpine.org', 'phone' => '(512) 555-3177', 'company' => 'Oak & Pine Realty', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78745', 'address' => '4400 S Congress Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Puppy manners — Brooks litter intro', 'service_type' => 'puppy', 'status' => 'scheduled', 'sq_ft' => 6, 'quoted_amount' => 420],
            ['customer' => 1, 'title' => 'Obedience block — Hart family', 'service_type' => 'obedience', 'status' => 'in_progress', 'sq_ft' => 6, 'quoted_amount' => 420],
            ['customer' => 2, 'title' => 'Reactivity coaching — leash', 'service_type' => 'react', 'status' => 'quoted', 'sq_ft' => 8, 'quoted_amount' => 980],
            ['customer' => 3, 'title' => 'Private lessons — recall focus', 'service_type' => 'private', 'status' => 'completed', 'sq_ft' => 4, 'quoted_amount' => 500, 'final_amount' => 480],
            ['customer' => 4, 'title' => 'Board & train eval — sport dog', 'service_type' => 'board', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 150, 'final_amount' => 150],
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
                    'notes' => 'Seeded demo job for Heelcraft ERP.',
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
            ['title' => 'Eval — Brooks puppy manners'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'eval',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Class night — Hart obedience'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'class',
                'starts_at' => now()->addDays(2)->setTime(18, 0),
                'ends_at' => now()->addDays(2)->setTime(19, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'What a Heelcraft Evaluation Actually Covers',
                'excerpt' => 'Drive, household goals, and whether group class is the right tool.',
                'cover' => 'https://images.unsplash.com/photo-1552053831-71594a27632d?auto=format&fit=crop&w=1200&q=80',
                'body' => "We watch leash manners, handler timing, and stress signals before placing a dog — so the first paid week is not a mismatch.",
            ],
            [
                'title' => 'Homework That Survives Busy Austin Weeks',
                'excerpt' => 'Short drills beat marathon sessions nobody finishes.',
                'cover' => 'https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Heelcraft logs three-minute drills on the student record so progress continues between class nights.",
            ],
            [
                'title' => 'When Reactivity Needs Coaching, Not More Exposure',
                'excerpt' => 'Flooding makes leash walks worse. Thresholds matter.',
                'cover' => 'https://images.unsplash.com/photo-1587300003388-59208cc962cb?auto=format&fit=crop&w=1200&q=80',
                'body' => "We teach distance management and timing so dogs learn below overload — then build gradually.",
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
            ['category' => 'issues', 'title' => 'Dog regresses after guest weekend', 'body' => "1. Restart short known cues.
2. Reduce environment distractions.
3. Log the setback on the student record.
4. Book a private tune-up if needed."],
            ['category' => 'issues', 'title' => 'Puppy over-aroused in class', 'body' => "Move to quieter station, shorten reps, and adjust seating so the puppy can think again."],
            ['category' => 'guides', 'title' => 'First-week homework checklist', 'body' => "1. Name response.
2. Sit for meal.
3. Loose leash hallway walks.
4. Crate calm for 10 minutes."],
            ['category' => 'guides', 'title' => 'From eval to graduation', 'body' => "Eval.
Track placement.
Homework logged.
Mid-block check.
Graduation skills demo."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create a student/program job.
3. Schedule evals and classes.
4. Track gear kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: students, inventory, invoices, scheduling.
Staff: floor-facing records and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Treat pouch stock zero mid-week', 'body' => "Return unused kits from completed programs. Adjust stock after count. Reorder clickers if under threshold."],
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

        $this->call(BusinessOpsSeeder::class);
    }
}
