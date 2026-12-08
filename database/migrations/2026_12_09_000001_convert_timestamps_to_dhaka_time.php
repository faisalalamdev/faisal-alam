<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Timestamp columns per table. The first column decides whether a row was saved in UTC.
     *
     * @var array<string, list<string>>
     */
    private const COLUMNS = [
        'admins' => ['created_at', 'updated_at', 'email_verified_at'],
        'projects' => ['created_at', 'updated_at'],
        'posts' => ['created_at', 'updated_at', 'published_at'],
        'services' => ['created_at', 'updated_at'],
        'skills' => ['created_at', 'updated_at'],
        'experiences' => ['created_at', 'updated_at'],
        'messages' => ['created_at', 'updated_at'],
        'settings' => ['created_at', 'updated_at'],
        'analytics_visits' => ['started_at', 'last_seen_at'],
        'analytics_page_views' => ['created_at'],
    ];

    /**
     * The app used to store times in UTC; it now runs on Asia/Dhaka (UTC+6, no daylight saving).
     * Move stored UTC values forward six hours so existing records show the correct Bangladesh time.
     *
     * Only rows whose reference time is at least six hours old can have been written in UTC
     * (a UTC value is always six hours behind Dhaka's wall clock), so rows created by this same
     * deploy — for example on a fresh install — are left untouched.
     */
    public function up(): void
    {
        $this->shift(6, now()->subHours(6));
    }

    /**
     * Move the values back to UTC.
     */
    public function down(): void
    {
        $this->shift(-6);
    }

    private function shift(int $hours, mixed $savedBefore = null): void
    {
        foreach (self::COLUMNS as $table => $columns) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            $columns = array_values(array_filter($columns, fn (string $column) => Schema::hasColumn($table, $column)));

            if ($columns === []) {
                continue;
            }

            $query = DB::table($table)->whereNotNull($columns[0]);

            if ($savedBefore !== null) {
                $query->where($columns[0], '<=', $savedBefore);
            }

            $query->update(collect($columns)->mapWithKeys(fn (string $column) => [$column => DB::raw($this->addHours($column, $hours))])->all());
        }
    }

    /**
     * SQL that adds hours to a timestamp column (NULL stays NULL).
     */
    private function addHours(string $column, int $hours): string
    {
        $grammar = DB::connection()->getQueryGrammar();
        $wrapped = $grammar->wrap($column);

        return match (DB::connection()->getDriverName()) {
            'sqlite' => "datetime({$wrapped}, '".sprintf('%+d', $hours)." hours')",
            'pgsql' => "{$wrapped} + interval '{$hours} hours'",
            'sqlsrv' => "DATEADD(hour, {$hours}, {$wrapped})",
            default => "DATE_ADD({$wrapped}, INTERVAL {$hours} HOUR)",
        };
    }
};
