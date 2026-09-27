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
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();

            // Użytkownik, do którego należy task
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Użytkownik, który utworzył task
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Powiązania CRM - opcjonalne
            $table->foreignId('company_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->foreignId('contact_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->foreignId('deal_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            // Dane taska
            $table->string('title');
            $table->text('description')->nullable();

            $table->string('status')->default('pending');
            $table->string('priority')->default('medium');

            $table->dateTime('due_date')->nullable();
            $table->dateTime('completed_at')->nullable();

            $table->timestamps();

            // Soft Delete
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
