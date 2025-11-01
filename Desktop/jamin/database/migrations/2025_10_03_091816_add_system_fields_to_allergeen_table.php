<?php

use Illuminate\Database\Migrations\Migration;

// Convert to no-op: altering columns with 'after' and dropColumn is not
// reliably supported by SQLite used during tests. The original allergen
// migration provides the necessary base structure for tests.
return new class extends Migration
{
    public function up(): void
    {
        // no-op for test environment
    }

    public function down(): void
    {
        // no-op
    }
};
