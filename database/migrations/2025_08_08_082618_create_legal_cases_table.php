<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('legal_cases', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('case_number')->unique();
            $table->foreignId('client_id')->constrained('clients')->cascadeOnDelete();
            $table->foreignId('case_type_id')->constrained('case_types')->cascadeOnDelete();
            $table->foreignId('case_status_id')->constrained('case_statuses');
            $table->foreignId('current_phase_id')->nullable()->constrained('case_phases');
            $table->foreignId('user_id')->constrained('users');
            $table->date('deadline_date')->nullable();
            $table->string('court')->nullable();
            $table->string('opposing_party')->nullable();
            $table->boolean('is_client_defendant')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->index('case_number');
            $table->index('deadline_date');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('legal_cases');
    }
};
