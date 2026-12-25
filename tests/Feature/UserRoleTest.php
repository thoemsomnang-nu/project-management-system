<?php

use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

uses(RefreshDatabase::class);

test('user role enum defines the five required roles with labels and management flags', function () {
    expect(array_column(UserRole::cases(), 'value'))->toBe([
        'admin',
        'project_manager',
        'product_owner',
        'developer',
        'qa',
    ]);

    expect(UserRole::Admin->label())->toBe('Admin')
        ->and(UserRole::ProjectManager->label())->toBe('Project Manager')
        ->and(UserRole::ProductOwner->label())->toBe('Product Owner')
        ->and(UserRole::Developer->label())->toBe('Developer')
        ->and(UserRole::Qa->label())->toBe('QA');

    expect(UserRole::Admin->isManagement())->toBeTrue()
        ->and(UserRole::ProjectManager->isManagement())->toBeTrue()
        ->and(UserRole::ProductOwner->isManagement())->toBeFalse()
        ->and(UserRole::Developer->isManagement())->toBeFalse()
        ->and(UserRole::Qa->isManagement())->toBeFalse();
});

test('users table defaults role to developer and is_active to true', function () {
    $id = DB::table('users')->insertGetId([
        'name' => 'Default User',
        'email' => 'default@example.com',
        'password' => Hash::make('password'),
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $user = User::query()->findOrFail($id);

    expect($user->role)->toBe(UserRole::Developer)
        ->and($user->is_active)->toBeTrue();
});

test('user model casts role and is_active and exposes role helper methods', function () {
    $admin = User::factory()->admin()->create();
    $pm = User::factory()->projectManager()->create();
    $po = User::factory()->productOwner()->create();
    $developer = User::factory()->developer()->create();
    $qa = User::factory()->qa()->inactive()->create();

    expect($admin->isAdmin())->toBeTrue()
        ->and($admin->hasRole(UserRole::Admin, UserRole::ProjectManager))->toBeTrue()
        ->and($admin->isProjectManager())->toBeFalse();

    expect($pm->isProjectManager())->toBeTrue()
        ->and($po->isProductOwner())->toBeTrue()
        ->and($developer->isDeveloper())->toBeTrue()
        ->and($qa->isQa())->toBeTrue()
        ->and($qa->is_active)->toBeFalse()
        ->and($qa->hasRole(UserRole::Admin, UserRole::ProjectManager))->toBeFalse();
});

test('database seeder creates one active demo user per role idempotently', function () {
    $this->seed(DatabaseSeeder::class);
    $this->seed(DatabaseSeeder::class);

    $users = User::all();

    expect($users)->toHaveCount(count(UserRole::cases()));

    foreach (UserRole::cases() as $role) {
        $matching = $users->where('role', $role);

        expect($matching)->toHaveCount(1);
        expect($matching->first()->is_active)->toBeTrue();
        expect(Hash::check('password', $matching->first()->password))->toBeTrue();
    }
});

test('add role migration rolls back cleanly', function () {
    $migration = require database_path('migrations/2026_12_25_004654_add_role_to_users_table.php');

    expect(Schema::hasColumns('users', ['role', 'is_active']))->toBeTrue();

    $migration->down();

    expect(Schema::hasColumn('users', 'role'))->toBeFalse()
        ->and(Schema::hasColumn('users', 'is_active'))->toBeFalse();

    $migration->up();

    expect(Schema::hasColumns('users', ['role', 'is_active']))->toBeTrue();
});
