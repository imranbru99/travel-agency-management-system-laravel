<?php

namespace App\Filament\Pages;

use App\Modules\System\Models\ImportJob;
use App\Modules\System\Services\ImportCenterService;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

class DataImportCenter extends Page
{
    use WithFileUploads;

    protected static ?string $navigationIcon = 'heroicon-o-arrow-up-tray';

    protected static ?string $navigationGroup = 'Administration';

    protected static ?string $navigationLabel = 'Excel / CSV Import Center';

    protected static ?int $navigationSort = 18;

    protected static string $view = 'filament.pages.data-import-center';

    public string $importType = 'customers';

    public bool $dryRun = true;

    public ?TemporaryUploadedFile $file = null;

    public ?ImportJob $lastJob = null;

    public static function canAccess(): bool
    {
        return Auth::user()?->can('imports.view') ?? false;
    }

    /**
     * @return Collection<int, ImportJob>
     */
    public function getRecentJobsProperty(): Collection
    {
        return ImportJob::query()->with('user')->latest()->take(15)->get();
    }

    public function runImport(ImportCenterService $service): void
    {
        abort_unless(Auth::user()?->can('imports.create') ?? false, 403);

        $this->validate([
            'importType' => ['required', 'in:customers,visa_files,umrah_passengers,supplier_balances'],
            'file' => ['required', 'file', 'mimes:csv,txt,xlsx,xls', 'max:10240'],
        ]);

        if ($this->file === null) {
            return;
        }

        $job = $service->processFile(
            $this->importType,
            $this->file->getRealPath(),
            $this->file->getClientOriginalName(),
            $this->dryRun
        );

        $this->lastJob = $job;
        $this->file = null;

        Notification::make()
            ->title($this->dryRun ? 'Dry-Run Validation Complete' : 'Import Processed')
            ->body("Rows: {$job->total_rows} | Valid/Imported: {$job->imported_rows} | Errors: {$job->failed_rows}")
            ->color($job->failed_rows > 0 ? 'warning' : 'success')
            ->send();
    }
}
