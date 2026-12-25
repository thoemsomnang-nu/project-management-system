<?php

use App\Enums\ProjectCriticality;
use App\Enums\ProjectProfile;
use App\Enums\ProjectStatus;
use App\Models\Project;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('admin can view all projects while non-admin roles only see assigned projects', function () {
    $admin = User::factory()->admin()->create();
    $pm = User::factory()->projectManager()->create();
    $po = User::factory()->productOwner()->create();
    $developer = User::factory()->developer()->create();
    $qa = User::factory()->qa()->create();

    $assignedProject = Project::factory()->lite()->create([
        'key' => 'ASN',
        'name' => 'Assigned Project',
        'created_by' => $pm->id,
    ]);
    $assignedProject->members()->attach([$pm->id, $po->id, $developer->id, $qa->id]);

    $hiddenProject = Project::factory()->formal()->create([
        'key' => 'HID',
        'name' => 'Hidden Project',
        'created_by' => $admin->id,
    ]);

    $this->actingAs($admin)
        ->get(route('projects.index'))
        ->assertOk()
        ->assertSee('Assigned Project')
        ->assertSee('Hidden Project');

    foreach ([$pm, $po, $developer, $qa] as $user) {
        $this->actingAs($user)
            ->get(route('projects.index'))
            ->assertOk()
            ->assertSee('Assigned Project')
            ->assertDontSee('Hidden Project');

        $this->actingAs($user)
            ->get(route('projects.show', $hiddenProject))
            ->assertForbidden();
    }
});

test('only admin and project manager can create projects', function () {
    $admin = User::factory()->admin()->create();
    $pm = User::factory()->projectManager()->create();
    $po = User::factory()->productOwner()->create();
    $developer = User::factory()->developer()->create();
    $qa = User::factory()->qa()->create();

    foreach ([$admin, $pm] as $manager) {
        $this->actingAs($manager)
            ->get(route('projects.create'))
            ->assertOk();
    }

    foreach ([$po, $developer, $qa] as $nonManager) {
        $this->actingAs($nonManager)
            ->get(route('projects.create'))
            ->assertForbidden();

        $this->actingAs($nonManager)
            ->post(route('projects.store'), [
                'key' => 'BLK',
                'name' => 'Blocked Project',
                'objective' => 'Should be rejected by policy.',
                'team_size' => 3,
                'duration_weeks' => 4,
                'has_external_customer' => false,
                'has_contract' => false,
                'criticality' => ProjectCriticality::Low->value,
            ])
            ->assertForbidden();
    }
});

test('project manager creates a draft project with server-computed suggestion and can override profile', function () {
    $pm = User::factory()->projectManager()->create();
    $developer = User::factory()->developer()->create();

    $this->actingAs($pm)
        ->post(route('projects.store'), [
            'key' => 'tmp',
            'name' => 'Tiny Prototype',
            'objective' => 'Build a quick prototype.',
            'team_size' => 3,
            'duration_weeks' => 4,
            'has_external_customer' => false,
            'has_contract' => false,
            'criticality' => ProjectCriticality::Low->value,
            'profile' => ProjectProfile::Standard->value,
            'member_ids' => [$developer->id],
        ])
        ->assertRedirect();

    $project = Project::query()->where('key', 'TMP')->firstOrFail();

    expect($project->suggested_profile)->toBe(ProjectProfile::Lite)
        ->and($project->profile)->toBe(ProjectProfile::Standard)
        ->and($project->status)->toBe(ProjectStatus::Draft)
        ->and($project->activated_at)->toBeNull()
        ->and($project->created_by)->toBe($pm->id)
        ->and($project->hasMember($pm))->toBeTrue()
        ->and($project->hasMember($developer))->toBeTrue();
});

test('project creation defaults profile to suggestion when omitted', function () {
    $pm = User::factory()->projectManager()->create();

    $this->actingAs($pm)
        ->post(route('projects.store'), [
            'key' => 'EXT',
            'name' => 'External Client App',
            'objective' => 'External delivery project.',
            'team_size' => 2,
            'duration_weeks' => 3,
            'has_external_customer' => true,
            'has_contract' => false,
            'criticality' => ProjectCriticality::Low->value,
        ])
        ->assertRedirect();

    $project = Project::query()->where('key', 'EXT')->firstOrFail();

    expect($project->suggested_profile)->toBe(ProjectProfile::Formal)
        ->and($project->profile)->toBe(ProjectProfile::Formal);
});

test('project validation rejects duplicate or malformed keys', function () {
    $pm = User::factory()->projectManager()->create();
    Project::factory()->create(['key' => 'DUP']);

    $this->actingAs($pm)
        ->post(route('projects.store'), [
            'key' => 'DUP',
            'name' => 'Duplicate Key',
            'objective' => 'Testing uniqueness.',
            'team_size' => 4,
            'duration_weeks' => 8,
            'has_external_customer' => false,
            'has_contract' => false,
            'criticality' => ProjectCriticality::Medium->value,
        ])
        ->assertSessionHasErrors('key');

    $this->actingAs($pm)
        ->post(route('projects.store'), [
            'key' => '123-bad',
            'name' => 'Bad Key',
            'objective' => 'Testing format.',
            'team_size' => 4,
            'duration_weeks' => 8,
            'has_external_customer' => false,
            'has_contract' => false,
            'criticality' => ProjectCriticality::Medium->value,
        ])
        ->assertSessionHasErrors('key');
});

test('project manager can update and activate a draft project while developer cannot', function () {
    $pm = User::factory()->projectManager()->create();
    $developer = User::factory()->developer()->create();
    $project = Project::factory()->lite()->draft()->create(['created_by' => $pm->id]);
    $project->members()->attach([$pm->id, $developer->id]);

    $this->actingAs($developer)
        ->put(route('projects.update', $project), [
            'key' => $project->key,
            'name' => 'Hacked Name',
            'objective' => $project->objective,
            'team_size' => 5,
            'duration_weeks' => 10,
            'has_external_customer' => false,
            'has_contract' => false,
            'criticality' => ProjectCriticality::Medium->value,
        ])
        ->assertForbidden();

    $this->actingAs($developer)
        ->patch(route('projects.activate', $project))
        ->assertForbidden();

    $this->actingAs($pm)
        ->put(route('projects.update', $project), [
            'key' => $project->key,
            'name' => 'Updated Project',
            'objective' => 'Expanded scope.',
            'team_size' => 6,
            'duration_weeks' => 12,
            'has_external_customer' => false,
            'has_contract' => false,
            'criticality' => ProjectCriticality::Medium->value,
        ])
        ->assertRedirect(route('projects.show', $project));

    $project->refresh();

    expect($project->name)->toBe('Updated Project')
        ->and($project->suggested_profile)->toBe(ProjectProfile::Standard)
        ->and($project->profile)->toBe(ProjectProfile::Standard);

    $this->actingAs($pm)
        ->patch(route('projects.activate', $project))
        ->assertRedirect(route('projects.show', $project));

    $project->refresh();

    expect($project->status)->toBe(ProjectStatus::Active)
        ->and($project->activated_at)->not->toBeNull();
});

test('lite projects hide sprints link and forbid sprints route while standard and formal allow it', function () {
    $pm = User::factory()->projectManager()->create();
    $lite = Project::factory()->lite()->create(['created_by' => $pm->id]);
    $standard = Project::factory()->standard()->create(['created_by' => $pm->id]);
    $formal = Project::factory()->formal()->create(['created_by' => $pm->id]);

    $lite->members()->attach($pm->id);
    $standard->members()->attach($pm->id);
    $formal->members()->attach($pm->id);

    $this->actingAs($pm)
        ->get(route('projects.show', $lite))
        ->assertOk()
        ->assertDontSee(route('projects.sprints', $lite), false);

    $this->actingAs($pm)
        ->get(route('projects.sprints', $lite))
        ->assertForbidden();

    foreach ([$standard, $formal] as $sprintProject) {
        $this->actingAs($pm)
            ->get(route('projects.show', $sprintProject))
            ->assertOk()
            ->assertSee(route('projects.sprints', $sprintProject), false);

        $this->actingAs($pm)
            ->get(route('projects.sprints', $sprintProject))
            ->assertOk();
    }
});

test('database seeder creates demo projects across all three profiles with scoped visibility', function () {
    $this->seed(DatabaseSeeder::class);
    $this->seed(DatabaseSeeder::class);

    $projects = Project::all()->keyBy('key');

    expect($projects)->toHaveCount(3)
        ->and($projects['TMP']->profile)->toBe(ProjectProfile::Lite)
        ->and($projects['WBP']->profile)->toBe(ProjectProfile::Standard)
        ->and($projects['WBP']->status)->toBe(ProjectStatus::Draft)
        ->and($projects['ERP']->profile)->toBe(ProjectProfile::Formal);

    $developer = User::query()->where('email', 'dev@example.com')->firstOrFail();

    $this->actingAs($developer)
        ->get(route('projects.index'))
        ->assertOk()
        ->assertSee('TMP')
        ->assertSee('WBP')
        ->assertDontSee('ERP');
});
