<?php

use App\Models\Cache;
use App\Models\CacheLock;
use App\Models\FailedJob;
use App\Models\Job;
use App\Models\JobBatch;
use App\Models\PasswordResetToken;
use App\Models\PersonalAccessToken;
use App\Models\User;
use App\Models\UserSession;
use App\Modules\Admin\Application\UseCases\TempleMenu\CreateTempleMenuUseCase;
use App\Modules\Admin\Application\UseCases\UserSession\CreateUserSessionUseCase;
use App\Modules\Admin\Application\UseCases\UserSession\UpdateUserSessionUseCase;
use App\Modules\Admin\Infrastructure\Jobs\LogActivityJob;
use App\Modules\Admin\Presentation\ViewModels\TempleMenu\TempleMenuViewModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

test('PasswordResetToken model creates, updates without updated_at error, and provides helper scopes', function () {
    $user = User::factory()->create(['email' => 'monk@chualongkhanh.com']);

    $token = PasswordResetToken::create([
        'email' => $user->email,
        'token' => Str::random(64),
        'expires_at' => now()->addMinutes(60),
    ]);

    expect($token->id)->toBeGreaterThan(0);
    expect($token->isValid())->toBeTrue();
    expect($token->isExpired())->toBeFalse();
    expect($token->isUsed())->toBeFalse();

    // Relationship test
    expect($token->user)->not->toBeNull();
    expect($token->user->id)->toBe($user->id);

    // Test scopes
    expect(PasswordResetToken::valid()->count())->toBe(1);
    expect(PasswordResetToken::forEmail('monk@chualongkhanh.com')->count())->toBe(1);

    // Test update without crashing on updated_at
    $token->markAsUsed();
    expect($token->isUsed())->toBeTrue();
    expect($token->isValid())->toBeFalse();
    expect(PasswordResetToken::valid()->count())->toBe(0);
});

test('PersonalAccessToken model uses its database ID, morphs to owner, and provides ability checks', function () {
    $user = User::factory()->create();

    $token = PersonalAccessToken::create([
        'tokenable_type' => User::class,
        'tokenable_id' => $user->id,
        'name' => 'Mobile App Token',
        'token_hash' => hash('sha256', 'plain-token-sample'),
        'abilities' => ['news:read', 'events:read'],
        'expires_at' => now()->addDays(30),
    ]);

    expect($token->id)->toBeGreaterThan(0);
    expect($token->id)->not->toBeEmpty();
    expect($token->isRevoked())->toBeFalse();
    expect($token->isExpired())->toBeFalse();
    expect($token->can('news:read'))->toBeTrue();
    expect($token->can('news:delete'))->toBeFalse();

    // Polymorphic relationship test
    expect($token->tokenable)->not->toBeNull();
    expect($token->tokenable->id)->toBe($user->id);

    // Revocation test
    expect(PersonalAccessToken::active()->count())->toBe(1);
    $token->revoke();
    expect($token->isRevoked())->toBeTrue();
    expect(PersonalAccessToken::active()->count())->toBe(0);
    expect(PersonalAccessToken::revoked()->count())->toBe(1);
});

test('UserSession model handles custom primary key, backward compatibility aliases, and scopes', function () {
    $user = User::factory()->create();

    $session = UserSession::create([
        'user_id' => $user->id,
        'ip_address' => '127.0.0.1',
        'user_agent' => 'Mozilla/5.0 Enterprise Browser',
        'last_activity' => time(),
        'device' => 'desktop',
    ]);

    expect($session->id)->not->toBeEmpty();
    expect($session->getSessionTokenAttribute())->toBe($session->id);
    expect($session->getLastActivityAtAttribute())->not->toBeNull();
    expect($session->isRevoked())->toBeFalse();
    expect($session->isExpired())->toBeFalse();

    // Relationship test
    expect($session->user)->not->toBeNull();
    expect($session->user->id)->toBe($user->id);

    // Scopes test
    expect(UserSession::active()->count())->toBe(1);
    expect(UserSession::forUser($user->id)->count())->toBe(1);

    // Revoke test
    $session->revoke();
    expect($session->isRevoked())->toBeTrue();
    expect(UserSession::active()->count())->toBe(0);
});

test('UserSession use cases persist payload and activity with a string primary key', function () {
    $session = app(CreateUserSessionUseCase::class)->execute([
        'session_token' => 'session-key',
        'payload' => 'serialized-session',
        'last_activity' => 1_700_000_000,
        'device' => 'desktop',
    ]);

    expect($session->getId())->toBe('session-key');
    expect($session->getPayload())->toBe('serialized-session');
    expect($session->getLastActivity())->toBe(1_700_000_000);
    $this->assertDatabaseHas('user_sessions', [
        'id' => 'session-key',
        'payload' => 'serialized-session',
        'last_activity' => 1_700_000_000,
        'device' => 'desktop',
    ]);

    $updated = app(UpdateUserSessionUseCase::class)->execute('session-key', [
        'payload' => 'updated-session',
    ]);

    expect($updated->getId())->toBe('session-key');
    expect($updated->getPayload())->toBe('updated-session');
    expect($updated->getLastActivity())->toBe(1_700_000_000);
    $this->assertDatabaseHas('user_sessions', [
        'id' => 'session-key',
        'payload' => 'updated-session',
        'last_activity' => 1_700_000_000,
    ]);
});

test('TempleMenu preserves multilingual titles in storage and presents the Vietnamese title', function () {
    $title = [
        'vi' => 'Giới thiệu',
        'en' => 'About',
    ];

    $entity = app(CreateTempleMenuUseCase::class)->execute([
        'title' => $title,
    ]);

    expect($entity->getTitle())->toBe($title);
    expect(TempleMenuViewModel::fromEntity($entity)->title)->toBe('Giới thiệu');
    $this->assertDatabaseHas('temple_menus', [
        'id' => $entity->getId(),
        'title' => json_encode($title),
    ]);
});

test('Cache and CacheLock models manage database cache entries and lock states', function () {
    $cache = Cache::create([
        'key' => 'temple_info_homepage',
        'value' => 's:17:"Chùa Long Khánh";',
        'expiration' => time() + 3600,
    ]);

    expect($cache->key)->toBe('temple_info_homepage');
    expect($cache->isExpired())->toBeFalse();
    expect(Cache::active()->count())->toBe(1);
    expect(Cache::expired()->count())->toBe(0);

    $lock = CacheLock::create([
        'key' => 'import_scriptures_lock',
        'owner' => 'worker-1',
        'expiration' => time() + 60,
    ]);

    expect($lock->key)->toBe('import_scriptures_lock');
    expect($lock->isExpired())->toBeFalse();
    expect(CacheLock::active()->count())->toBe(1);
    expect(CacheLock::expired()->count())->toBe(0);
});

test('Job model can be created and queried from jobs table', function () {
    $job = Job::create([
        'queue' => 'default',
        'payload' => json_encode(['displayName' => 'App\\Modules\\Admin\\Infrastructure\\Jobs\\LogActivityJob', 'job' => 'Illuminate\\Queue\\CallQueuedHandler@call']),
        'attempts' => 0,
        'reserved_at' => null,
        'available_at' => time(),
        'created_at' => time(),
    ]);

    expect($job->id)->toBeGreaterThan(0);
    expect($job->queue)->toBe('default');

    $found = Job::find($job->id);
    expect($found)->not->toBeNull();
    expect($found->attempts)->toBe(0);
});

test('JobBatch model can be created and provides status helper methods', function () {
    $batchId = (string) Str::uuid();

    $batch = JobBatch::create([
        'id' => $batchId,
        'name' => 'Import Batch',
        'total_jobs' => 10,
        'pending_jobs' => 10,
        'failed_jobs' => 0,
        'failed_job_ids' => '[]',
        'options' => null,
        'cancelled_at' => null,
        'created_at' => time(),
        'finished_at' => null,
    ]);

    expect($batch->id)->toBe($batchId);
    expect($batch->hasFinished())->toBeFalse();
    expect($batch->isCancelled())->toBeFalse();

    $batch->update([
        'finished_at' => time(),
    ]);
    expect($batch->hasFinished())->toBeTrue();

    $batch->update([
        'cancelled_at' => time(),
    ]);
    expect($batch->isCancelled())->toBeTrue();
});

test('FailedJob model can be created and queried', function () {
    $uuid = (string) Str::uuid();

    $failedJob = FailedJob::create([
        'uuid' => $uuid,
        'connection' => 'database',
        'queue' => 'default',
        'payload' => json_encode(['job' => 'SampleJob']),
        'exception' => 'RuntimeException: Something went wrong',
        'failed_at' => now(),
    ]);

    expect($failedJob->id)->toBeGreaterThan(0);
    expect($failedJob->uuid)->toBe($uuid);

    $found = FailedJob::where('uuid', $uuid)->first();
    expect($found)->not->toBeNull();
    expect($found->connection)->toBe('database');
});

test('application jobs support Bus::batch dispatching into job_batches table', function () {
    config([
        'queue.default' => 'database',
        'queue.connections.database.connection' => config('database.default'),
        'queue.batching.database' => config('database.default'),
    ]);

    $batch = Bus::batch([
        new LogActivityJob(['action' => 'batch_test_1']),
        new LogActivityJob(['action' => 'batch_test_2']),
    ])->name('Activity Logs Batch')->dispatch();

    expect($batch)->not->toBeNull();
    expect($batch->id)->not->toBeEmpty();
    expect($batch->totalJobs)->toBe(2);

    $batchRecord = JobBatch::find($batch->id);
    expect($batchRecord)->not->toBeNull();
    expect($batchRecord->name)->toBe('Activity Logs Batch');
    expect($batchRecord->total_jobs)->toBe(2);

    $queuedJobs = Job::where('queue', 'default')->get();
    expect($queuedJobs->count())->toBe(2);
});
