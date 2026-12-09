<?php

use App\Http\Controllers\AccountingPdfController;
use App\Http\Controllers\ApplicationTrackingController;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\CustomerPortalController;
use App\Http\Controllers\DocumentVaultController;
use App\Http\Controllers\HotelVoucherPdfController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\PublicWebsiteController;
use App\Http\Controllers\QuotationPdfController;
use App\Http\Controllers\ReportsExportController;
use App\Http\Controllers\SystemOperationsController;
use App\Http\Controllers\TourPdfController;
use App\Http\Controllers\TwoFactorController;
use App\Http\Controllers\UmrahPdfController;
use App\Http\Controllers\VisaPdfController;
use Illuminate\Support\Facades\Route;

// Language switcher
Route::get('/lang/{locale}', [LocaleController::class, 'switch'])
    ->whereIn('locale', ['en', 'bn'])
    ->name('locale.switch');

// Public SEO Website
Route::get('/', [PublicWebsiteController::class, 'home'])->name('home');
Route::get('/about', [PublicWebsiteController::class, 'about'])->name('public.about');
Route::get('/umrah', [PublicWebsiteController::class, 'umrahIndex'])->name('public.umrah.index');
Route::get('/umrah-guide', [PublicWebsiteController::class, 'umrahGuide'])->name('public.umrah.guide');
Route::get('/umrah/{slug}', [PublicWebsiteController::class, 'umrahShow'])->name('public.umrah.show');
Route::get('/tours', [PublicWebsiteController::class, 'toursIndex'])->name('public.tours.index');
Route::get('/tours/{slug}', [PublicWebsiteController::class, 'toursShow'])->name('public.tours.show');
Route::get('/visa', [PublicWebsiteController::class, 'visaIndex'])->name('public.visa.index');
Route::get('/visa/type/{typeSlug}', [PublicWebsiteController::class, 'visaByType'])->name('public.visa.type');
Route::get('/visa/{slug}', [PublicWebsiteController::class, 'visaShow'])->name('public.visa.show');
Route::get('/hotels', [PublicWebsiteController::class, 'hotels'])->name('public.hotels');
Route::get('/air-ticket', [PublicWebsiteController::class, 'airTicket'])->name('public.air-ticket');
Route::get('/blog', [PublicWebsiteController::class, 'blogIndex'])->name('public.blog.index');
Route::get('/blog/{slug}', [PublicWebsiteController::class, 'blogShow'])->name('public.blog.show');
Route::get('/gallery', [PublicWebsiteController::class, 'gallery'])->name('public.gallery');
Route::get('/testimonials', [PublicWebsiteController::class, 'testimonials'])->name('public.testimonials');
Route::get('/faq', [PublicWebsiteController::class, 'faq'])->name('public.faq');
Route::get('/offers', [PublicWebsiteController::class, 'offers'])->name('public.offers');
Route::get('/contact', [PublicWebsiteController::class, 'contact'])->name('public.contact');

// Legal CMS Pages
Route::get('/{slug}', [PublicWebsiteController::class, 'legalPage'])
    ->whereIn('slug', ['privacy-policy', 'terms', 'refund-policy'])
    ->name('public.legal');

// Public forms (rate-limited + honeypot/captcha)
Route::post('/inquire', [PublicWebsiteController::class, 'submitInquiry'])
    ->middleware('throttle:10,1')
    ->name('public.inquiry.submit');

Route::post('/newsletter', [PublicWebsiteController::class, 'subscribeNewsletter'])
    ->middleware('throttle:10,1')
    ->name('public.newsletter.subscribe');

// Public Rate-Limited Application Tracking
Route::get('/track', [ApplicationTrackingController::class, 'index'])->name('public.track');
Route::post('/track', [ApplicationTrackingController::class, 'lookup'])
    ->middleware('throttle:15,1')
    ->name('public.track.lookup');

// SEO Sitemap & Robots
Route::get('/sitemap.xml', [PublicWebsiteController::class, 'sitemap'])->name('public.sitemap');
Route::get('/robots.txt', [PublicWebsiteController::class, 'robots'])->name('public.robots');

// Public Share Links & Brochures
Route::get('/q/{token}', [QuotationPdfController::class, 'publicView'])->name('quotations.public');
Route::get('/inv/{token}', [AccountingPdfController::class, 'publicInvoice'])->name('invoices.public');
Route::get('/hv/{token}', [HotelVoucherPdfController::class, 'publicVoucher'])->name('hotels.voucher.public');
Route::get('/umrah/packages/{package}/brochure-pdf', [UmrahPdfController::class, 'packageBrochure'])->name('umrah.brochure');

// Customer Portal Auth
Route::prefix('account')->group(function () {
    Route::get('/login', [CustomerAuthController::class, 'showLogin'])->name('account.login');
    Route::post('/login', [CustomerAuthController::class, 'login'])->middleware('throttle:10,1')->name('account.login.submit');
    Route::get('/register', [CustomerAuthController::class, 'showRegister'])->name('account.register');
    Route::post('/register', [CustomerAuthController::class, 'register'])->middleware('throttle:10,1')->name('account.register.submit');
    Route::get('/forgot-password', [CustomerAuthController::class, 'showForgotPassword'])->name('account.password.request');
    Route::post('/forgot-password', [CustomerAuthController::class, 'sendResetLink'])->middleware('throttle:5,1')->name('account.password.email');
    Route::post('/logout', [CustomerAuthController::class, 'logout'])->name('account.logout');

    Route::middleware('auth')->group(function () {
        Route::get('/', [CustomerPortalController::class, 'dashboard'])->name('account.dashboard');
        Route::post('/profile', [CustomerPortalController::class, 'updateProfile'])->name('account.profile.update');
        Route::post('/payment-proof', [CustomerPortalController::class, 'submitPaymentProof'])->name('account.payment.submit');
        Route::post('/tickets', [CustomerPortalController::class, 'createTicket'])->name('account.tickets.store');
        Route::get('/gdpr-export', [CustomerPortalController::class, 'gdprExport'])->name('account.gdpr.export');
        Route::post('/gdpr-delete', [CustomerPortalController::class, 'gdprDeleteRequest'])->name('account.gdpr.delete');
    });
});

// Authenticated Protected Downloads, PDFs, 2FA & Exports
Route::middleware('auth')->group(function () {
    Route::get('/two-factor-challenge', [TwoFactorController::class, 'show'])->name('two-factor.challenge');
    Route::post('/two-factor-challenge', [TwoFactorController::class, 'verify'])
        ->middleware('throttle:10,1')
        ->name('two-factor.verify');

    Route::get('/vault/documents/{document}', [DocumentVaultController::class, 'download'])
        ->middleware('signed')
        ->name('vault.document.download');

    Route::get('/quotations/{quotation}/pdf', [QuotationPdfController::class, 'pdf'])->name('quotations.pdf');
    Route::get('/invoices/{invoice}/pdf', [AccountingPdfController::class, 'invoicePdf'])->name('invoices.pdf');
    Route::get('/receipts/{receipt}/pdf', [AccountingPdfController::class, 'receiptPdf'])->name('receipts.pdf');

    Route::get('/visa/{visaFile}/pdf/{type}', [VisaPdfController::class, 'document'])
        ->whereIn('type', ['cover-sheet', 'doc-receipt', 'status-slip'])
        ->name('visa.pdf');

    Route::get('/umrah/groups/{group}/manifest-pdf', [UmrahPdfController::class, 'manifest'])->name('umrah.group.manifest');
    Route::get('/umrah/groups/{group}/rooming-pdf', [UmrahPdfController::class, 'roomingList'])->name('umrah.group.rooming.pdf');
    Route::get('/umrah/groups/{group}/rooming-csv', [UmrahPdfController::class, 'roomingCsv'])->name('umrah.group.rooming.csv');
    Route::get('/umrah/passengers/{passenger}/id-card-pdf', [UmrahPdfController::class, 'pilgrimIdCard'])->name('umrah.passenger.id-card');

    Route::get('/tours/bookings/{booking}/voucher-pdf', [TourPdfController::class, 'voucher'])->name('tours.booking.voucher');
    Route::get('/hotels/vouchers/{voucher}/pdf', [HotelVoucherPdfController::class, 'pdf'])->name('hotels.voucher.pdf');

    Route::get('/reports/export/{report}/{format}', [ReportsExportController::class, 'export'])
        ->whereIn('format', ['pdf', 'csv'])
        ->name('reports.export');

    Route::get('/imports/template/{type}', [SystemOperationsController::class, 'downloadImportTemplate'])
        ->name('imports.template');

    Route::get('/backups/download/{filename}', [SystemOperationsController::class, 'downloadBackup'])
        ->name('backups.download');
});
