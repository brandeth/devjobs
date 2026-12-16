<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * Named job_listings because Laravel's queue already uses the `jobs` table.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('job_listings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('location');
            // App\Enums\Contract: full_time, part_time or freelance.
            $table->string('contract', 20);
            $table->timestamp('posted_at')->index();
            $table->string('apply_url');
            $table->text('description');
            // {"content": "...", "items": ["...", ...]}
            $table->json('requirements');
            $table->json('role');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_listings');
    }
};
