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
                'phone' => '(512) 555-0711',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@lumenpathtravel.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(512) 555-0711',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'desk@lumenpathtravel.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(512) 555-0711',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Lumenpath Travel',
            'company_phone' => '(512) 555-0711',
            'company_email' => 'hello@lumenpathtravel.example',
            'whatsapp' => '15125550711',
            'service_area' => 'Austin, Round Rock, Cedar Park & Central Texas travelers',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Leisure Planning Fee', 'sku' => 'TR-LEIS', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 349, 'stock_qty' => 999],
            ['name' => 'Corporate Booking Hour', 'sku' => 'TR-CORP', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 125, 'stock_qty' => 999],
            ['name' => 'Honeymoon Design Package', 'sku' => 'TR-HONE', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 599, 'stock_qty' => 999],
            ['name' => 'Group Coordination Day', 'sku' => 'TR-GRP', 'category' => 'service', 'unit_cost' => 220, 'unit_price' => 890, 'stock_qty' => 999],
            ['name' => 'Travel Insurance Desk Credit', 'sku' => 'SUP-INS', 'category' => 'supplies', 'unit_cost' => 25, 'unit_price' => 0, 'stock_qty' => 80],
            ['name' => 'Visa Checklist Session', 'sku' => 'TR-VISA', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Guidebook Bundle', 'sku' => 'SUP-BOOK', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 42, 'stock_qty' => 40],
            ['name' => 'Trip Change Processing', 'sku' => 'TR-CHG', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 75, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Maya Ellison', 'email' => 'maya@example.com', 'phone' => '(512) 555-8101', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78704', 'address' => '1900 S Congress'],
            ['name' => 'Derek Cho', 'email' => 'derek@hillcountryhq.example', 'phone' => '(512) 555-8110', 'company' => 'Hill Country HQ', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78701', 'address' => '400 W 2nd St'],
            ['name' => 'Priya Nair', 'email' => 'ops@roundrockteam.org', 'phone' => '(512) 555-8199', 'company' => 'Round Rock Team Travel', 'city' => 'Round Rock', 'state' => 'TX', 'zip' => '78664', 'address' => '100 E Main'],
            ['name' => 'Jonah Blake', 'email' => 'jonah.blake@example.com', 'phone' => '(512) 555-8188', 'company' => null, 'city' => 'Cedar Park', 'state' => 'TX', 'zip' => '78613', 'address' => '200 S Bell Blvd'],
            ['name' => 'Elena Ruiz', 'email' => 'elena@austincreative.example', 'phone' => '(512) 555-8177', 'company' => 'Austin Creative Co', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78756', 'address' => '5501 Burnet Rd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Leisure Italy — Ellison couple', 'service_type' => 'leisure', 'status' => 'scheduled', 'sq_ft' => 2, 'quoted_amount' => 349],
            ['customer' => 1, 'title' => 'Corporate Q2 — Hill Country HQ', 'service_type' => 'corporate', 'status' => 'in_progress', 'sq_ft' => 8, 'quoted_amount' => 980],
            ['customer' => 2, 'title' => 'Group retreat — Round Rock Team', 'service_type' => 'group', 'status' => 'quoted', 'sq_ft' => 22, 'quoted_amount' => 890],
            ['customer' => 3, 'title' => 'Honeymoon — Blake Bali', 'service_type' => 'honeymoon', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 599, 'final_amount' => 590],
            ['customer' => 4, 'title' => 'Trip change — Austin Creative Japan', 'service_type' => 'change', 'status' => 'invoiced', 'sq_ft' => 4, 'quoted_amount' => 75, 'final_amount' => 75],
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
                    'notes' => 'Seeded demo job for Lumenpath ERP.',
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
            ['title' => 'Consult — Maya Ellison'],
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
            ['title' => 'Group roster review — Round Rock'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'group',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Itineraries Belong in One File, Not Five Threads',
                'excerpt' => 'Confirmations scatter without a trip record.',
                'cover' => 'https://images.unsplash.com/photo-1488085061387-422e29b40080?auto=format&fit=crop&w=1200&q=80',
                'body' => "Lumenpath stores vendor IDs and day plans together so Austin travelers can find what matters mid-journey.",
            ],
            [
                'title' => 'Corporate Travel Without Mystery Cost Centers',
                'excerpt' => 'Policy notes on the booking.',
                'cover' => 'https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=1200&q=80',
                'body' => "We keep fare class and coding on the same desk job as the traveler profile.",
            ],
            [
                'title' => 'Group Rosters Need Payment Milestones',
                'excerpt' => 'Organizers hate surprise balances.',
                'cover' => 'https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?auto=format&fit=crop&w=1200&q=80',
                'body' => "Group bookings track rooming lists and deposits on one board.",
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
            ['category' => 'issues', 'title' => 'Flight change after deposit', 'body' => "1. Open the trip file.
2. Log supplier rules.
3. Quote fare difference.
4. Update itinerary and invoice."],
            ['category' => 'issues', 'title' => 'Hotel category mismatch on arrival', 'body' => "Compare confirmation ID, contact supplier, document upgrade path on the job."],
            ['category' => 'guides', 'title' => 'Prep for your planning consult', 'body' => "1. Share dates and budget band.
2. List must-see stops.
3. Note passport expiry.
4. Bring traveler names."],
            ['category' => 'guides', 'title' => 'From consult to ticketed trip', 'body' => "Consult.
Propose.
Hold.
Deposit.
Ticket.
Final docs.
Change desk if needed."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create trip jobs.
3. Schedule consults.
4. Track insurance and guides.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: trips, inventory, invoices, scheduling.
Staff: consult notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Pipeline total disagrees with open trips', 'body' => "Reconcile quoted vs deposited jobs, clear stale holds, and recount group milestones."],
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
