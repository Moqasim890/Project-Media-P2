<?php

use Illuminate\Database\Migrations\Migration;

// This is a duplicate/minimal migration that would create the 'leverancier' table.
// The project has a richer migration (2025_10_03_091646_create_leverancier_table.php).
// Keep this file as a no-op so that running migrations in tests does not attempt
// to create the same table twice.
return new class extends Migration
{
    public function up(): void
    {
        // no-op duplicate migration placeholder
    }

    public function down(): void
    {
        // no-op
    }
};
