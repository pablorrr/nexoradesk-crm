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
        Schema::create('activities', function (Blueprint $table) {
            $table->id();

            // User who performed the activity
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Polymorphic relation to CRM record
            $table->string('subject_type');
            $table->unsignedBigInteger('subject_id');

            // Activity type, e.g. created, updated, deleted, restored
            $table->string('action');

            // Human-readable activity description
            $table->text('description')->nullable();

            // Values before and after the change
            $table->text('old_value')->nullable();
            $table->text('new_value')->nullable();

            $table->timestamps();

            // Indexes for fast timeline queries
            $table->index(['subject_type', 'subject_id']);
            $table->index('user_id');
            $table->index('action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
