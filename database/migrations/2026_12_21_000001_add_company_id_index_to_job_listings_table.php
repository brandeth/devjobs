<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Postgres doesn't index foreign keys on its own, and constrained() doesn't add one,
     * so job_listings.company_id had none. The home page's company checks (search by
     * company name, hiding demo accounts' jobs), the dashboard's "your jobs" list and
     * the cascade when a company is deleted all look jobs up by it. Including posted_at
     * also covers the dashboard's newest-first order.
     */
    public function up(): void
    {
        Schema::table('job_listings', function (Blueprint $table) {
            $table->index(['company_id', 'posted_at']);
        });
    }

    public function down(): void
    {
        Schema::table('job_listings', function (Blueprint $table) {
            $table->dropIndex(['company_id', 'posted_at']);
        });
    }
};
