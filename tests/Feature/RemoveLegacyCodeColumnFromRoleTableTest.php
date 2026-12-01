<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

uses(RefreshDatabase::class);

it('removes legacy role code and keeps the active lookup index', function () {
    DB::statement('DROP INDEX role_idx_lookup');

    Schema::table('role', function ($table) {
        $table->string('code', 50)->nullable();
        $table->unique('code', 'role_code_unique');
        $table->index(['code', 'is_active'], 'role_idx_lookup');
    });

    $migration = require database_path('migrations/2026_12_01_181153_remove_legacy_code_column_from_role_table.php');
    $migration->up();

    $lookupIndex = DB::selectOne(
        "SELECT sql FROM sqlite_master WHERE type = 'index' AND name = ?",
        ['role_idx_lookup'],
    );

    expect(Schema::hasColumn('role', 'code'))->toBeFalse()
        ->and($lookupIndex)->not->toBeNull()
        ->and($lookupIndex->sql)->toContain('is_active')
        ->and($lookupIndex->sql)->not->toContain('code');
});
