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
        Schema::create('jobs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('title');
            $table->mediumText('description');
            $table->string('location');
            $table->string('salary');
            $table->enum('type',['Full-time', 'Part-time', 'Remote'])->default('Full-time');
            $table->timestamps();
            $table->softDeletes();

            $table->foreignUuid('category_id')->references('id')->on('job_categories')->restrictOnDelete();
            $table->foreignUuid('company_id')->references('id')->on('companies')->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jobs');
    }
};
