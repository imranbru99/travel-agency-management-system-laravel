<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('branches', function (Blueprint $table) {
            $table->id();
            $table->string('code', 32)->unique();
            $table->string('name');
            $table->string('name_bn')->nullable();
            $table->string('address')->nullable();
            $table->string('address_bn')->nullable();
            $table->string('phone', 50)->nullable();
            $table->string('email')->nullable();
            $table->boolean('is_default')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('branch_id')->nullable()->after('id')->constrained('branches')->nullOnDelete();
            $table->string('phone', 50)->nullable()->after('email');
            $table->string('avatar')->nullable()->after('phone');
            $table->string('locale', 10)->default('en')->after('avatar');
            $table->boolean('is_active')->default(true)->after('locale');
            $table->decimal('discount_limit_percent', 5, 2)->default(5.00)->after('is_active');
            $table->decimal('commission_rate', 5, 2)->default(0.00)->after('discount_limit_percent');
            $table->text('two_factor_secret')->nullable()->after('password');
            $table->timestamp('two_factor_confirmed_at')->nullable()->after('two_factor_secret');
            $table->boolean('force_password_reset')->default(false)->after('two_factor_confirmed_at');
            $table->timestamp('last_login_at')->nullable()->after('force_password_reset');
            $table->string('last_login_ip', 45)->nullable()->after('last_login_at');
            $table->softDeletes();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('group', 64)->default('general')->index();
            $table->string('key', 128)->unique();
            $table->longText('value')->nullable();
            $table->string('type', 32)->default('string');
            $table->boolean('is_public')->default(false)->index();
            $table->timestamps();
        });

        if (! Schema::hasTable('notifications')) {
            Schema::create('notifications', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->string('type');
                $table->morphs('notifiable');
                $table->text('data');
                $table->timestamp('read_at')->nullable();
                $table->timestamps();
            });
        }

        Schema::create('login_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('email')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->boolean('successful')->default(true)->index();
            $table->timestamp('logged_in_at')->useCurrent();
            $table->timestamps();
        });

        Schema::create('approval_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('action_type', 64)->index();
            $table->nullableMorphs('approvable');
            $table->foreignId('requested_by')->constrained('users')->cascadeOnDelete();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 32)->default('pending')->index();
            $table->decimal('amount', 14, 2)->default(0);
            $table->string('currency', 10)->default('BDT');
            $table->text('reason');
            $table->text('review_note')->nullable();
            $table->json('payload')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('document_access_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('document_type', 100)->index();
            $table->unsignedBigInteger('document_id')->nullable()->index();
            $table->string('disk', 50)->default('private_vault');
            $table->string('path');
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamp('accessed_at')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('document_access_logs');
        Schema::dropIfExists('approval_requests');
        Schema::dropIfExists('login_histories');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('settings');

        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('branch_id');
            $table->dropColumn([
                'phone', 'avatar', 'locale', 'is_active',
                'discount_limit_percent', 'commission_rate',
                'two_factor_secret', 'two_factor_confirmed_at',
                'force_password_reset', 'last_login_at', 'last_login_ip',
                'deleted_at',
            ]);
        });

        Schema::dropIfExists('branches');
    }
};
