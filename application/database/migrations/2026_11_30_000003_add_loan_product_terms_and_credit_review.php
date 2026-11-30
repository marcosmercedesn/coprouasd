<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('loan_products', function (Blueprint $table) {
            $table->unsignedInteger('version')->default(1);
            $table->json('required_documents')->nullable();
        });
        Schema::table('loan_applications', function (Blueprint $table) {
            $table->json('product_terms')->nullable();
            $table->foreignId('score_calculation_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('assessed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('assessment')->nullable();
            $table->timestamp('assessed_at')->nullable();
            $table->foreignId('disbursed_by')->nullable()->constrained('users')->nullOnDelete();
        });

        DB::table('loan_applications')->whereIn('status', ['submitted', 'approved'])->orderBy('id')->chunkById(100, function ($applications): void {
            $products = DB::table('loan_products')->whereIn('id', $applications->pluck('loan_product_id'))->get()->keyBy('id');
            $loans = DB::table('loans')->whereIn('loan_application_id', $applications->pluck('id'))->get()->keyBy('loan_application_id');
            foreach ($applications as $application) {
                $product = $products[$application->loan_product_id];
                $loan = $loans->get($application->id);
                DB::table('loan_applications')->where('id', $application->id)->update([
                    'product_terms' => json_encode([
                        'version' => $product->version,
                        'name' => $product->name,
                        'annual_rate' => $loan?->annual_rate ?? $product->annual_rate,
                        'minimum_amount' => $product->minimum_amount,
                        'maximum_amount' => $product->maximum_amount,
                        'minimum_term_months' => $product->minimum_term_months,
                        'maximum_term_months' => $product->maximum_term_months,
                        'required_documents' => [],
                        'captured_on_migration' => true,
                    ], JSON_THROW_ON_ERROR),
                ]);
            }
        });
    }

    public function down(): void
    {
        Schema::table('loan_applications', function (Blueprint $table) {
            $table->dropConstrainedForeignId('score_calculation_id');
            $table->dropConstrainedForeignId('assessed_by');
            $table->dropConstrainedForeignId('disbursed_by');
            $table->dropColumn(['product_terms', 'assessment', 'assessed_at']);
        });
        Schema::table('loan_products', function (Blueprint $table) {
            $table->dropColumn(['version', 'required_documents']);
        });
    }
};
