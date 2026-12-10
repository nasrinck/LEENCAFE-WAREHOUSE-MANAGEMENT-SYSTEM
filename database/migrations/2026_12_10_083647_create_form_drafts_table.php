<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('form_drafts', function (Blueprint $table) {
            $table->id();

            // The user who owns this draft
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Identifies the form, such as stock-in or stock-out
            $table->string('form_key');

            // Stores the entered form data
            $table->json('draft_data');

            $table->timestamps();

            // One draft per user for each form
            $table->unique(['user_id', 'form_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('form_drafts');
    }
};