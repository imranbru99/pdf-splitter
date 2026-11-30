<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Asset;
use App\Models\Contract;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\Estimate;
use App\Models\EstimateItem;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Lead;
use App\Models\Product;
use App\Models\Project;
use App\Models\PurchaseOrder;
use App\Models\TimeEntry;
use App\Models\User;
use App\Models\Vendor;
use App\Models\WorkOrder;
use Illuminate\Database\Seeder;

class BusinessOpsSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('email', 'admin@example.com')->first();
        $manager = User::query()->where('email', 'manager@signalstacktools.example')->first();
        $field = User::query()->where('email', 'ops@signalstacktools.example')->first();
        $customers = Customer::query()->orderBy('id')->get();
        $projects = Project::query()->orderBy('id')->get();
        $products = Product::query()->orderBy('id')->get();
        $invoices = Invoice::query()->orderBy('id')->get();

        if ($customers->isEmpty()) {
            return;
        }

        Customer::query()->whereKey($customers[0]->id)->update([
            'customer_type' => 'commercial',
            'tags' => 'gc,vip',
            'lead_source' => 'Referral',
            'lifetime_value' => 12450,
        ]);
        if ($customers->count() > 3) {
            Customer::query()->whereKey($customers[3]->id)->update([
                'customer_type' => 'residential',
                'tags' => 'homeowner',
                'lead_source' => 'Website',
                'lifetime_value' => 610,
            ]);
        }

        foreach ($projects as $i => $project) {
            $project->update([
                'priority' => ['normal', 'high', 'normal', 'low', 'urgent'][$i % 5],
                'percent_complete' => [10, 45, 0, 100, 100][$i % 5],
                'assigned_to' => $manager?->id ?? $admin?->id,
            ]);
        }

        foreach ($invoices as $invoice) {
            if (! $invoice->payment_terms) {
                $invoice->update(['payment_terms' => 'Net 30']);
            }
        }

        $leads = collect([
            ['name' => 'Alex Rivera', 'email' => 'alex@frontlinegc.com', 'phone' => '(303) 555-4101', 'company' => 'Frontline GC', 'source' => 'website', 'status' => 'new', 'score' => 55, 'estimated_value' => 4200],
            ['name' => 'Nina Brooks', 'email' => 'nina@lakewoodschools.edu', 'phone' => '(303) 555-4102', 'company' => 'Lakewood Schools', 'source' => 'referral', 'status' => 'contacted', 'score' => 72, 'estimated_value' => 9800],
            ['name' => 'Chris Patel', 'email' => 'chris.patel@example.com', 'phone' => '(720) 555-4103', 'company' => null, 'source' => 'other', 'status' => 'qualified', 'score' => 80, 'estimated_value' => 950],
            ['name' => 'Jordan Lee', 'email' => 'jlee@milehighrealty.com', 'phone' => '(303) 555-4104', 'company' => 'Mile High Realty', 'source' => 'partner', 'status' => 'won', 'score' => 90, 'estimated_value' => 5600],
            ['name' => 'Sam Okada', 'email' => 'sam@okadadevelopment.com', 'phone' => '(303) 555-4105', 'company' => 'Okada Development', 'source' => 'partner', 'status' => 'lost', 'score' => 40, 'estimated_value' => 15000],
        ])->map(fn ($row, $i) => Lead::query()->updateOrCreate(
            ['email' => $row['email']],
            $row + [
                'assigned_to' => $i % 2 === 0 ? $manager?->id : $admin?->id,
                'next_follow_up' => now()->addDays($i + 1),
                'notes' => 'Demo lead for pipeline.',
            ]
        ));

        $employees = collect([
            ['name' => 'Elena Vasquez', 'email' => 'manager@signalstacktools.example', 'phone' => '(303) 555-0101', 'role_title' => 'Operations Manager', 'department' => 'Ops', 'hourly_rate' => 48, 'user_id' => $manager?->id],
            ['name' => 'Jonah Pierce', 'email' => 'ops@signalstacktools.example', 'phone' => '(303) 555-0102', 'role_title' => 'Field Technician', 'department' => 'Field', 'hourly_rate' => 32, 'user_id' => $field?->id],
            ['name' => 'Priya Desai', 'email' => 'care.pdfsplitter@example.com', 'phone' => '(303) 555-0103', 'role_title' => 'Lab Analyst', 'department' => 'Lab', 'hourly_rate' => 38, 'user_id' => null],
            ['name' => 'Marcus Webb', 'email' => 'support.pdfsplitter@example.com', 'phone' => '(303) 555-0104', 'role_title' => 'Air Monitoring Tech', 'department' => 'Field', 'hourly_rate' => 30, 'user_id' => null],
            ['name' => 'Admin User', 'email' => 'admin@example.com', 'phone' => '(303) 555-0100', 'role_title' => 'Owner', 'department' => 'Admin', 'hourly_rate' => 0, 'user_id' => $admin?->id],
        ])->map(fn ($row, $i) => Employee::query()->updateOrCreate(
            ['email' => $row['email']],
            $row + [
                'hire_date' => now()->subYears(3 - ($i % 3))->toDateString(),
                'employment_status' => 'active',
                'notes' => 'Seeded workforce record.',
            ]
        ));

        $vendors = collect([
            ['name' => 'Rocky Mountain Lab Supply', 'email' => 'orders@rmlabsupply.com', 'phone' => '(303) 555-6001', 'category' => 'Lab supplies', 'payment_terms' => 'Net 30', 'city' => 'Denver', 'state' => 'CO', 'zip' => '80216'],
            ['name' => 'Front Range PPE Co', 'email' => 'sales@frppe.com', 'phone' => '(303) 555-6002', 'category' => 'PPE', 'payment_terms' => 'Net 15', 'city' => 'Aurora', 'state' => 'CO', 'zip' => '80011'],
            ['name' => 'CalibrateRight Instruments', 'email' => 'service@calibrateright.com', 'phone' => '(720) 555-6003', 'category' => 'Calibration', 'payment_terms' => 'Due on receipt', 'city' => 'Boulder', 'state' => 'CO', 'zip' => '80301'],
            ['name' => 'Mile High Fleet Fuel', 'email' => 'billing@mhfleetfuel.com', 'phone' => '(303) 555-6004', 'category' => 'Fuel', 'payment_terms' => 'Net 7', 'city' => 'Denver', 'state' => 'CO', 'zip' => '80239'],
            ['name' => 'Peak Office Solutions', 'email' => 'hello@peakoffice.co', 'phone' => '(303) 555-6005', 'category' => 'Office', 'payment_terms' => 'Net 30', 'city' => 'Lakewood', 'state' => 'CO', 'zip' => '80226'],
        ])->map(fn ($row) => Vendor::query()->updateOrCreate(
            ['email' => $row['email']],
            $row + ['address' => '100 Supply Way', 'is_active' => true, 'notes' => 'Preferred vendor']
        ));

        $estimate = Estimate::query()->updateOrCreate(
            ['estimate_number' => 'EST-26001'],
            [
                'customer_id' => $customers[0]->id,
                'lead_id' => $leads[0]->id,
                'title' => 'Warehouse pre-demo survey estimate',
                'status' => 'sent',
                'subtotal' => 4500,
                'tax' => 374.0,
                'total' => 4874.0,
                'valid_until' => now()->addDays(21)->toDateString(),
                'notes' => 'Includes sampling + PLM batch.',
            ]
        );
        EstimateItem::query()->where('estimate_id', $estimate->id)->delete();
        EstimateItem::query()->create([
            'estimate_id' => $estimate->id,
            'product_id' => $products->firstWhere('sku', 'LAB-PLM-STD')?->id,
            'description' => 'PLM Analysis — Standard',
            'qty' => 40,
            'unit_price' => 45,
            'line_total' => 1800,
        ]);
        EstimateItem::query()->create([
            'estimate_id' => $estimate->id,
            'product_id' => null,
            'description' => 'On-site survey labor',
            'qty' => 1,
            'unit_price' => 2700,
            'line_total' => 2700,
        ]);

        foreach ([
            ['estimate_number' => 'EST-26002', 'customer_id' => $customers[1]->id ?? $customers[0]->id, 'lead_id' => $leads[1]->id, 'title' => 'Campus lab wing ACM survey', 'status' => 'draft', 'subtotal' => 6200, 'tax' => 515.22, 'total' => 6715.22],
            ['estimate_number' => 'EST-26003', 'customer_id' => $customers[2]->id ?? $customers[0]->id, 'lead_id' => $leads[2]->id, 'title' => 'Residential sampling package', 'status' => 'accepted', 'subtotal' => 640, 'tax' => 53.18, 'total' => 693.18],
            ['estimate_number' => 'EST-26004', 'customer_id' => null, 'lead_id' => $leads[3]->id, 'title' => 'Multi-unit PLM batch', 'status' => 'sent', 'subtotal' => 3900, 'tax' => 324.09, 'total' => 4224.09],
            ['estimate_number' => 'EST-26005', 'customer_id' => $customers[4]->id ?? $customers[0]->id, 'lead_id' => $leads[4]->id, 'title' => 'Abatement oversight quote', 'status' => 'rejected', 'subtotal' => 12000, 'tax' => 997.2, 'total' => 12997.2],
        ] as $row) {
            Estimate::query()->updateOrCreate(
                ['estimate_number' => $row['estimate_number']],
                $row + ['valid_until' => now()->addDays(14)->toDateString(), 'notes' => 'Demo estimate']
            );
        }

        $workOrders = [];
        foreach ([
            ['wo_number' => 'WO-26001', 'customer' => 0, 'project' => 0, 'title' => 'Site walk & sample plan', 'priority' => 'high', 'status' => 'scheduled'],
            ['wo_number' => 'WO-26002', 'customer' => 1, 'project' => 1, 'title' => 'Bulk sampling — lab wing', 'priority' => 'urgent', 'status' => 'in_progress'],
            ['wo_number' => 'WO-26003', 'customer' => 2, 'project' => 2, 'title' => 'Pump setup for clearance', 'priority' => 'normal', 'status' => 'open'],
            ['wo_number' => 'WO-26004', 'customer' => 3, 'project' => 3, 'title' => 'Closeout report delivery', 'priority' => 'low', 'status' => 'done'],
            ['wo_number' => 'WO-26005', 'customer' => 4, 'project' => 4, 'title' => 'Chain-of-custody audit', 'priority' => 'normal', 'status' => 'blocked'],
        ] as $i => $row) {
            $workOrders[] = WorkOrder::query()->updateOrCreate(
                ['wo_number' => $row['wo_number']],
                [
                    'customer_id' => $customers[$row['customer']]->id,
                    'project_id' => $projects[$row['project']]->id ?? null,
                    'assigned_to' => $field?->id ?? $admin?->id,
                    'title' => $row['title'],
                    'priority' => $row['priority'],
                    'status' => $row['status'],
                    'scheduled_for' => now()->addDays($i + 1)->setTime(8, 0),
                    'completed_at' => $row['status'] === 'done' ? now()->subDay() : null,
                    'checklist' => ['PPE check', 'Calibrate pumps', 'Photo log'],
                    'notes' => 'Demo work order',
                ]
            );
        }

        foreach ([
            ['po_number' => 'PO-26001', 'vendor' => 0, 'status' => 'ordered', 'subtotal' => 860, 'tax' => 71.47, 'total' => 931.47],
            ['po_number' => 'PO-26002', 'vendor' => 1, 'status' => 'received', 'subtotal' => 420, 'tax' => 34.90, 'total' => 454.90],
            ['po_number' => 'PO-26003', 'vendor' => 2, 'status' => 'draft', 'subtotal' => 1100, 'tax' => 91.41, 'total' => 1191.41],
            ['po_number' => 'PO-26004', 'vendor' => 3, 'status' => 'ordered', 'subtotal' => 250, 'tax' => 0, 'total' => 250],
            ['po_number' => 'PO-26005', 'vendor' => 4, 'status' => 'cancelled', 'subtotal' => 180, 'tax' => 14.96, 'total' => 194.96],
        ] as $i => $row) {
            PurchaseOrder::query()->updateOrCreate(
                ['po_number' => $row['po_number']],
                [
                    'vendor_id' => $vendors[$row['vendor']]->id,
                    'status' => $row['status'],
                    'order_date' => now()->subDays(5 - $i)->toDateString(),
                    'expected_date' => now()->addDays($i + 3)->toDateString(),
                    'subtotal' => $row['subtotal'],
                    'tax' => $row['tax'],
                    'total' => $row['total'],
                    'notes' => 'Demo PO',
                ]
            );
        }

        foreach ([
            ['category' => 'Fuel', 'amount' => 128.40, 'method' => 'card', 'billable' => false, 'vendor' => 3],
            ['category' => 'Lab courier', 'amount' => 65.00, 'method' => 'ach', 'billable' => true, 'vendor' => 0],
            ['category' => 'PPE restock', 'amount' => 214.75, 'method' => 'card', 'billable' => false, 'vendor' => 1],
            ['category' => 'Calibration', 'amount' => 390.00, 'method' => 'check', 'billable' => false, 'vendor' => 2],
            ['category' => 'Parking / tolls', 'amount' => 24.50, 'method' => 'cash', 'billable' => true, 'vendor' => null],
        ] as $i => $row) {
            Expense::query()->updateOrCreate(
                ['reference' => 'EXP-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'vendor_id' => $row['vendor'] !== null ? $vendors[$row['vendor']]->id : null,
                    'project_id' => $projects[$i % $projects->count()]->id,
                    'category' => $row['category'],
                    'amount' => $row['amount'],
                    'expense_date' => now()->subDays($i)->toDateString(),
                    'payment_method' => $row['method'],
                    'notes' => 'Demo expense',
                    'is_billable' => $row['billable'],
                ]
            );
        }

        foreach ([
            ['contract_number' => 'CTR-26001', 'customer' => 0, 'title' => 'Annual GC survey retainer', 'type' => 'retainer', 'status' => 'active', 'value' => 18000, 'billing_cycle' => 'yearly'],
            ['contract_number' => 'CTR-26002', 'customer' => 1, 'title' => 'Campus ACM service agreement', 'type' => 'service', 'status' => 'active', 'value' => 6400, 'billing_cycle' => 'quarterly'],
            ['contract_number' => 'CTR-26003', 'customer' => 2, 'title' => 'Municipal warranty follow-up', 'type' => 'warranty', 'status' => 'draft', 'value' => 1200, 'billing_cycle' => 'one_time'],
            ['contract_number' => 'CTR-26004', 'customer' => 4, 'title' => 'Property mgmt subscription testing', 'type' => 'subscription', 'status' => 'active', 'value' => 900, 'billing_cycle' => 'monthly'],
            ['contract_number' => 'CTR-26005', 'customer' => 3, 'title' => 'Residential follow-up package', 'type' => 'service', 'status' => 'expired', 'value' => 450, 'billing_cycle' => 'one_time'],
        ] as $row) {
            Contract::query()->updateOrCreate(
                ['contract_number' => $row['contract_number']],
                [
                    'customer_id' => $customers[$row['customer']]->id,
                    'title' => $row['title'],
                    'type' => $row['type'],
                    'status' => $row['status'],
                    'start_date' => now()->subMonths(2)->toDateString(),
                    'end_date' => now()->addMonths(10)->toDateString(),
                    'value' => $row['value'],
                    'billing_cycle' => $row['billing_cycle'],
                    'notes' => 'Demo contract',
                ]
            );
        }

        foreach ([
            ['asset_tag' => 'AST-PUMP-01', 'name' => 'Air sample pump A', 'category' => 'Equipment', 'status' => 'in_use', 'cost' => 890, 'emp' => 1],
            ['asset_tag' => 'AST-PUMP-02', 'name' => 'Air sample pump B', 'category' => 'Equipment', 'status' => 'available', 'cost' => 890, 'emp' => null],
            ['asset_tag' => 'AST-CAL-01', 'name' => 'Primary flow calibrator', 'category' => 'Calibration', 'status' => 'in_use', 'cost' => 1450, 'emp' => 3],
            ['asset_tag' => 'AST-LAP-01', 'name' => 'Field laptop', 'category' => 'IT', 'status' => 'maintenance', 'cost' => 1200, 'emp' => 0],
            ['asset_tag' => 'AST-VAN-01', 'name' => 'Field van toolbox kit', 'category' => 'Vehicle kit', 'status' => 'in_use', 'cost' => 650, 'emp' => 1],
        ] as $row) {
            Asset::query()->updateOrCreate(
                ['asset_tag' => $row['asset_tag']],
                [
                    'name' => $row['name'],
                    'category' => $row['category'],
                    'status' => $row['status'],
                    'assigned_to' => $row['emp'] !== null ? $employees[$row['emp']]->id : null,
                    'purchase_date' => now()->subYear()->toDateString(),
                    'purchase_cost' => $row['cost'],
                    'notes' => 'Demo asset',
                ]
            );
        }

        foreach ($invoices->take(4) as $i => $invoice) {
            InvoiceItem::query()->updateOrCreate(
                [
                    'invoice_id' => $invoice->id,
                    'description' => 'Professional services — '.$invoice->invoice_number,
                ],
                [
                    'product_id' => $products[$i % max(1, $products->count())]->id ?? null,
                    'qty' => 1,
                    'unit_price' => $invoice->subtotal,
                    'line_total' => $invoice->subtotal,
                ]
            );
        }

        foreach ([
            ['emp' => 1, 'project' => 0, 'wo' => 0, 'hours' => 6.5, 'billable' => true],
            ['emp' => 1, 'project' => 1, 'wo' => 1, 'hours' => 8.0, 'billable' => true],
            ['emp' => 2, 'project' => 1, 'wo' => 1, 'hours' => 4.0, 'billable' => true],
            ['emp' => 3, 'project' => 2, 'wo' => 2, 'hours' => 3.5, 'billable' => false],
            ['emp' => 0, 'project' => 4, 'wo' => 4, 'hours' => 2.0, 'billable' => false],
        ] as $i => $row) {
            $emp = $employees[$row['emp']];
            TimeEntry::query()->updateOrCreate(
                [
                    'employee_id' => $emp->id,
                    'work_date' => now()->subDays($i)->toDateString(),
                    'work_order_id' => $workOrders[$row['wo']]->id,
                ],
                [
                    'project_id' => $projects[$row['project']]->id ?? null,
                    'hours' => $row['hours'],
                    'billable' => $row['billable'],
                    'hourly_rate' => $emp->hourly_rate,
                    'notes' => 'Demo time entry',
                ]
            );
        }

        foreach ([
            ['event' => 'created', 'subject' => $leads[0], 'description' => 'Lead created from website form'],
            ['event' => 'updated', 'subject' => $workOrders[1], 'description' => 'Work order moved to in progress'],
            ['event' => 'sent', 'subject' => $estimate, 'description' => 'Estimate emailed to customer'],
            ['event' => 'created', 'subject' => $vendors[0], 'description' => 'Vendor onboarded'],
            ['event' => 'noted', 'subject' => $customers[0], 'description' => 'Follow-up call logged'],
        ] as $row) {
            ActivityLog::query()->updateOrCreate(
                [
                    'subject_type' => $row['subject']::class,
                    'subject_id' => $row['subject']->id,
                    'event' => $row['event'],
                    'description' => $row['description'],
                ],
                [
                    'user_id' => $admin?->id,
                    'properties' => ['seeded' => true],
                ]
            );
        }
    }
}
