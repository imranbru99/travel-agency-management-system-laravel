<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tour_packages', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 150)->unique();
            $table->string('title');
            $table->string('title_bn')->nullable();
            $table->foreignId('country_id')->nullable()->constrained('countries')->nullOnDelete();
            $table->string('destination_text');
            $table->string('category', 32)->default('international')->index(); // domestic, international, honeymoon, corporate, group
            $table->unsignedInteger('duration_days')->default(4);
            $table->unsignedInteger('duration_nights')->default(3);
            $table->text('summary')->nullable();
            $table->text('summary_bn')->nullable();
            $table->longText('description')->nullable();
            $table->longText('description_bn')->nullable();
            $table->decimal('price_per_person', 14, 2)->default(0);
            $table->decimal('price_couple', 14, 2)->default(0);
            $table->decimal('price_group_slab', 14, 2)->default(0);
            $table->decimal('price_child', 14, 2)->default(0);
            $table->decimal('cost_per_person', 14, 2)->default(0);
            $table->string('currency', 10)->default('BDT');
            $table->json('inclusions')->nullable();
            $table->json('exclusions')->nullable();
            $table->text('terms')->nullable();
            $table->string('map_embed_url')->nullable();
            $table->string('cover_image')->nullable();
            $table->json('gallery')->nullable();
            $table->decimal('rating_avg', 3, 2)->default(4.90);
            $table->unsignedInteger('reviews_count')->default(12);
            $table->string('status', 32)->default('published')->index();
            $table->boolean('is_featured')->default(false)->index();
            $table->string('seo_title')->nullable();
            $table->text('seo_description')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('tour_itinerary_days', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_package_id')->constrained('tour_packages')->cascadeOnDelete();
            $table->unsignedInteger('day_number');
            $table->string('title');
            $table->string('title_bn')->nullable();
            $table->text('description')->nullable();
            $table->text('description_bn')->nullable();
            $table->string('meals')->nullable();
            $table->string('hotel_name')->nullable();
            $table->text('activities')->nullable();
            $table->timestamps();
        });

        Schema::create('tour_departures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_package_id')->constrained('tour_packages')->cascadeOnDelete();
            $table->date('departure_date')->index();
            $table->date('return_date')->nullable();
            $table->unsignedInteger('total_seats')->default(20);
            $table->unsignedInteger('booked_seats')->default(0);
            $table->decimal('override_price', 14, 2)->nullable();
            $table->string('status', 32)->default('open')->index();
            $table->timestamps();
        });

        Schema::create('tour_bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('booking_code', 32)->unique();
            $table->foreignId('tour_package_id')->constrained('tour_packages')->restrictOnDelete();
            $table->foreignId('tour_departure_id')->nullable()->constrained('tour_departures')->nullOnDelete();
            $table->foreignId('customer_id')->constrained('customers')->restrictOnDelete();
            $table->date('travel_date')->index();
            $table->unsignedInteger('adults_count')->default(2);
            $table->unsignedInteger('children_count')->default(0);
            $table->json('travelers')->nullable();
            $table->json('add_ons')->nullable();
            $table->decimal('base_amount', 14, 2)->default(0);
            $table->decimal('addons_amount', 14, 2)->default(0);
            $table->decimal('discount_amount', 14, 2)->default(0);
            $table->decimal('tax_amount', 14, 2)->default(0);
            $table->decimal('total_amount', 14, 2)->default(0);
            $table->decimal('supplier_cost_hotel', 14, 2)->default(0);
            $table->decimal('supplier_cost_transport', 14, 2)->default(0);
            $table->decimal('supplier_cost_guide', 14, 2)->default(0);
            $table->decimal('supplier_cost_activities', 14, 2)->default(0);
            $table->decimal('total_cost', 14, 2)->default(0);
            $table->decimal('profit_amount', 14, 2)->default(0);
            $table->string('currency', 10)->default('BDT');
            $table->decimal('exchange_rate', 12, 6)->default(1);
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->nullOnDelete();
            $table->foreignId('invoice_id')->nullable()->constrained('invoices')->nullOnDelete();
            $table->string('status', 32)->default('pending_confirmation')->index();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tour_bookings');
        Schema::dropIfExists('tour_departures');
        Schema::dropIfExists('tour_itinerary_days');
        Schema::dropIfExists('tour_packages');
    }
};
