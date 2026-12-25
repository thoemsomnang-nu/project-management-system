<?php

namespace App\Http\Controllers;

use App\Enums\ProjectCriticality;
use App\Enums\ProjectProfile;
use App\Enums\ProjectStatus;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Models\Project;
use App\Models\User;
use App\Services\ProjectProfileSuggester;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function __construct(
        private readonly ProjectProfileSuggester $profileSuggester,
    ) {}

    /**
     * Display the projects visible to the authenticated user.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Project::class);

        $projects = Project::query()
            ->visibleTo($request->user())
            ->with(['creator', 'members'])
            ->withCount('members')
            ->latest()
            ->get();

        return view('projects.index', [
            'projects' => $projects,
        ]);
    }

    /**
     * Show the form for creating a new project.
     */
    public function create(): View
    {
        Gate::authorize('create', Project::class);

        return view('projects.create', [
            'criticalities' => ProjectCriticality::cases(),
            'profiles' => ProjectProfile::cases(),
            'users' => User::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    /**
     * Store a newly created project in storage.
     */
    public function store(StoreProjectRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $criticality = ProjectCriticality::from($validated['criticality']);
        $hasExternalCustomer = $request->boolean('has_external_customer');
        $hasContract = $request->boolean('has_contract');

        $suggestedProfile = $this->profileSuggester->suggest(
            teamSize: (int) $validated['team_size'],
            durationWeeks: (int) $validated['duration_weeks'],
            hasExternalCustomer: $hasExternalCustomer,
            hasContract: $hasContract,
            criticality: $criticality,
        );

        $selectedProfile = isset($validated['profile'])
            ? ProjectProfile::from($validated['profile'])
            : $suggestedProfile;

        $project = DB::transaction(function () use ($request, $validated, $criticality, $hasExternalCustomer, $hasContract, $suggestedProfile, $selectedProfile): Project {
            $project = Project::query()->create([
                'key' => $validated['key'],
                'name' => $validated['name'],
                'objective' => $validated['objective'],
                'team_size' => (int) $validated['team_size'],
                'duration_weeks' => (int) $validated['duration_weeks'],
                'has_external_customer' => $hasExternalCustomer,
                'has_contract' => $hasContract,
                'criticality' => $criticality,
                'suggested_profile' => $suggestedProfile,
                'profile' => $selectedProfile,
                'status' => ProjectStatus::Draft,
                'created_by' => $request->user()->id,
            ]);

            $memberIds = collect($validated['member_ids'] ?? [])
                ->map(fn (mixed $id): int => (int) $id)
                ->push($request->user()->id)
                ->unique()
                ->values()
                ->all();

            $project->members()->sync($memberIds);

            return $project;
        });

        return redirect()
            ->route('projects.show', $project)
            ->with('status', "Project {$project->key} created as Draft with {$project->profile->label()} profile.");
    }

    /**
     * Display the specified project.
     */
    public function show(Project $project): View
    {
        Gate::authorize('view', $project);

        $project->load(['creator', 'members']);

        $suggestionReason = $this->profileSuggester->explain(
            teamSize: $project->team_size,
            durationWeeks: $project->duration_weeks,
            hasExternalCustomer: $project->has_external_customer,
            hasContract: $project->has_contract,
            criticality: $project->criticality,
        );

        return view('projects.show', [
            'project' => $project,
            'suggestionReason' => $suggestionReason,
        ]);
    }

    /**
     * Show the form for editing the specified project.
     */
    public function edit(Project $project): View
    {
        Gate::authorize('update', $project);

        $project->load('members');

        return view('projects.edit', [
            'project' => $project,
            'criticalities' => ProjectCriticality::cases(),
            'profiles' => ProjectProfile::cases(),
            'users' => User::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    /**
     * Update the specified project in storage.
     */
    public function update(UpdateProjectRequest $request, Project $project): RedirectResponse
    {
        $validated = $request->validated();
        $criticality = ProjectCriticality::from($validated['criticality']);
        $hasExternalCustomer = $request->boolean('has_external_customer');
        $hasContract = $request->boolean('has_contract');

        $suggestedProfile = $this->profileSuggester->suggest(
            teamSize: (int) $validated['team_size'],
            durationWeeks: (int) $validated['duration_weeks'],
            hasExternalCustomer: $hasExternalCustomer,
            hasContract: $hasContract,
            criticality: $criticality,
        );

        $selectedProfile = isset($validated['profile'])
            ? ProjectProfile::from($validated['profile'])
            : $suggestedProfile;

        DB::transaction(function () use ($request, $project, $validated, $criticality, $hasExternalCustomer, $hasContract, $suggestedProfile, $selectedProfile): void {
            $project->update([
                'key' => $validated['key'],
                'name' => $validated['name'],
                'objective' => $validated['objective'],
                'team_size' => (int) $validated['team_size'],
                'duration_weeks' => (int) $validated['duration_weeks'],
                'has_external_customer' => $hasExternalCustomer,
                'has_contract' => $hasContract,
                'criticality' => $criticality,
                'suggested_profile' => $suggestedProfile,
                'profile' => $selectedProfile,
            ]);

            if ($request->has('member_ids')) {
                $memberIds = collect($validated['member_ids'] ?? [])
                    ->map(fn (mixed $id): int => (int) $id);

                if (! $request->user()->isAdmin()) {
                    $memberIds->push($request->user()->id);
                }

                $project->members()->sync($memberIds->unique()->values()->all());
            }
        });

        return redirect()
            ->route('projects.show', $project)
            ->with('status', "Project {$project->key} updated.");
    }

    /**
     * Activate a draft project.
     */
    public function activate(Project $project): RedirectResponse
    {
        Gate::authorize('activate', $project);

        if ($project->isDraft()) {
            $project->update([
                'status' => ProjectStatus::Active,
                'activated_at' => now(),
            ]);
        }

        return redirect()
            ->route('projects.show', $project)
            ->with('status', "Project {$project->key} is now Active.");
    }

    /**
     * Display the Sprints page placeholder for Standard and Formal projects.
     */
    public function sprints(Project $project): View
    {
        Gate::authorize('viewSprints', $project);

        return view('projects.sprints', [
            'project' => $project,
        ]);
    }
}
