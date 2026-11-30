<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->uuid('submission_key')->nullable();
            $table->json('before_payment')->nullable();
            $table->unique(['loan_id', 'submission_key']);
        });
        Schema::table('savings_transactions', function (Blueprint $table) {
            $table->uuid('submission_key')->nullable();
            $table->unique(['savings_account_id', 'submission_key']);
        });
        Schema::create('loan_payment_reversals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cooperative_id')->constrained();
            $table->foreignId('payment_id')->unique()->constrained();
            $table->foreignId('user_id')->constrained();
            $table->uuid('reference')->unique();
            $table->text('reason');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_payment_reversals');
        Schema::table('payments', function (Blueprint $table) {
            $table->dropUnique(['loan_id', 'submission_key']);
            $table->dropColumn(['submission_key', 'before_payment']);
        });
        Schema::table('savings_transactions', function (Blueprint $table) {
            $table->dropUnique(['savings_account_id', 'submission_key']);
            $table->dropColumn('submission_key');
        });
    }
};
