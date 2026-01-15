<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Для MySQL
        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE products ADD FULLTEXT fulltext_index (name, description)');
        }
        
        // Для PostgreSQL
        if (DB::connection()->getDriverName() === 'pgsql') {
            DB::statement('CREATE INDEX products_search_idx ON products USING GIN (to_tsvector(\'english\', name || \' \' || COALESCE(description, \'\')))');
        }
    }

    public function down(): void
    {
        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE products DROP INDEX fulltext_index');
        }
        
        if (DB::connection()->getDriverName() === 'pgsql') {
            DB::statement('DROP INDEX IF EXISTS products_search_idx');
        }
    }
};