<?php

namespace App\Modules\System\Services;

use App\Modules\Customers\Models\Customer;
use App\Modules\Customers\Services\CustomerService;
use App\Modules\Settings\Models\Country;
use App\Modules\Suppliers\Models\Supplier;
use App\Modules\System\Models\ImportJob;
use App\Modules\Umrah\Models\UmrahGroup;
use App\Modules\Umrah\Models\UmrahPassenger;
use App\Modules\Umrah\Services\UmrahService;
use App\Modules\Visa\Enums\VisaStatus;
use App\Modules\Visa\Models\VisaFile;
use App\Modules\Visa\Models\VisaType;
use App\Modules\Visa\Services\VisaService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\StringValueBinder;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ImportCenterService
{
    public function __construct(
        private readonly CustomerService $customerService,
        private readonly VisaService $visaService,
        private readonly UmrahService $umrahService,
    ) {}

    /**
     * @return array<string, list<string>>
     */
    public static function templates(): array
    {
        return [
            'customers' => ['name', 'phone', 'email', 'type', 'passport_number', 'passport_expiry_date', 'city', 'notes'],
            'visa_files' => ['customer_phone', 'country_code', 'visa_type_slug', 'selling_price', 'embassy_fee', 'notes'],
            'umrah_passengers' => ['group_code', 'customer_phone', 'sharing_type', 'gender', 'passport_number', 'package_price'],
            'supplier_balances' => ['supplier_code', 'name', 'type', 'phone', 'country', 'currency', 'opening_balance'],
        ];
    }

    public function processFile(string $importType, string $absolutePath, string $originalName, bool $dryRun = false): ImportJob
    {
        $rows = $this->readSpreadsheetRows($absolutePath);
        $total = count($rows);
        $imported = 0;
        $errors = [];

        foreach ($rows as $index => $row) {
            $rowNumber = $index + 2; // +1 header, +1 1-indexed
            $error = match ($importType) {
                'customers' => $this->importCustomerRow($row, $dryRun),
                'visa_files' => $this->importVisaRow($row, $dryRun),
                'umrah_passengers' => $this->importUmrahPassengerRow($row, $dryRun),
                'supplier_balances' => $this->importSupplierBalanceRow($row, $dryRun),
                default => "Unsupported import type: {$importType}",
            };

            if ($error !== null) {
                $errors[] = ['row' => $rowNumber, 'error' => $error];
            } else {
                $imported++;
            }
        }

        $failed = count($errors);
        $status = $dryRun
            ? ($failed === 0 ? 'dry_run_ok' : 'dry_run_errors')
            : ($failed === 0 ? 'completed' : 'completed_with_errors');

        return ImportJob::query()->create([
            'branch_id' => Auth::user()?->branch_id,
            'user_id' => Auth::id(),
            'import_type' => $importType,
            'filename' => $originalName,
            'file_path' => $absolutePath,
            'is_dry_run' => $dryRun,
            'total_rows' => $total,
            'imported_rows' => $imported,
            'failed_rows' => $failed,
            'error_report' => $errors,
            'status' => $status,
        ]);
    }

    /**
     * @return list<array<string, string>>
     */
    private function readSpreadsheetRows(string $path): array
    {
        Cell::setValueBinder(new StringValueBinder);
        $spreadsheet = IOFactory::load($path);
        $sheet = $spreadsheet->getActiveSheet();
        $raw = $sheet->toArray(null, true, true, false);
        if (count($raw) < 2) {
            return [];
        }

        $headers = array_map(fn ($h): string => strtolower(trim((string) $h)), $raw[0]);
        $rows = [];

        for ($i = 1; $i < count($raw); $i++) {
            $line = $raw[$i];
            $assoc = [];
            $hasAny = false;
            foreach ($headers as $colIdx => $header) {
                if ($header === '') {
                    continue;
                }
                $val = trim((string) ($line[$colIdx] ?? ''));
                if ($val !== '') {
                    $hasAny = true;
                }
                $assoc[$header] = $val;
            }
            if ($hasAny) {
                $rows[] = $assoc;
            }
        }

        return $rows;
    }

    /**
     * @param  array<string, string>  $row
     */
    private function importCustomerRow(array $row, bool $dryRun): ?string
    {
        $v = Validator::make($row, [
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:32'],
            'email' => ['nullable', 'email'],
            'type' => ['nullable', 'in:individual,corporate'],
            'passport_expiry_date' => ['nullable', 'date'],
        ]);

        if ($v->fails()) {
            return implode('; ', $v->errors()->all());
        }

        if ($this->customerService->findDuplicates($row['phone'], $row['passport_number'] ?? null)->isNotEmpty()) {
            return "Duplicate customer detected for phone {$row['phone']} or passport.";
        }

        if (! $dryRun) {
            Customer::query()->create([
                'name' => $row['name'],
                'phone' => $row['phone'],
                'whatsapp' => $row['phone'],
                'email' => ($row['email'] ?? '') ?: null,
                'type' => ($row['type'] ?? '') ?: 'individual',
                'passport_number' => ($row['passport_number'] ?? '') ?: null,
                'passport_expiry_date' => ($row['passport_expiry_date'] ?? '') ?: null,
                'city' => ($row['city'] ?? '') ?: 'Dhaka',
                'notes' => ($row['notes'] ?? '') ?: null,
                'source' => 'excel_import',
            ]);
        }

        return null;
    }

    /**
     * @param  array<string, string>  $row
     */
    private function importVisaRow(array $row, bool $dryRun): ?string
    {
        $customer = Customer::query()->where('phone', $row['customer_phone'] ?? '')->first();
        if ($customer === null) {
            return 'Customer phone not found: '.($row['customer_phone'] ?? '');
        }
        $country = Country::query()->where('code', strtoupper($row['country_code'] ?? ''))->first();
        if ($country === null) {
            return 'Invalid country_code: '.($row['country_code'] ?? '');
        }
        $type = VisaType::query()->where('slug', strtolower($row['visa_type_slug'] ?? 'tourist'))->first();
        if ($type === null) {
            return 'Invalid visa_type_slug: '.($row['visa_type_slug'] ?? '');
        }

        if (! $dryRun) {
            $file = VisaFile::query()->create([
                'customer_id' => $customer->id,
                'country_id' => $country->id,
                'visa_type_id' => $type->id,
                'selling_price' => is_numeric($row['selling_price'] ?? '') ? $row['selling_price'] : '0.00',
                'embassy_fee' => is_numeric($row['embassy_fee'] ?? '') ? $row['embassy_fee'] : '0.00',
                'status' => VisaStatus::INQUIRY,
                'notes' => ($row['notes'] ?? '') ?: 'Imported via Excel Center',
            ]);
            $this->visaService->initializeFile($file);
        }

        return null;
    }

    /**
     * @param  array<string, string>  $row
     */
    private function importUmrahPassengerRow(array $row, bool $dryRun): ?string
    {
        $group = UmrahGroup::query()->where('group_code', $row['group_code'] ?? '')->first();
        if ($group === null) {
            return 'Umrah group_code not found: '.($row['group_code'] ?? '');
        }
        $customer = Customer::query()->where('phone', $row['customer_phone'] ?? '')->first();
        if ($customer === null) {
            return 'Customer phone not found: '.($row['customer_phone'] ?? '');
        }

        if (! $dryRun) {
            $pax = UmrahPassenger::query()->create([
                'umrah_group_id' => $group->id,
                'customer_id' => $customer->id,
                'sharing_type' => ($row['sharing_type'] ?? '') ?: 'quad',
                'gender' => ($row['gender'] ?? '') ?: 'male',
                'passport_number' => ($row['passport_number'] ?? '') ?: null,
                'package_price' => is_numeric($row['package_price'] ?? '') ? $row['package_price'] : '0.00',
            ]);
            $this->umrahService->enrollPassenger($pax);
        }

        return null;
    }

    /**
     * @param  array<string, string>  $row
     */
    private function importSupplierBalanceRow(array $row, bool $dryRun): ?string
    {
        $v = Validator::make($row, [
            'supplier_code' => ['required', 'string', 'max:32'],
            'name' => ['required', 'string', 'max:255'],
            'opening_balance' => ['required', 'numeric'],
        ]);

        if ($v->fails()) {
            return implode('; ', $v->errors()->all());
        }

        if (! $dryRun) {
            Supplier::query()->updateOrCreate(
                ['supplier_code' => $row['supplier_code']],
                [
                    'name' => $row['name'],
                    'type' => ($row['type'] ?? '') ?: 'hotel',
                    'phone' => ($row['phone'] ?? '') ?: null,
                    'country' => ($row['country'] ?? '') ?: 'Bangladesh',
                    'currency' => ($row['currency'] ?? '') ?: 'BDT',
                    'opening_balance' => $row['opening_balance'],
                    'is_active' => true,
                ]
            );
        }

        return null;
    }
}
