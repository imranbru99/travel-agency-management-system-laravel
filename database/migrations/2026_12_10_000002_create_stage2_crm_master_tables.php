<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('countries', function (Blueprint $table) {
            $table->id();
            $table->string('code', 3)->unique();
            $table->string('name');
            $table->string('name_bn')->nullable();
            $table->string('region', 64)->nullable();
            $table->string('currency_code', 10)->default('USD');
            $table->string('flag_emoji', 16)->nullable();
            $table->boolean('is_visa_destination')->default(false)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('cities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('country_id')->constrained('countries')->cascadeOnDelete();
            $table->string('name');
            $table->string('name_bn')->nullable();
            $table->boolean('is_popular')->default(false)->index();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('airlines', function (Blueprint $table) {
            $table->id();
            $table->string('iata_code', 10)->unique();
            $table->string('name');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('customer_code', 32)->unique();
            $table->string('type', 20)->default('individual')->index();
            $table->string('company_name')->nullable();
            $table->string('name');
            $table->string('name_bn')->nullable();
            $table->string('phone', 32)->index();
            $table->string('whatsapp', 32)->nullable();
            $table->string('email')->nullable()->index();
            $table->text('address')->nullable();
            $table->string('city', 100)->nullable();
            $table->text('nid_number')->nullable();
            $table->string('nid_hash', 64)->nullable()->index();
            $table->text('passport_number')->nullable();
            $table->string('passport_hash', 64)->nullable()->index();
            $table->string('passport_last4', 8)->nullable()->index();
            $table->date('passport_issue_date')->nullable();
            $table->date('passport_expiry_date')->nullable()->index();
            $table->string('passport_issue_place', 100)->nullable();
            $table->date('dob')->nullable();
            $table->string('gender', 20)->nullable();
            $table->string('emergency_contact_name')->nullable();
            $table->string('emergency_contact_phone', 32)->nullable();
            $table->string('photo')->nullable();
            $table->string('source', 50)->nullable();
            $table->json('tags')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('gdpr_deletion_requested_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('customer_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
            $table->string('type', 50)->index();
            $table->string('title');
            $table->string('disk', 32)->default('private_vault');
            $table->string('file_path');
            $table->string('original_filename')->nullable();
            $table->string('mime_type', 100)->nullable();
            $table->unsignedBigInteger('file_size')->default(0);
            $table->date('expiry_date')->nullable()->index();
            $table->boolean('is_verified')->default(false);
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('family_links', function (Blueprint $table) {
            $table->id();
            $table->foreignId('head_customer_id')->constrained('customers')->cascadeOnDelete();
            $table->foreignId('member_customer_id')->constrained('customers')->cascadeOnDelete();
            $table->string('relationship', 50);
            $table->string('notes')->nullable();
            $table->timestamps();
            $table->unique(['head_customer_id', 'member_customer_id']);
        });

        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('lead_code', 32)->unique();
            $table->string('name');
            $table->string('phone', 32)->index();
            $table->string('whatsapp', 32)->nullable();
            $table->string('email')->nullable();
            $table->string('source', 32)->default('walk_in')->index();
            $table->string('interested_service', 32)->default('visa')->index();
            $table->string('destination', 150)->nullable();
            $table->decimal('budget', 14, 2)->nullable();
            $table->string('currency', 10)->default('BDT');
            $table->date('travel_date')->nullable();
            $table->unsignedInteger('travelers_count')->default(1);
            $table->string('status', 32)->default('new')->index();
            $table->string('lost_reason')->nullable();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('converted_customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->json('meta')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('lead_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained('leads')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('channel', 32)->default('call');
            $table->string('summary');
            $table->text('details')->nullable();
            $table->timestamp('activity_at')->useCurrent();
            $table->timestamps();
        });

        Schema::create('follow_ups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->foreignId('lead_id')->nullable()->constrained('leads')->cascadeOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained('customers')->cascadeOnDelete();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->string('channel', 32)->default('call');
            $table->string('subject');
            $table->timestamp('due_at')->index();
            $table->timestamp('completed_at')->nullable();
            $table->string('status', 32)->default('pending')->index();
            $table->text('outcome_notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('quotations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('quote_number', 32)->unique();
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->foreignId('lead_id')->nullable()->constrained('leads')->nullOnDelete();
            $table->string('title');
            $table->date('quote_date');
            $table->date('valid_until')->nullable();
            $table->string('currency', 10)->default('BDT');
            $table->decimal('exchange_rate', 12, 6)->default(1);
            $table->decimal('subtotal', 14, 2)->default(0);
            $table->decimal('discount_amount', 14, 2)->default(0);
            $table->decimal('tax_amount', 14, 2)->default(0);
            $table->decimal('total_amount', 14, 2)->default(0);
            $table->string('status', 32)->default('draft')->index();
            $table->text('terms')->nullable();
            $table->text('notes')->nullable();
            $table->string('share_token', 64)->unique();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('quotation_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quotation_id')->constrained('quotations')->cascadeOnDelete();
            $table->string('service_type', 32)->default('other');
            $table->string('description');
            $table->decimal('quantity', 10, 2)->default(1);
            $table->decimal('unit_price', 14, 2)->default(0);
            $table->decimal('cost_price', 14, 2)->default(0);
            $table->decimal('total_price', 14, 2)->default(0);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quotation_items');
        Schema::dropIfExists('quotations');
        Schema::dropIfExists('follow_ups');
        Schema::dropIfExists('lead_activities');
        Schema::dropIfExists('leads');
        Schema::dropIfExists('family_links');
        Schema::dropIfExists('customer_documents');
        Schema::dropIfExists('customers');
        Schema::dropIfExists('airlines');
        Schema::dropIfExists('cities');
        Schema::dropIfExists('countries');
    }
};
