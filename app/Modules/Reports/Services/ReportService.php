<?php

namespace App\Modules\Reports\Services;

use App\Modules\Accounts\Enums\AccountType;
use App\Modules\Accounts\Enums\InvoiceStatus;
use App\Modules\Accounts\Models\Account;
use App\Modules\Accounts\Models\CreditNote;
use App\Modules\Accounts\Models\Expense;
use App\Modules\Accounts\Models\Invoice;
use App\Modules\Accounts\Models\JournalLine;
use App\Modules\Accounts\Models\Receipt;
use App\Modules\Suppliers\Models\Supplier;
use App\Modules\Suppliers\Models\SupplierBill;
use App\Modules\System\Support\Money;
use App\Modules\Umrah\Models\UmrahGroup;
use App\Modules\Umrah\Services\UmrahService;
use App\Modules\Visa\Enums\VisaStatus;
use App\Modules\Visa\Models\VisaFile;
use Illuminate\Support\Carbon;

class ReportService
{
    public function __construct(private readonly UmrahService $umrahService) {}

    /**
     * @return array{sales: string, collection: string, dues: string, expenses: string, profit: string, invoice_count: int}
     */
    public function periodSummary(string $from, string $to): array
    {
        $invoices = Invoice::query()
            ->where('status', '!=', InvoiceStatus::VOID->value)
            ->whereBetween('invoice_date', [$from, $to])
            ->get();

        $sales = '0.00';
        $dues = '0.00';
        $profit = '0.00';
        foreach ($invoices as $inv) {
            $sales = Money::add($sales, $inv->total_amount);
            $dues = Money::add($dues, $inv->due_amount);
            $profit = Money::add($profit, $inv->profit_amount);
        }

        $collection = Money::normalize((string) Receipt::query()
            ->where('status', 'posted')
            ->where('is_refund', false)
            ->whereBetween('receipt_date', [$from, $to])
            ->sum('amount'));

        $expenses = Money::normalize((string) Expense::query()
            ->where('status', 'paid')
            ->whereBetween('expense_date', [$from, $to])
            ->sum('amount'));

        return [
            'sales' => $sales,
            'collection' => $collection,
            'dues' => $dues,
            'expenses' => $expenses,
            'profit' => Money::sub($profit, $expenses),
            'invoice_count' => $invoices->count(),
        ];
    }

    /**
     * @return list<array{service: string, count: int, revenue: string, cost: string, profit: string}>
     */
    public function serviceWiseProfit(string $from, string $to): array
    {
        $invoices = Invoice::query()
            ->where('status', '!=', InvoiceStatus::VOID->value)
            ->whereBetween('invoice_date', [$from, $to])
            ->get();

        $grouped = [];
        foreach ($invoices as $inv) {
            $key = $inv->service_type;
            if (! isset($grouped[$key])) {
                $grouped[$key] = ['service' => $key, 'count' => 0, 'revenue' => '0.00', 'cost' => '0.00', 'profit' => '0.00'];
            }
            $grouped[$key]['count']++;
            $grouped[$key]['revenue'] = Money::add($grouped[$key]['revenue'], $inv->total_amount);
            $grouped[$key]['cost'] = Money::add($grouped[$key]['cost'], $inv->total_cost);
            $grouped[$key]['profit'] = Money::add($grouped[$key]['profit'], $inv->profit_amount);
        }

        return array_values($grouped);
    }

    /**
     * @return list<array{staff: string, invoices: int, sales: string, profit: string}>
     */
    public function staffPerformance(string $from, string $to): array
    {
        $invoices = Invoice::query()
            ->with('assignedStaff')
            ->where('status', '!=', InvoiceStatus::VOID->value)
            ->whereBetween('invoice_date', [$from, $to])
            ->get();

        $map = [];
        foreach ($invoices as $inv) {
            $name = $inv->assignedStaff !== null ? $inv->assignedStaff->name : 'Unassigned';
            if (! isset($map[$name])) {
                $map[$name] = ['staff' => $name, 'invoices' => 0, 'sales' => '0.00', 'profit' => '0.00'];
            }
            $map[$name]['invoices']++;
            $map[$name]['sales'] = Money::add($map[$name]['sales'], $inv->total_amount);
            $map[$name]['profit'] = Money::add($map[$name]['profit'], $inv->profit_amount);
        }

        return array_values($map);
    }

    /**
     * @return list<array{customer: string, phone: string, current: string, days_31_60: string, days_61_90: string, days_90_plus: string, total_due: string}>
     */
    public function customerDueAging(): array
    {
        $invoices = Invoice::query()
            ->with('customer')
            ->where('status', '!=', InvoiceStatus::VOID->value)
            ->where('due_amount', '>', 0)
            ->get();

        $rows = [];
        $today = Carbon::today();

        foreach ($invoices as $inv) {
            $cid = $inv->customer_id;
            if (! isset($rows[$cid])) {
                $rows[$cid] = [
                    'customer' => $inv->customer->name,
                    'phone' => $inv->customer->phone,
                    'current' => '0.00',
                    'days_31_60' => '0.00',
                    'days_61_90' => '0.00',
                    'days_90_plus' => '0.00',
                    'total_due' => '0.00',
                ];
            }

            $refDate = $inv->due_date ?? $inv->invoice_date;
            $ageDays = (int) $refDate->diffInDays($today, false);

            if ($ageDays <= 30) {
                $rows[$cid]['current'] = Money::add($rows[$cid]['current'], $inv->due_amount);
            } elseif ($ageDays <= 60) {
                $rows[$cid]['days_31_60'] = Money::add($rows[$cid]['days_31_60'], $inv->due_amount);
            } elseif ($ageDays <= 90) {
                $rows[$cid]['days_61_90'] = Money::add($rows[$cid]['days_61_90'], $inv->due_amount);
            } else {
                $rows[$cid]['days_90_plus'] = Money::add($rows[$cid]['days_90_plus'], $inv->due_amount);
            }

            $rows[$cid]['total_due'] = Money::add($rows[$cid]['total_due'], $inv->due_amount);
        }

        return array_values($rows);
    }

    /**
     * @return list<array{supplier: string, type: string, billed: string, paid: string, due: string}>
     */
    public function supplierPayables(): array
    {
        $suppliers = Supplier::query()->where('is_active', true)->get();
        $rows = [];

        foreach ($suppliers as $sup) {
            $billed = Money::normalize((string) SupplierBill::query()->where('supplier_id', $sup->id)->where('status', '!=', 'void')->sum('amount'));
            $paid = Money::normalize((string) $sup->payments()->sum('amount'));
            $due = $sup->payableBalance();

            $rows[] = [
                'supplier' => $sup->name,
                'type' => $sup->type,
                'billed' => $billed,
                'paid' => $paid,
                'due' => $due,
            ];
        }

        return $rows;
    }

    /**
     * @return array{rows: list<array{code: string, name: string, type: string, debit: string, credit: string}>, total_debit: string, total_credit: string}
     */
    public function trialBalance(?string $asOf = null): array
    {
        $asOf ??= now()->toDateString();
        $accounts = Account::query()->orderBy('code')->get();

        $rows = [];
        $totalDebit = '0.00';
        $totalCredit = '0.00';

        foreach ($accounts as $acc) {
            $query = JournalLine::query()
                ->where('account_id', $acc->id)
                ->whereHas('entry', fn ($q) => $q->whereDate('entry_date', '<=', $asOf));

            $dr = Money::normalize((string) (clone $query)->sum('debit'));
            $cr = Money::normalize((string) (clone $query)->sum('credit'));

            if (Money::compare($dr, '0') === 0 && Money::compare($cr, '0') === 0) {
                continue;
            }

            $totalDebit = Money::add($totalDebit, $dr);
            $totalCredit = Money::add($totalCredit, $cr);

            $rows[] = [
                'code' => $acc->code,
                'name' => $acc->name,
                'type' => $acc->type->value,
                'debit' => $dr,
                'credit' => $cr,
            ];
        }

        return [
            'rows' => $rows,
            'total_debit' => $totalDebit,
            'total_credit' => $totalCredit,
        ];
    }

    /**
     * @return array{income: string, cogs: string, gross_profit: string, expenses: string, net_profit: string}
     */
    public function incomeStatement(string $from, string $to): array
    {
        $sumByType = function (AccountType $type) use ($from, $to): string {
            $accountIds = Account::query()->where('type', $type->value)->pluck('id');
            $query = JournalLine::query()
                ->whereIn('account_id', $accountIds)
                ->whereHas('entry', fn ($q) => $q->whereBetween('entry_date', [$from, $to]));

            $dr = Money::normalize((string) (clone $query)->sum('debit'));
            $cr = Money::normalize((string) (clone $query)->sum('credit'));

            return $type === AccountType::INCOME ? Money::sub($cr, $dr) : Money::sub($dr, $cr);
        };

        $income = $sumByType(AccountType::INCOME);
        $cogs = $sumByType(AccountType::COGS);
        $gross = Money::sub($income, $cogs);
        $expenses = $sumByType(AccountType::EXPENSE);
        $net = Money::sub($gross, $expenses);

        return [
            'income' => $income,
            'cogs' => $cogs,
            'gross_profit' => $gross,
            'expenses' => $expenses,
            'net_profit' => $net,
        ];
    }

    /**
     * @return array{assets: string, liabilities: string, equity: string, retained_earnings: string, liabilities_and_equity: string}
     */
    public function balanceSheet(?string $asOf = null): array
    {
        $asOf ??= now()->toDateString();

        $netType = function (AccountType $type, bool $debitNormal) use ($asOf): string {
            $ids = Account::query()->where('type', $type->value)->pluck('id');
            $q = JournalLine::query()
                ->whereIn('account_id', $ids)
                ->whereHas('entry', fn ($e) => $e->whereDate('entry_date', '<=', $asOf));
            $dr = Money::normalize((string) (clone $q)->sum('debit'));
            $cr = Money::normalize((string) (clone $q)->sum('credit'));

            return $debitNormal ? Money::sub($dr, $cr) : Money::sub($cr, $dr);
        };

        $assets = $netType(AccountType::ASSET, true);
        $liabilities = $netType(AccountType::LIABILITY, false);
        $equity = $netType(AccountType::EQUITY, false);
        $pnl = $this->incomeStatement('2000-01-01', $asOf);
        $retained = $pnl['net_profit'];

        return [
            'assets' => $assets,
            'liabilities' => $liabilities,
            'equity' => $equity,
            'retained_earnings' => $retained,
            'liabilities_and_equity' => Money::add(Money::add($liabilities, $equity), $retained),
        ];
    }

    /**
     * @return array{total: int, approved: int, rejected: int, sla_breached: int, approval_rate: float, total_profit: string}
     */
    public function visaAnalytics(): array
    {
        $files = VisaFile::query()->get();
        $approved = $files->where('status', VisaStatus::APPROVED)->count() + $files->where('status', VisaStatus::DELIVERED)->count() + $files->where('status', VisaStatus::CLOSED)->count();
        $rejected = $files->where('status', VisaStatus::REJECTED)->count();
        $decided = $approved + $rejected;
        $slaBreached = $files->filter(fn (VisaFile $f): bool => $f->isSlaBreached())->count();
        $profit = '0.00';
        foreach ($files as $f) {
            $profit = Money::add($profit, $f->profit_amount);
        }

        return [
            'total' => $files->count(),
            'approved' => $approved,
            'rejected' => $rejected,
            'sla_breached' => $slaBreached,
            'approval_rate' => $decided > 0 ? round(($approved / $decided) * 100, 1) : 0.0,
            'total_profit' => $profit,
        ];
    }

    /**
     * @return list<array{group: string, code: string, departure: string, seats_booked: int, seats_total: int, revenue: string, collected: string, due: string, profit: string}>
     */
    public function umrahGroupPnl(): array
    {
        $rows = [];
        foreach (UmrahGroup::query()->orderBy('departure_date')->get() as $group) {
            $sum = $this->umrahService->groupSummary($group);
            $rows[] = [
                'group' => $group->name,
                'code' => $group->group_code,
                'departure' => $group->departure_date->format('d M Y'),
                'seats_booked' => $sum['seats_booked'],
                'seats_total' => $sum['seats_total'],
                'revenue' => $sum['revenue'],
                'collected' => $sum['collected'],
                'due' => $sum['due'],
                'profit' => $sum['profit'],
            ];
        }

        return $rows;
    }

    /**
     * @return array{count: int, total_refunded: string}
     */
    public function refundSummary(string $from, string $to): array
    {
        $notes = CreditNote::query()
            ->whereIn('status', ['approved', 'applied'])
            ->whereBetween('issue_date', [$from, $to])
            ->get();

        $total = '0.00';
        foreach ($notes as $n) {
            $total = Money::add($total, $n->amount);
        }

        return [
            'count' => $notes->count(),
            'total_refunded' => $total,
        ];
    }
}
