<?php

use App\Models\Message;
use Illuminate\Support\Facades\DB;

it('runs the application on Bangladesh time', function () {
    expect(config('app.timezone'))->toBe('Asia/Dhaka')
        ->and(now()->getOffset())->toBe(6 * 3600)
        ->and(now()->tzName)->toBe('Asia/Dhaka');
});

it('sends dates to the admin panel with the +06:00 offset', function () {
    $message = Message::query()->create(['name' => 'A', 'email' => 'a@example.com', 'subject' => 'Hi', 'message' => 'Hello there!']);

    expect($message->toAdminArray()['createdAt'])->toEndWith('+06:00');
});

it('moves timestamps saved in UTC to Dhaka time without touching new rows', function () {
    $migration = require database_path('migrations/2026_12_09_000001_convert_timestamps_to_dhaka_time.php');

    $oldId = DB::table('messages')->insertGetId(['name' => 'Old', 'email' => 'o@example.com', 'subject' => 'x', 'message' => 'Saved in UTC', 'created_at' => '2026-12-01 04:00:00', 'updated_at' => '2026-12-01 04:30:00']);
    $newId = DB::table('messages')->insertGetId(['name' => 'New', 'email' => 'n@example.com', 'subject' => 'x', 'message' => 'Saved in Dhaka', 'created_at' => now(), 'updated_at' => now()]);
    $newCreatedAt = DB::table('messages')->where('id', $newId)->value('created_at');

    $migration->up();

    expect(DB::table('messages')->where('id', $oldId)->value('created_at'))->toBe('2026-12-01 10:00:00')
        ->and(DB::table('messages')->where('id', $oldId)->value('updated_at'))->toBe('2026-12-01 10:30:00')
        ->and(DB::table('messages')->where('id', $newId)->value('created_at'))->toBe($newCreatedAt);

    $migration->down();

    expect(DB::table('messages')->where('id', $oldId)->value('created_at'))->toBe('2026-12-01 04:00:00');
});
