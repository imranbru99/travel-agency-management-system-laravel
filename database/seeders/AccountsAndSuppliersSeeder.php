<?php

namespace Database\Seeders;

use App\Models\User;
use App\Modules\Accounts\Enums\AccountType;
use App\Modules\Accounts\Enums\InvoiceStatus;
use App\Modules\Accounts\Enums\PaymentMethod;
use App\Modules\Accounts\Models\Account;
use App\Modules\Accounts\Models\BankAccount;
use App\Modules\Accounts\Models\Expense;
use App\Modules\Accounts\Models\ExpenseCategory;
use App\Modules\Accounts\Models\Invoice;
use App\Modules\Accounts\Models\InvoiceItem;
use App\Modules\Accounts\Services\AccountingService;
use App\Modules\Customers\Models\Customer;
use App\Modules\Settings\Models\Branch;
use App\Modules\Suppliers\Models\Supplier;
use Illuminate\Database\Seeder;

class AccountsAndSuppliersSeeder extends Seeder
{
    public function run(): void
    {
        $branchId = Branch::query()->where('is_default', true)->value('id');

        $coa = [
            ['1000', 'Cash in Hand (Dhaka Counter)', 'হাতে নগদ', AccountType::ASSET, true],
            ['1010', 'City Bank PLC — Current A/C', 'সিটি ব্যাংক চলতি হিসাব', AccountType::ASSET, true],
            ['1020', 'bKash Merchant Wallet', 'বিকাশ মার্চেন্ট', AccountType::ASSET, true],
            ['1030', 'Nagad Merchant Wallet', 'নগদ মার্চেন্ট', AccountType::ASSET, true],
            ['1200', 'Accounts Receivable (Customer Dues)', 'গ্রাহক প্রাপ্য', AccountType::ASSET, true],
            ['1300', 'Advance to Suppliers', 'সাপ্লায়ার অগ্রিম', AccountType::ASSET, true],
            ['2000', 'Accounts Payable (Supplier Dues)', 'সাপ্লায়ার প্রদেয়', AccountType::LIABILITY, true],
            ['2100', 'Customer Advances / Unearned Revenue', 'গ্রাহক অগ্রিম', AccountType::LIABILITY, true],
            ['2200', 'VAT & Tax Payable', 'ভ্যাট ও ট্যাক্স প্রদেয়', AccountType::LIABILITY, true],
            ['3000', 'Owner Capital / Equity', 'মূলধন', AccountType::EQUITY, true],
            ['4000', 'General Travel Revenue', 'সাধারণ ভ্রমণ আয়', AccountType::INCOME, true],
            ['4010', 'Visa Processing Revenue', 'ভিসা প্রসেসিং আয়', AccountType::INCOME, true],
            ['4020', 'Umrah Package Revenue', 'উমরাহ প্যাকেজ আয়', AccountType::INCOME, true],
            ['4030', 'Tour Package Revenue', 'ট্যুর প্যাকেজ আয়', AccountType::INCOME, true],
            ['4040', 'Hotel Booking Revenue', 'হোটেল বুকিং আয়', AccountType::INCOME, true],
            ['4050', 'Ticket Sales Entry Revenue', 'টিকেট বিক্রয় আয়', AccountType::INCOME, true],
            ['4090', 'Sales Refunds & Credit Notes', 'রিফান্ড ও ক্রেডিট নোট', AccountType::INCOME, true],
            ['5000', 'Direct Cost of Services', 'সেবার প্রত্যক্ষ ব্যয়', AccountType::COGS, true],
            ['5010', 'Visa Embassy & Agent Cost', 'ভিসা অ্যাম্বাসি ব্যয়', AccountType::COGS, true],
            ['5020', 'Umrah Vendor & Hotel Cost', 'উমরাহ সাপ্লায়ার ব্যয়', AccountType::COGS, true],
            ['5030', 'Tour DMC & Operator Cost', 'ট্যুর অপারেটর ব্যয়', AccountType::COGS, true],
            ['5040', 'Hotel Supplier Cost', 'হোটেল সাপ্লায়ার ব্যয়', AccountType::COGS, true],
            ['5050', 'Air Ticket Portal Cost', 'এয়ার টিকেট পোর্টাল ব্যয়', AccountType::COGS, true],
            ['6010', 'Office Rent (Gulshan-2)', 'অফিস ভাড়া', AccountType::EXPENSE, true],
            ['6020', 'Staff Salaries & Allowances', 'কর্মী বেতন ও ভাতা', AccountType::EXPENSE, true],
            ['6030', 'Digital Marketing & Ads', 'ডিজিটাল মার্কেটিং', AccountType::EXPENSE, true],
            ['6040', 'Utilities & Internet', 'ইউটিলিটি ও ইন্টারনেট', AccountType::EXPENSE, true],
            ['6050', 'Courier, Printing & Stationery', 'কুরিয়ার ও স্টেশনারি', AccountType::EXPENSE, true],
            ['6090', 'Miscellaneous Office Expense', 'বিবিধ অফিস ব্যয়', AccountType::EXPENSE, true],
        ];

        foreach ($coa as [$code, $name, $nameBn, $type, $isSystem]) {
            Account::query()->updateOrCreate(
                ['code' => $code],
                [
                    'name' => $name,
                    'name_bn' => $nameBn,
                    'type' => $type,
                    'is_system' => $isSystem,
                    'is_active' => true,
                ]
            );
        }

        $cashAcc = Account::query()->where('code', '1000')->firstOrFail();
        $bankAcc = Account::query()->where('code', '1010')->firstOrFail();
        $bkashAcc = Account::query()->where('code', '1020')->firstOrFail();
        $nagadAcc = Account::query()->where('code', '1030')->firstOrFail();

        $mainCash = BankAccount::query()->updateOrCreate(
            ['name' => 'Dhaka Counter Cash'],
            [
                'branch_id' => $branchId,
                'account_id' => $cashAcc->id,
                'type' => 'cash',
                'currency' => 'BDT',
                'opening_balance' => 250000,
                'current_balance' => 250000,
                'is_active' => true,
            ]
        );

        $cityBank = BankAccount::query()->updateOrCreate(
            ['name' => 'City Bank PLC — Gulshan'],
            [
                'branch_id' => $branchId,
                'account_id' => $bankAcc->id,
                'type' => 'bank',
                'bank_name' => 'City Bank PLC',
                'account_number' => '1102938475001',
                'branch_name' => 'Gulshan-2',
                'currency' => 'BDT',
                'opening_balance' => 1500000,
                'current_balance' => 1500000,
                'is_active' => true,
            ]
        );

        BankAccount::query()->updateOrCreate(
            ['name' => 'bKash Merchant 01711-000100'],
            [
                'branch_id' => $branchId,
                'account_id' => $bkashAcc->id,
                'type' => 'bkash',
                'account_number' => '01711000100',
                'currency' => 'BDT',
                'opening_balance' => 85000,
                'current_balance' => 85000,
                'is_active' => true,
            ]
        );

        BankAccount::query()->updateOrCreate(
            ['name' => 'Nagad Merchant 01711-000100'],
            [
                'branch_id' => $branchId,
                'account_id' => $nagadAcc->id,
                'type' => 'nagad',
                'account_number' => '01711000100',
                'currency' => 'BDT',
                'opening_balance' => 45000,
                'current_balance' => 45000,
                'is_active' => true,
            ]
        );

        $expCategories = [
            ['Office Rent', 'অফিস ভাড়া', '6010'],
            ['Staff Salaries', 'কর্মী বেতন', '6020'],
            ['Facebook & Google Ads', 'বিজ্ঞাপন ব্যয়', '6030'],
            ['Electricity & Internet', 'বিদ্যুৎ ও ইন্টারনেট', '6040'],
            ['Courier & Stationery', 'কুরিয়ার ও স্টেশনারি', '6050'],
            ['Office Refreshment & Misc', 'আপ্যায়ন ও বিবিধ', '6090'],
        ];

        foreach ($expCategories as [$name, $nameBn, $accCode]) {
            ExpenseCategory::query()->updateOrCreate(
                ['name' => $name],
                [
                    'name_bn' => $nameBn,
                    'account_id' => Account::query()->where('code', $accCode)->value('id'),
                    'is_active' => true,
                ]
            );
        }

        $supplierUser = User::query()->where('email', 'supplier@safaralbarakah.com')->first();
        $suppliers = [
            ['SUP-HARAMAIN', 'Al-Haramain Hospitality & Umrah Services', 'umrah_vendor', 'Sheikh Faisal Al-Qahtani', '+966501122334', 'Saudi Arabia', 'BDT', $supplierUser?->id],
            ['SUP-BEDSBANK', 'Gulf Star Hotel Wholesalers LLC', 'hotel', 'Rashid Al-Maktoum', '+971504455667', 'United Arab Emirates', 'BDT', null],
            ['SUP-VISAAGNT', 'Global Embassy Visa Facilitators BD', 'embassy_agent', 'Kamrul Hasan', '+8801715889900', 'Bangladesh', 'BDT', null],
            ['SUP-ASIAN-DMC', 'Siam & Malay Heritage DMC', 'tour_operator', 'Somchai Wattana', '+66812233445', 'Thailand', 'BDT', null],
            ['SUP-AIRPORTAL', 'Dhaka Air B2B Consolidator Portal', 'ticket_portal', 'Zahirul Islam', '+8801811776655', 'Bangladesh', 'BDT', null],
        ];

        $supplierMap = [];
        foreach ($suppliers as [$code, $name, $type, $contact, $phone, $country, $currency, $userId]) {
            $supplierMap[$code] = Supplier::query()->updateOrCreate(
                ['supplier_code' => $code],
                [
                    'branch_id' => $branchId,
                    'user_id' => $userId,
                    'name' => $name,
                    'type' => $type,
                    'contact_person' => $contact,
                    'phone' => $phone,
                    'country' => $country,
                    'currency' => $currency,
                    'is_active' => true,
                ]
            );
        }

        // Seed sample accounting transactions only if none exist yet
        if (Invoice::query()->count() === 0) {
            $accounting = app(AccountingService::class);
            $kamal = Customer::query()->where('customer_code', 'CUST-2026-0001')->first();
            $corp = Customer::query()->where('customer_code', 'CUST-2026-0003')->first();
            $sales = User::query()->where('email', 'sales@safaralbarakah.com')->first();

            if ($kamal !== null) {
                $inv1 = Invoice::query()->create([
                    'invoice_number' => 'INV-202612-0001',
                    'customer_id' => $kamal->id,
                    'service_type' => 'umrah',
                    'invoice_date' => now()->subDays(5)->toDateString(),
                    'due_date' => now()->addDays(10)->toDateString(),
                    'currency' => 'BDT',
                    'exchange_rate' => 1,
                    'status' => InvoiceStatus::SENT,
                    'assigned_to' => $sales?->id,
                ]);

                InvoiceItem::query()->create([
                    'invoice_id' => $inv1->id,
                    'service_type' => 'umrah',
                    'description' => '14-Day 5-Star Premium Ramadan Umrah Package (Double Sharing x 2 Pax)',
                    'quantity' => 2,
                    'unit_price' => 215000,
                    'cost_price' => 185000,
                    'supplier_id' => $supplierMap['SUP-HARAMAIN']->id,
                    'sort_order' => 1,
                ]);

                $accounting->recalculateInvoice($inv1);

                $accounting->recordReceipt([
                    'customer_id' => $kamal->id,
                    'bank_account_id' => $cityBank->id,
                    'receipt_date' => now()->subDays(4)->toDateString(),
                    'payment_method' => PaymentMethod::BANK->value,
                    'reference_no' => 'CBL-TRF-90281',
                    'currency' => 'BDT',
                    'amount' => '250000.00',
                ], [$inv1->id => '250000.00']);

                $bill1 = $accounting->recordSupplierBill([
                    'supplier_id' => $supplierMap['SUP-HARAMAIN']->id,
                    'service_type' => 'umrah',
                    'reference_no' => 'HRM-INV-8821',
                    'bill_date' => now()->subDays(4)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'currency' => 'BDT',
                    'amount' => '370000.00',
                    'notes' => 'Makkah & Madinah 5-star hotel & visa allocation for 2 pax',
                ]);

                $accounting->recordSupplierPayment([
                    'supplier_id' => $supplierMap['SUP-HARAMAIN']->id,
                    'supplier_bill_id' => $bill1->id,
                    'bank_account_id' => $cityBank->id,
                    'payment_date' => now()->subDays(2)->toDateString(),
                    'payment_method' => PaymentMethod::BANK->value,
                    'reference_no' => 'SWIFT-2026-441',
                    'currency' => 'BDT',
                    'amount' => '200000.00',
                ]);
            }

            if ($corp !== null) {
                $inv2 = Invoice::query()->create([
                    'invoice_number' => 'INV-202612-0002',
                    'customer_id' => $corp->id,
                    'service_type' => 'visa',
                    'invoice_date' => now()->subDays(2)->toDateString(),
                    'due_date' => now()->addDays(5)->toDateString(),
                    'currency' => 'BDT',
                    'exchange_rate' => 1,
                    'status' => InvoiceStatus::SENT,
                    'assigned_to' => $sales?->id,
                ]);

                InvoiceItem::query()->create([
                    'invoice_id' => $inv2->id,
                    'service_type' => 'visa',
                    'description' => 'UAE Business Visa Urgent Processing (2 Pax)',
                    'quantity' => 2,
                    'unit_price' => 18500,
                    'cost_price' => 14000,
                    'supplier_id' => $supplierMap['SUP-VISAAGNT']->id,
                    'sort_order' => 1,
                ]);

                $accounting->recalculateInvoice($inv2);

                $accounting->recordReceipt([
                    'customer_id' => $corp->id,
                    'bank_account_id' => $mainCash->id,
                    'receipt_date' => now()->subDays(1)->toDateString(),
                    'payment_method' => PaymentMethod::CASH->value,
                    'currency' => 'BDT',
                    'amount' => '37000.00',
                ], [$inv2->id => '37000.00']);
            }

            $rentCat = ExpenseCategory::query()->where('name', 'Office Rent')->first();
            if ($rentCat !== null) {
                $expense = Expense::query()->create([
                    'expense_category_id' => $rentCat->id,
                    'bank_account_id' => $cityBank->id,
                    'expense_date' => now()->startOfMonth()->toDateString(),
                    'title' => 'Gulshan-2 Office Monthly Rent — '.now()->format('F Y'),
                    'amount' => '95000.00',
                    'payment_method' => PaymentMethod::BANK->value,
                    'is_recurring' => true,
                    'recurrence_interval' => 'monthly',
                    'status' => 'pending',
                ]);
                $accounting->postApprovedExpense($expense);
            }
        }
    }
}
