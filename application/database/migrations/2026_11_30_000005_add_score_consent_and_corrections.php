<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('people', function (Blueprint $table) {
            $table->timestamp('score_sharing_authorized_at')->nullable();
        });
        Schema::table('score_calculations', function (Blueprint $table) {
            $table->foreignId('cooperative_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('consolidated')->default(false);
            $table->index(['person_id', 'cooperative_id', 'consolidated', 'calculated_at'], 'score_calc_scope_date_index');
        });
        Schema::create('member_correction_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cooperative_id')->constrained();
            $table->foreignId('membership_id')->constrained();
            $table->foreignId('user_id')->constrained();
            $table->foreignId('resolved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('kind');
            $table->text('description');
            $table->string('status')->default('pending');
            $table->text('resolution')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('member_correction_requests');
        Schema::table('score_calculations', function (Blueprint $table) {
            $table->dropIndex('score_calc_scope_date_index');
            $table->dropConstrainedForeignId('cooperative_id');
            $table->dropColumn('consolidated');
        });
        Schema::table('people', function (Blueprint $table) {
            $table->dropColumn('score_sharing_authorized_at');
        });
    }
};
