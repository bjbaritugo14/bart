<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class SupabaseService
{
    protected string $url;
    protected string $key;

    public function __construct()
    {
        $this->url = rtrim(config('supabase.url'), '/');
        $this->key = config('supabase.key');
    }

    /**
     * Query Supabase via the REST API (PostgREST).
     */
    public function query(string $table, array $params = []): array
    {
        $response = Http::withHeaders([
            'apikey' => $this->key,
            'Authorization' => 'Bearer ' . $this->key,
            'Content-Type' => 'application/json',
            'Prefer' => 'return=representation',
        ])->get("{$this->url}/rest/v1/{$table}", $params);

        if ($response->failed()) {
            throw new \RuntimeException(
                "Supabase API error: {$response->status()} - {$response->body()}"
            );
        }

        return $response->json();
    }

    /**
     * Get row count for a table via REST API.
     */
    public function count(string $table): int
    {
        $response = Http::withHeaders([
            'apikey' => $this->key,
            'Authorization' => 'Bearer ' . $this->key,
            'Content-Type' => 'application/json',
            'Prefer' => 'count=exact',
            'Range-Unit' => 'items',
            'Range' => '0-0',
        ])->head("{$this->url}/rest/v1/{$table}", [
            'select' => '*',
        ]);

        $contentRange = $response->header('Content-Range');
        if ($contentRange && preg_match('/\/(\d+)$/', $contentRange, $matches)) {
            return (int) $matches[1];
        }

        return 0;
    }

    /**
     * List all tables in the public schema via direct DB connection.
     */
    public function getTables(): array
    {
        return DB::connection('supabase')
            ->select("
                SELECT table_name
                FROM information_schema.tables
                WHERE table_schema = 'public'
                AND table_type = 'BASE TABLE'
                ORDER BY table_name
            ");
    }

    /**
     * Get columns for a specific table.
     */
    public function getColumns(string $table): array
    {
        return DB::connection('supabase')
            ->select("
                SELECT column_name, data_type, is_nullable, column_default
                FROM information_schema.columns
                WHERE table_schema = 'public'
                AND table_name = ?
                ORDER BY ordinal_position
            ", [$table]);
    }

    /**
     * Get paginated rows from a table via direct DB connection.
     */
    public function getRows(string $table, int $perPage = 25, int $page = 1): array
    {
        $offset = ($page - 1) * $perPage;

        $total = DB::connection('supabase')
            ->table($table)
            ->count();

        $rows = DB::connection('supabase')
            ->table($table)
            ->offset($offset)
            ->limit($perPage)
            ->get();

        return [
            'data' => $rows,
            'total' => $total,
            'per_page' => $perPage,
            'current_page' => $page,
            'last_page' => (int) ceil($total / $perPage),
        ];
    }
}
