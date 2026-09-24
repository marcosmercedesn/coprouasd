<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cooperatives', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('registration_number')->nullable();
            $table->string('status')->default('active');
            $table->json('settings')->nullable();
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('cooperative_id')->nullable()->after('id')->constrained()->nullOnDelete();
            $table->string('role')->default('member')->after('password');
            $table->string('theme')->nullable()->after('role');
            $table->boolean('active')->default(true)->after('theme');
        });

        Schema::create('people', function (Blueprint $table) {
            $table->id();
            $table->string('document_type')->default('cedula');
            $table->string('document_number')->unique();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->date('birth_date')->nullable();
            $table->string('address')->nullable();
            $table->decimal('monthly_income', 14, 2)->default(0);
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('person_id')->nullable()->after('cooperative_id')->constrained()->nullOnDelete();
        });

        Schema::create('memberships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cooperative_id')->constrained()->cascadeOnDelete();
            $table->foreignId('person_id')->constrained()->cascadeOnDelete();
            $table->string('member_number');
            $table->string('status')->default('pending');
            $table->date('joined_at')->nullable();
            $table->text('decision_reason')->nullable();
            $table->timestamps();
            $table->unique(['cooperative_id', 'person_id']);
            $table->unique(['cooperative_id', 'member_number']);
        });

        Schema::create('savings_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cooperative_id')->constrained()->cascadeOnDelete();
            $table->foreignId('membership_id')->constrained()->cascadeOnDelete();
            $table->string('account_number');
            $table->string('product_name')->default('Ahorro ordinario');
            $table->string('currency', 3)->default('DOP');
            $table->decimal('balance', 14, 2)->default(0);
            $table->string('status')->default('active');
            $table->timestamps();
            $table->unique(['cooperative_id', 'account_number']);
        });

        Schema::create('savings_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cooperative_id')->constrained()->cascadeOnDelete();
            $table->foreignId('savings_account_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained();
            $table->foreignId('reversal_of_id')->nullable()->constrained('savings_transactions')->nullOnDelete();
            $table->uuid('reference')->unique();
            $table->string('type');
            $table->decimal('amount', 14, 2);
            $table->decimal('balance_after', 14, 2);
            $table->text('description')->nullable();
            $table->timestamp('effective_at');
            $table->timestamps();
        });

        Schema::create('loan_products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cooperative_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->decimal('annual_rate', 7, 4);
            $table->decimal('late_rate', 7, 4)->default(0);
            $table->decimal('minimum_amount', 14, 2);
            $table->decimal('maximum_amount', 14, 2);
            $table->unsignedSmallInteger('minimum_term_months')->default(3);
            $table->unsignedSmallInteger('maximum_term_months')->default(60);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('loan_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cooperative_id')->constrained()->cascadeOnDelete();
            $table->foreignId('membership_id')->constrained()->cascadeOnDelete();
            $table->foreignId('loan_product_id')->constrained();
            $table->foreignId('decided_by')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('amount', 14, 2);
            $table->unsignedSmallInteger('term_months');
            $table->text('purpose');
            $table->string('status')->default('submitted');
            $table->unsignedSmallInteger('score_snapshot')->nullable();
            $table->text('recommendation')->nullable();
            $table->text('decision_reason')->nullable();
            $table->timestamp('decided_at')->nullable();
            $table->timestamps();
        });

        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cooperative_id')->constrained()->cascadeOnDelete();
            $table->foreignId('loan_application_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('loan_number');
            $table->decimal('principal', 14, 2);
            $table->decimal('annual_rate', 7, 4);
            $table->decimal('outstanding_balance', 14, 2);
            $table->string('status')->default('active');
            $table->date('disbursed_at');
            $table->timestamps();
            $table->unique(['cooperative_id', 'loan_number']);
        });

        Schema::create('installments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cooperative_id')->constrained()->cascadeOnDelete();
            $table->foreignId('loan_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('number');
            $table->date('due_date');
            $table->decimal('principal_due', 14, 2);
            $table->decimal('interest_due', 14, 2);
            $table->decimal('amount_paid', 14, 2)->default(0);
            $table->string('status')->default('pending');
            $table->timestamps();
            $table->unique(['loan_id', 'number']);
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cooperative_id')->constrained()->cascadeOnDelete();
            $table->foreignId('loan_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained();
            $table->uuid('reference')->unique();
            $table->decimal('amount', 14, 2);
            $table->decimal('principal_applied', 14, 2);
            $table->decimal('interest_applied', 14, 2);
            $table->timestamp('paid_at');
            $table->timestamps();
        });

        Schema::create('score_versions', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('version')->unique();
            $table->json('weights');
            $table->json('thresholds');
            $table->boolean('active')->default(false);
            $table->timestamp('effective_at');
            $table->timestamps();
        });

        Schema::create('score_calculations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('person_id')->constrained()->cascadeOnDelete();
            $table->foreignId('score_version_id')->constrained();
            $table->unsignedSmallInteger('score')->nullable();
            $table->string('category');
            $table->decimal('confidence', 5, 2);
            $table->json('factors');
            $table->json('input_snapshot');
            $table->timestamp('calculated_at');
            $table->timestamps();
        });

        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cooperative_id')->constrained()->cascadeOnDelete();
            $table->foreignId('membership_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('loan_application_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('uploaded_by')->constrained('users');
            $table->string('type');
            $table->string('name');
            $table->string('path');
            $table->string('mime_type');
            $table->unsignedBigInteger('size');
            $table->timestamps();
        });

        Schema::create('audit_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cooperative_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action');
            $table->string('auditable_type');
            $table->unsignedBigInteger('auditable_id')->nullable();
            $table->string('result')->default('success');
            $table->string('purpose')->nullable();
            $table->json('metadata')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
            $table->index(['cooperative_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_events');
        Schema::dropIfExists('documents');
        Schema::dropIfExists('score_calculations');
        Schema::dropIfExists('score_versions');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('installments');
        Schema::dropIfExists('loans');
        Schema::dropIfExists('loan_applications');
        Schema::dropIfExists('loan_products');
        Schema::dropIfExists('savings_transactions');
        Schema::dropIfExists('savings_accounts');
        Schema::dropIfExists('memberships');
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('person_id');
        });
        Schema::dropIfExists('people');
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('cooperative_id');
            $table->dropColumn(['role', 'theme', 'active']);
        });
        Schema::dropIfExists('cooperatives');
    }
};
