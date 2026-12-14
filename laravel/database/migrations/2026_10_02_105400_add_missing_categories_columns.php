<?php

/**
 * Categories columns already exist in the base schema (080216).
 * This migration is kept as a no-op placeholder so the resolved timestamp
 * ordering stays in sync with the live DB when it is reachable.
 */
return new class extends \Illuminate\Database\Migrations\Migration
{
    public function up(): void {}
    public function down(): void {}
};
