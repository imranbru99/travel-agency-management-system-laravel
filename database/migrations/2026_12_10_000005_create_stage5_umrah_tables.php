<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('umrah_packages', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 150)->unique();
            $table->string('name');
            $table->string('name_bn')->nullable();
            $table->string('season', 100)->nullable()->index();
            $table->unsignedInteger('duration_days')->default(14);
            $table->unsignedInteger('makkah_nights')->default(7);
            $table->unsignedInteger('madinah_nights')->default(6);
            $table->string('makkah_hotel')->nullable();
            $table->string('makkah_hotel_distance')->nullable();
            $table->unsignedTinyInteger('makkah_hotel_stars')->default(5);
            $table->string('madinah_hotel')->nullable();
            $table->string('madinah_hotel_distance')->nullable();
            $table->unsignedTinyInteger('madinah_hotel_stars')->default(5);
            $table->text('flight_info')->nullable();
            $table->text('transport_info')->nullable();
            $table->text('ziyarat_info')->nullable();
            $table->string('meal_plan')->nullable();
            $table->json('inclusions')->nullable();
            $table->json('exclusions')->nullable();
            $table->json('itinerary')->nullable();
            $table->json('faqs')->nullable();
            $table->decimal('price_quad', 14, 2)->default(0);
            $table->decimal('price_triple', 14, 2)->default(0);
            $table->decimal('price_double', 14, 2)->default(0);
            $table->decimal('price_single', 14, 2)->default(0);
            $table->decimal('price_child', 14, 2)->default(0);
            $table->decimal('price_infant', 14, 2)->default(0);
            $table->decimal('sar_cost_reference', 14, 2)->default(0);
            $table->decimal('cost_per_pax', 14, 2)->default(0);
            $table->unsignedInteger('seat_quota')->default(40);
            $table->date('cutoff_date')->nullable();
            $table->string('cover_image')->nullable();
            $table->json('gallery')->nullable();
            $table->string('status', 32)->default('published')->index();
            $table->boolean('is_featured')->default(false)->index();
            $table->string('seo_title')->nullable();
            $table->text('seo_description')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('umrah_groups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->foreignId('umrah_package_id')->constrained('umrah_packages')->restrictOnDelete();
            $table->string('group_code', 32)->unique();
            $table->string('name');
            $table->date('departure_date')->index();
            $table->date('return_date');
            $table->string('guide_name')->nullable();
            $table->string('guide_phone', 32)->nullable();
            $table->unsignedInteger('seat_count')->default(40);
            $table->string('visa_batch_status', 32)->default('pending');
            $table->text('flight_pnr_text')->nullable();
            $table->string('makkah_hotel_confirmation')->nullable();
            $table->string('madinah_hotel_confirmation')->nullable();
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->nullOnDelete();
            $table->decimal('total_supplier_cost', 14, 2)->default(0);
            $table->string('status', 32)->default('open')->index();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('umrah_rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('umrah_group_id')->constrained('umrah_groups')->cascadeOnDelete();
            $table->string('city', 20)->default('makkah'); // makkah, madinah
            $table->string('room_number', 32);
            $table->string('sharing_type', 20)->default('quad'); // quad, triple, double, single
            $table->unsignedTinyInteger('capacity')->default(4);
            $table->string('gender_rule', 20)->default('family'); // family, male, female
            $table->string('hotel_name')->nullable();
            $table->string('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('umrah_passengers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->foreignId('umrah_group_id')->constrained('umrah_groups')->cascadeOnDelete();
            $table->foreignId('customer_id')->constrained('customers')->restrictOnDelete();
            $table->string('passenger_code', 32)->unique();
            $table->string('sharing_type', 20)->default('quad');
            $table->string('mahram_name')->nullable();
            $table->string('mahram_relationship', 50)->nullable();
            $table->string('gender', 20)->default('male');
            $table->text('passport_number')->nullable();
            $table->string('passport_last4', 8)->nullable();
            $table->date('passport_expiry_date')->nullable();
            $table->text('vaccine_notes')->nullable();
            $table->string('photo')->nullable();
            $table->string('visa_status', 32)->default('pending');
            $table->string('ticket_status', 32)->default('pending');
            $table->foreignId('makkah_room_id')->nullable()->constrained('umrah_rooms')->nullOnDelete();
            $table->foreignId('madinah_room_id')->nullable()->constrained('umrah_rooms')->nullOnDelete();
            $table->string('bus_seat_no', 20)->nullable();
            $table->boolean('kit_issued')->default(false);
            $table->boolean('doc_passport_collected')->default(false);
            $table->boolean('doc_photos_collected')->default(false);
            $table->boolean('doc_vaccine_collected')->default(false);
            $table->boolean('doc_visa_copy')->default(false);
            $table->boolean('doc_ticket_copy')->default(false);
            $table->unsignedTinyInteger('doc_completion_percent')->default(0);
            $table->decimal('package_price', 14, 2)->default(0);
            $table->decimal('discount_amount', 14, 2)->default(0);
            $table->decimal('net_price', 14, 2)->default(0);
            $table->decimal('paid_amount', 14, 2)->default(0);
            $table->decimal('due_amount', 14, 2)->default(0);
            $table->decimal('cost_price', 14, 2)->default(0);
            $table->foreignId('invoice_id')->nullable()->constrained('invoices')->nullOnDelete();
            $table->string('status', 32)->default('registered')->index();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('umrah_installments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('umrah_passenger_id')->constrained('umrah_passengers')->cascadeOnDelete();
            $table->unsignedTinyInteger('installment_no')->default(1);
            $table->string('title');
            $table->date('due_date')->index();
            $table->decimal('amount', 14, 2);
            $table->decimal('paid_amount', 14, 2)->default(0);
            $table->string('status', 20)->default('pending')->index();
            $table->timestamp('paid_at')->nullable();
            $table->foreignId('receipt_id')->nullable()->constrained('receipts')->nullOnDelete();
            $table->string('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('umrah_installments');
        Schema::dropIfExists('umrah_passengers');
        Schema::dropIfExists('umrah_rooms');
        Schema::dropIfExists('umrah_groups');
        Schema::dropIfExists('umrah_packages');
    }
};
