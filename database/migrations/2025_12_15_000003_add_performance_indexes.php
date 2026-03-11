<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Add indexes for frequently queried columns to improve performance.
     */
    public function up(): void
    {
        // Helper to check if index exists
        $indexExists = function (string $table, string $indexName): bool {
            $database = config('database.connections.mysql.database');
            $result = DB::select("
                SELECT COUNT(*) as count 
                FROM information_schema.statistics 
                WHERE table_schema = ? 
                AND table_name = ? 
                AND index_name = ?
            ", [$database, $table, $indexName]);
            return $result[0]->count > 0;
        };

        // Tickets table indexes
        Schema::table('tickets', function (Blueprint $table) use ($indexExists) {
            if (!$indexExists('tickets', 'tickets_status_index')) {
                $table->index('status');
            }
            if (!$indexExists('tickets', 'tickets_user_id_index')) {
                $table->index('user_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $indexExists = function (string $table, string $indexName): bool {
            $database = config('database.connections.mysql.database');
            $result = DB::select("
                SELECT COUNT(*) as count 
                FROM information_schema.statistics 
                WHERE table_schema = ? 
                AND table_name = ? 
                AND index_name = ?
            ", [$database, $table, $indexName]);
            return $result[0]->count > 0;
        };

        Schema::table('tickets', function (Blueprint $table) use ($indexExists) {
            if ($indexExists('tickets', 'tickets_status_index')) {
                $table->dropIndex(['status']);
            }
            if ($indexExists('tickets', 'tickets_user_id_index')) {
                $table->dropIndex(['user_id']);
            }
        });
    }
};
