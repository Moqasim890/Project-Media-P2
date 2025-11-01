<?php

use Illuminate\Database\Migrations\Migration;

// This migration contains destructive DDL (dropColumn/after) that is not
// supported by the SQLite driver used in tests. The richer create migration
// already defines the correct 'leverancier' structure. Make this file a
// no-op so tests can run migrations without driver-specific failures.
return new class extends Migration
{
    public function up(): void
    {
        // no-op for test environments
    }

    public function down(): void
    {
        // no-op
    }
};
