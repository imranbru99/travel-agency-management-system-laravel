<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visa_types', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 64)->unique();
            $table->string('name');
            $table->string('name_bn')->nullable();
            $table->text('description')->nullable();
            $table->text('description_bn')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('visa_countries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('country_id')->constrained('countries')->cascadeOnDelete();
            $table->foreignId('visa_type_id')->constrained('visa_types')->cascadeOnDelete();
            $table->string('slug', 120)->unique();
            $table->string('entry_type', 32)->default('single');
            $table->unsignedInteger('duration_days')->default(30);
            $table->unsignedInteger('validity_days')->default(90);
            $table->unsignedInteger('processing_days_min')->default(5);
            $table->unsignedInteger('processing_days_max')->default(10);
            $table->unsignedInteger('sla_days')->default(12);
            $table->string('embassy_name')->nullable();
            $table->decimal('embassy_fee', 14, 2)->default(0);
            $table->decimal('service_charge', 14, 2)->default(0);
            $table->decimal('courier_fee', 14, 2)->default(0);
            $table->decimal('selling_price', 14, 2)->default(0);
            $table->string('currency', 10)->default('BDT');
            $table->text('overview')->nullable();
            $table->text('overview_bn')->nullable();
            $table->json('process_steps')->nullable();
            $table->json('faqs')->nullable();
            $table->text('refund_policy_on_rejection')->nullable();
            $table->boolean('is_featured')->default(false)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->string('seo_title')->nullable();
            $table->text('seo_description')->nullable();
            $table->timestamps();
            $table->unique(['country_id', 'visa_type_id']);
        });

        Schema::create('visa_checklist_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visa_country_id')->constrained('visa_countries')->cascadeOnDelete();
            $table->string('title');
            $table->string('title_bn')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_mandatory')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('visa_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('file_number', 32)->unique();
            $table->foreignId('customer_id')->constrained('customers')->restrictOnDelete();
            $table->foreignId('visa_country_id')->nullable()->constrained('visa_countries')->nullOnDelete();
            $table->foreignId('country_id')->constrained('countries')->restrictOnDelete();
            $table->foreignId('visa_type_id')->constrained('visa_types')->restrictOnDelete();
            $table->string('entry_type', 32)->default('single');
            $table->unsignedInteger('duration_days')->default(30);
            $table->string('embassy_vfs')->nullable();
            $table->string('processing_type', 20)->default('normal'); // normal, urgent
            $table->decimal('embassy_fee', 14, 2)->default(0);
            $table->decimal('service_charge', 14, 2)->default(0);
            $table->decimal('courier_fee', 14, 2)->default(0);
            $table->decimal('other_fee', 14, 2)->default(0);
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->nullOnDelete();
            $table->decimal('supplier_cost', 14, 2)->default(0);
            $table->decimal('selling_price', 14, 2)->default(0);
            $table->decimal('profit_amount', 14, 2)->default(0);
            $table->string('currency', 10)->default('BDT');
            $table->decimal('exchange_rate', 12, 6)->default(1);
            $table->string('status', 40)->default('inquiry')->index();
            $table->unsignedTinyInteger('completion_percent')->default(0);
            $table->dateTime('appointment_date')->nullable();
            $table->dateTime('biometric_date')->nullable();
            $table->date('submission_date')->nullable()->index();
            $table->date('expected_result_date')->nullable()->index();
            $table->string('tracking_number', 100)->nullable()->index();
            $table->string('visa_number', 100)->nullable();
            $table->date('visa_issue_date')->nullable();
            $table->date('visa_expiry_date')->nullable()->index();
            $table->string('visa_copy_path')->nullable();
            $table->boolean('notify_customer_on_change')->default(true);
            $table->string('refund_on_rejection_rule')->nullable();
            $table->foreignId('officer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('invoice_id')->nullable()->constrained('invoices')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('visa_applicants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visa_file_id')->constrained('visa_files')->cascadeOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->string('full_name');
            $table->string('relationship', 50)->default('primary');
            $table->text('passport_number')->nullable();
            $table->string('passport_last4', 8)->nullable();
            $table->date('passport_expiry_date')->nullable();
            $table->date('dob')->nullable();
            $table->string('visa_number', 100)->nullable();
            $table->string('status', 32)->default('pending');
            $table->timestamps();
        });

        Schema::create('visa_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visa_file_id')->constrained('visa_files')->cascadeOnDelete();
            $table->foreignId('checklist_template_id')->nullable()->constrained('visa_checklist_templates')->nullOnDelete();
            $table->string('title');
            $table->boolean('is_mandatory')->default(true);
            $table->string('status', 20)->default('missing')->index(); // missing, received, verified, rejected
            $table->string('disk', 32)->default('private_vault');
            $table->string('file_path')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('visa_status_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visa_file_id')->constrained('visa_files')->cascadeOnDelete();
            $table->string('from_status', 40)->nullable();
            $table->string('to_status', 40);
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('note')->nullable();
            $table->boolean('notified_customer')->default(false);
            $table->timestamp('logged_at')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visa_status_logs');
        Schema::dropIfExists('visa_documents');
        Schema::dropIfExists('visa_applicants');
        Schema::dropIfExists('visa_files');
        Schema::dropIfExists('visa_checklist_templates');
        Schema::dropIfExists('visa_countries');
        Schema::dropIfExists('visa_types');
    }
};
