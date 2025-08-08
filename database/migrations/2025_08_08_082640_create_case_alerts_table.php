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
        Schema::create('case_alerts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->timestamp('alert_date');
            $table->boolean('is_read')->default(false);
            $table->foreignId('case_id')->constrained('legal_cases')->cascadeOnDelete();
            $table->enum('type', ['deadline', 'reminder', 'notification']);
            $table->enum('priority', ['low', 'medium', 'high']);
            $table->timestamps();

            $table->index('case_id');
            $table->index('alert_date');
            $table->index('is_read');
            $table->index('type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('case_alerts');
    }
};
