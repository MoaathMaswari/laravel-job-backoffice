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
        Schema::create('applications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->enum('status', ['Pending', 'Accepted', 'Rejected'])->default('Pending');
            $table->float('ai_score',2)->default(0);
            $table->mediumText('ai_feedback')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreignUuid('user_id')->references('id')->on('users')->restrictOnDelete();
            $table->foreignUuid('job_id')->references('id')->on('jobs')->restrictOnDelete();
            $table->foreignUuid('resume_id')->references('id')->on('resumes')->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
