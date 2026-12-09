<?php

namespace App\Providers;

use App\Models\User;
use App\Modules\Accounts\Models\Account;
use App\Modules\Accounts\Models\CashClosing;
use App\Modules\Accounts\Models\Commission;
use App\Modules\Accounts\Models\Expense;
use App\Modules\Accounts\Models\Invoice;
use App\Modules\Accounts\Models\Receipt;
use App\Modules\Accounts\Policies\AccountPolicy;
use App\Modules\Accounts\Policies\CashClosingPolicy;
use App\Modules\Accounts\Policies\CommissionPolicy;
use App\Modules\Accounts\Policies\ExpensePolicy;
use App\Modules\Accounts\Policies\InvoicePolicy;
use App\Modules\Accounts\Policies\ReceiptPolicy;
use App\Modules\Customers\Models\Customer;
use App\Modules\Customers\Policies\CustomerPolicy;
use App\Modules\Hotels\Models\Hotel;
use App\Modules\Hotels\Models\HotelBooking;
use App\Modules\Hotels\Policies\HotelBookingPolicy;
use App\Modules\Hotels\Policies\HotelPolicy;
use App\Modules\Leads\Models\FollowUp;
use App\Modules\Leads\Models\Lead;
use App\Modules\Leads\Models\Quotation;
use App\Modules\Leads\Policies\FollowUpPolicy;
use App\Modules\Leads\Policies\LeadPolicy;
use App\Modules\Leads\Policies\QuotationPolicy;
use App\Modules\Packages\Models\TourBooking;
use App\Modules\Packages\Models\TourPackage;
use App\Modules\Packages\Policies\TourBookingPolicy;
use App\Modules\Packages\Policies\TourPackagePolicy;
use App\Modules\Settings\Models\Branch;
use App\Modules\Settings\Policies\BranchPolicy;
use App\Modules\Settings\Services\SettingsService;
use App\Modules\Suppliers\Models\Supplier;
use App\Modules\Suppliers\Models\SupplierBill;
use App\Modules\Suppliers\Policies\SupplierBillPolicy;
use App\Modules\Suppliers\Policies\SupplierPolicy;
use App\Modules\System\Enums\RoleName;
use App\Modules\System\Models\ApprovalRequest;
use App\Modules\System\Models\LoginHistory;
use App\Modules\System\Policies\ApprovalRequestPolicy;
use App\Modules\System\Policies\RolePolicy;
use App\Modules\System\Policies\UserPolicy;
use App\Modules\Tickets\Models\TicketSale;
use App\Modules\Tickets\Policies\TicketSalePolicy;
use App\Modules\Umrah\Models\UmrahGroup;
use App\Modules\Umrah\Models\UmrahPackage;
use App\Modules\Umrah\Models\UmrahPassenger;
use App\Modules\Umrah\Policies\UmrahPolicy;
use App\Modules\Visa\Models\VisaCountry;
use App\Modules\Visa\Models\VisaFile;
use App\Modules\Visa\Models\VisaType;
use App\Modules\Visa\Policies\VisaFilePolicy;
use App\Modules\Visa\Policies\VisaMasterPolicy;
use App\Modules\Website\Models\Banner;
use App\Modules\Website\Models\BlogPost;
use App\Modules\Website\Models\CmsPage;
use App\Modules\Website\Models\Faq;
use App\Modules\Website\Models\GalleryItem;
use App\Modules\Website\Models\Testimonial;
use App\Modules\Website\Policies\BlogPolicy;
use App\Modules\Website\Policies\CmsPolicy;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Spatie\Permission\Models\Role;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(SettingsService::class);
    }

    public function boot(): void
    {
        Gate::before(function (User $user, string $ability): ?bool {
            return $user->hasRole(RoleName::SUPER_ADMIN->value) ? true : null;
        });

        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Role::class, RolePolicy::class);
        Gate::policy(Branch::class, BranchPolicy::class);
        Gate::policy(ApprovalRequest::class, ApprovalRequestPolicy::class);
        Gate::policy(Customer::class, CustomerPolicy::class);
        Gate::policy(Lead::class, LeadPolicy::class);
        Gate::policy(FollowUp::class, FollowUpPolicy::class);
        Gate::policy(Quotation::class, QuotationPolicy::class);
        Gate::policy(Invoice::class, InvoicePolicy::class);
        Gate::policy(Receipt::class, ReceiptPolicy::class);
        Gate::policy(Supplier::class, SupplierPolicy::class);
        Gate::policy(SupplierBill::class, SupplierBillPolicy::class);
        Gate::policy(Expense::class, ExpensePolicy::class);
        Gate::policy(Account::class, AccountPolicy::class);
        Gate::policy(CashClosing::class, CashClosingPolicy::class);
        Gate::policy(Commission::class, CommissionPolicy::class);
        Gate::policy(VisaFile::class, VisaFilePolicy::class);
        Gate::policy(VisaCountry::class, VisaMasterPolicy::class);
        Gate::policy(VisaType::class, VisaMasterPolicy::class);
        Gate::policy(UmrahPackage::class, UmrahPolicy::class);
        Gate::policy(UmrahGroup::class, UmrahPolicy::class);
        Gate::policy(UmrahPassenger::class, UmrahPolicy::class);
        Gate::policy(TourPackage::class, TourPackagePolicy::class);
        Gate::policy(TourBooking::class, TourBookingPolicy::class);
        Gate::policy(Hotel::class, HotelPolicy::class);
        Gate::policy(HotelBooking::class, HotelBookingPolicy::class);
        Gate::policy(TicketSale::class, TicketSalePolicy::class);
        Gate::policy(CmsPage::class, CmsPolicy::class);
        Gate::policy(Banner::class, CmsPolicy::class);
        Gate::policy(Testimonial::class, CmsPolicy::class);
        Gate::policy(Faq::class, CmsPolicy::class);
        Gate::policy(GalleryItem::class, CmsPolicy::class);
        Gate::policy(BlogPost::class, BlogPolicy::class);

        Event::listen(Login::class, function (Login $event): void {
            if (! Schema::hasTable('login_histories')) {
                return;
            }
            /** @var User $user */
            $user = $event->user;
            $ip = request()->ip();
            $user->forceFill([
                'last_login_at' => now(),
                'last_login_ip' => $ip,
            ])->saveQuietly();

            LoginHistory::query()->create([
                'user_id' => $user->id,
                'email' => $user->email,
                'ip_address' => $ip,
                'user_agent' => (string) request()->userAgent(),
                'successful' => true,
                'logged_in_at' => now(),
            ]);
        });

        Event::listen(Failed::class, function (Failed $event): void {
            if (! Schema::hasTable('login_histories')) {
                return;
            }
            LoginHistory::query()->create([
                'user_id' => $event->user?->getAuthIdentifier(),
                'email' => is_string($event->credentials['email'] ?? null) ? $event->credentials['email'] : null,
                'ip_address' => request()->ip(),
                'user_agent' => (string) request()->userAgent(),
                'successful' => false,
                'logged_in_at' => now(),
            ]);
        });

        View::composer('*', function (\Illuminate\View\View $view): void {
            $view->with('appSettings', app(SettingsService::class));
        });
    }
}
