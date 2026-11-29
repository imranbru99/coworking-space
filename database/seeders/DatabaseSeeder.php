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
                'phone' => '(512) 555-0611',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@deskspancommons.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(512) 555-0611',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'front@deskspancommons.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(512) 555-0611',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Deskspan Commons',
            'company_phone' => '(512) 555-0611',
            'company_email' => 'hello@deskspancommons.example',
            'whatsapp' => '15125550611',
            'service_area' => 'Austin, South Lamar, Downtown & Round Rock',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Day Pass', 'sku' => 'CW-DAY', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 35, 'stock_qty' => 999],
            ['name' => 'Hot Desk Monthly', 'sku' => 'CW-HOT', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 249, 'stock_qty' => 999],
            ['name' => 'Dedicated Desk Monthly', 'sku' => 'CW-DED', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 399, 'stock_qty' => 999],
            ['name' => 'Meeting Room Hour', 'sku' => 'CW-RM', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 55, 'stock_qty' => 999],
            ['name' => 'Private Office Monthly (4)', 'sku' => 'CW-OFF', 'category' => 'service', 'unit_cost' => 650, 'unit_price' => 1299, 'stock_qty' => 12],
            ['name' => 'Print Credit Pack (100)', 'sku' => 'SUP-PRT', 'category' => 'supplies', 'unit_cost' => 8, 'unit_price' => 18, 'stock_qty' => 80],
            ['name' => 'Locker Add-On Monthly', 'sku' => 'EQ-LCK', 'category' => 'equipment', 'unit_cost' => 12, 'unit_price' => 29, 'stock_qty' => 40],
            ['name' => 'Member Event Hosting Half-Day', 'sku' => 'CW-EVT', 'category' => 'service', 'unit_cost' => 200, 'unit_price' => 450, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Maya Chen', 'email' => 'maya@example.com', 'phone' => '(512) 555-7101', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78704', 'address' => '2100 S Lamar Blvd'],
            ['name' => 'Jordan Blake', 'email' => 'jordan@riverbendstudio.example', 'phone' => '(512) 555-7110', 'company' => 'Riverbend Studio', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78701', 'address' => '400 Congress Ave'],
            ['name' => 'Priya Nair', 'email' => 'ops@southstack.co', 'phone' => '(512) 555-7199', 'company' => 'South Stack Co', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78745', 'address' => '5600 Manchaca Rd'],
            ['name' => 'Chris Ortega', 'email' => 'chris.ortega@example.com', 'phone' => '(512) 555-7188', 'company' => null, 'city' => 'Round Rock', 'state' => 'TX', 'zip' => '78664', 'address' => '100 E Main St'],
            ['name' => 'Samira Wells', 'email' => 'samira@oakandpixel.example', 'phone' => '(512) 555-7177', 'company' => 'Oak & Pixel', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78702', 'address' => '1200 E 6th St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Day pass week — Maya Chen', 'service_type' => 'daypass', 'status' => 'scheduled', 'sq_ft' => 5, 'quoted_amount' => 175],
            ['customer' => 1, 'title' => 'Dedicated desk — Riverbend Studio', 'service_type' => 'dedicated', 'status' => 'in_progress', 'sq_ft' => 1, 'quoted_amount' => 399],
            ['customer' => 2, 'title' => 'Meeting rooms — South Stack Co', 'service_type' => 'meeting', 'status' => 'quoted', 'sq_ft' => 8, 'quoted_amount' => 440],
            ['customer' => 3, 'title' => 'Hot desk onboard — Ortega', 'service_type' => 'hotdesk', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 249, 'final_amount' => 249],
            ['customer' => 4, 'title' => 'Private office — Oak & Pixel', 'service_type' => 'office', 'status' => 'invoiced', 'sq_ft' => 4, 'quoted_amount' => 1299, 'final_amount' => 1299],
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
                    'notes' => 'Seeded demo job for Deskspan ERP.',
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
            ['title' => 'Membership tour — Maya Chen'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'tour',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Room AV check — South Stack'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'setup',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Day Pass vs Dedicated Desk: Pick by Your Calendar',
                'excerpt' => 'Frequency beats vibes.',
                'cover' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=80',
                'body' => "Deskspan maps visit patterns so Austin freelancers are not overpaying for empty seats.",
            ],
            [
                'title' => 'Meeting Rooms That Invoice Cleanly',
                'excerpt' => 'Calendar holds need owners.',
                'cover' => 'https://images.unsplash.com/photo-1524758631624-e2822e304c36?auto=format&fit=crop&w=1200&q=80',
                'body' => "Every room booking attaches to a member or guest invoice — no hallway debates.",
            ],
            [
                'title' => 'How We Keep Desk Maps Honest',
                'excerpt' => 'Inventory is a floor plan, not a spreadsheet myth.',
                'cover' => 'https://images.unsplash.com/photo-1497366811353-6870744d04b2?auto=format&fit=crop&w=1200&q=80',
                'body' => "Assigned seats and hot desks share one ops board the front desk can trust.",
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
            ['category' => 'issues', 'title' => 'Fob not working after hours', 'body' => "1. Confirm membership status.
2. Reissue fob from Settings.
3. Note the attempt on the member record.
4. Test lobby door."],
            ['category' => 'issues', 'title' => 'Meeting room double-booked', 'body' => "Check calendar holds, move the later booking, and credit the displaced member."],
            ['category' => 'guides', 'title' => 'Prep for your membership tour', 'body' => "1. List team size.
2. Note quiet vs collaborative preference.
3. Bring ID.
4. Ask about parking."],
            ['category' => 'guides', 'title' => 'From tour to first invoice', 'body' => "Tour.
Choose plan.
Fob issue.
Desk assign.
Invoice.
Welcome Slack."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add members.
2. Create desk bookings.
3. Schedule tours.
4. Track print credits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: memberships, rooms, invoices, scheduling.
Staff: tour notes and room resets."],
            ['category' => 'troubleshoot', 'title' => 'Seat count disagrees with floor map', 'body' => "Reconcile dedicated vs hot desk in Projects, mark holds, and recount private offices."],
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
