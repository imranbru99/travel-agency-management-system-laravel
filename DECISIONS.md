# Architectural & Product Decisions (`DECISIONS.md`)

This document records engineering and product decisions made while building the Travel Agency Management System for a Dhaka-based travel agency (**Safar Al-Barakah Travels & Tours** / সফর আল-বারাকাহ ট্রাভেলস অ্যান্ড ট্যুরস).

## 1. Framework & Package Stack
- **Laravel 12** (`^12.0`) + **Filament 3** (`3.*`) + **Livewire 3** + **Tailwind CSS 4** + **Alpine.js** + **Swiper**: Pinned to Laravel 12 (instead of 13) to guarantee full, advisory-free compatibility with Filament v3, `maatwebsite/excel`, `spatie/laravel-permission`, `spatie/laravel-activitylog`, `spatie/laravel-medialibrary`, and `spatie/laravel-backup`.
- **Role & Permission Matrix**: Implemented directly on `spatie/laravel-permission` with a custom Filament `RoleResource` providing a grouped module-by-action matrix (`view`, `create`, `edit`, `delete`, `approve`, `export`) across all 12 roles. This avoids third-party Filament Shield version drift, supports custom actions (`approve`, `export`), and passes Larastan level 5 cleanly.
- **Database Compatibility**: Production `.env.example` and deployment docs target **MySQL 8 + Redis (cache/queues/Horizon-compatible)**. All migrations use portable column types (`decimal(14,2)`, indexed foreign keys, string status enums, JSON metadata) so they run cleanly on both MySQL 8 in production and SQLite in local development / CI test runs.

## 2. Modular Architecture
- Business domain code lives under `app/Modules/{Settings,Customers,Leads,Visa,Umrah,Packages,Hotels,Accounts,Suppliers,Tickets,Website,Reports,System}` with `Models`, `Enums`, `Services`, `Policies`, `Imports`, `Exports`, `Jobs`, and `Notifications`.
- Filament v3 Resources, Clusters, Pages, and Widgets live in `app/Filament` and delegate all business logic and money-moving operations to module `Services` wrapped in `DB::transaction()`.
- Multi-branch-ready: `branches` table is seeded with a default Dhaka head office branch (`DHAKA-HQ`), and nullable `branch_id` foreign keys exist on all core transactional and CRM tables.

## 3. Security & Privacy
- **Sensitive PII Encryption**: Customer passport numbers and NID numbers are stored using Laravel's `encrypted` cast alongside deterministic HMAC-SHA256 hashes (`passport_hash`, `nid_hash`) to allow duplicate detection and exact lookups without storing plaintext PII.
- **Document Vault**: Sensitive documents (passports, NIDs, visa copies, bank statements) are stored on the private `private_vault` filesystem disk (`storage/app/private_vault`) and served exclusively via time-limited signed URLs with authorization checks and audit logging (`document_access_logs`).
- **2FA (TOTP)**: Built with `pragmarx/google2fa` + `bacon/bacon-qr-code` for admin/staff accounts, configurable per user and enforceable for admin roles via settings.
- **Public Forms & Tracking**: Protected with Laravel rate limiters, honeypot fields, and an optional Cloudflare Turnstile / reCAPTCHA verification service (gracefully bypassed in local/testing when no site key is configured, enforced when configured). Public application tracking requires File Number + last 4 digits of Phone or Passport and returns only non-sensitive milestone status.

## 4. Accounting & Money Rules
- All monetary columns are `DECIMAL(14,2)` with `currency` (default `BDT`) and `exchange_rate` (default `1.000000`) captured on every financial record. Floating-point arithmetic is never used for ledger calculations (`bcmath` / string decimal helpers used for totals).
- Double-entry ledger (`accounts`, `journal_entries`, `journal_lines`) is automatically posted via `AccountingService` on invoices, money receipts, supplier bills, supplier payments, expenses, and refunds/credit notes, respecting closed accounting periods (`cash_closings` / period lock).
- Sensitive financial actions (refunds, discounts exceeding role limit, payment deletion/void, closed period edits) flow through `approval_requests` requiring Manager or Owner/Director approval with reason and audit log.

## 5. PDFs, Bangla Typography & Local Curated Assets
- PDFs use `barryvdh/laravel-dompdf` configured with UTF-8 Unicode font support (Noto Sans Bengali / DejaVu Sans) and SVG QR codes via `bacon/bacon-qr-code`.
- Seeded demo imagery uses curated local SVG/PNG visual assets generated into `public/images/demo/` so the public website, packages, hotels, gallery, and blog look rich and complete on first run without external broken hotlinks.

## 6. Out-of-Scope Boundaries Respected
- **Air Ticketing**: Strictly no GDS, flight search, or airline API integration. Includes only the optional manual `Ticket Sales Entry` module (toggled via `settings.enable_ticket_sales_entry`) for consolidated P&L reporting and a simple public Air Ticket inquiry form that creates a CRM Lead.
