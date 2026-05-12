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
        Schema::create('resume_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                  ->constrained()
                  ->onDelete('cascade');
            // Input
            $table->string('job_title')->nullable();
            $table->text('job_description');
            $table->string('resume_filename');
            $table->text('resume_text'); // extracted PDF text

            // AI output (stored as JSON) - full structured result 
            $table->json('analysis')->nullable();

            $table->smallInteger('overall_score')->nullable(); // 0-100
            $table->string('status')->default('pending');
            $table->text('error_message')->nullable();

            // Token tracking
            $table->integer('tokens_used')
                  ->default(0)
                  ->check('tokens_used >= 0');

            $table->timestamps();

            $table->index(['user_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resume_reviews');
    }
};
