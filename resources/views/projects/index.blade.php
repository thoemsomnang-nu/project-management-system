@use('App\Enums\ProjectProfile')
@use('App\Enums\ProjectStatus')
@use('App\Models\Project')

<x-layouts.app title="Projects">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Projects</h1>
            <p class="mt-1 text-sm text-slate-600">
                @if (auth()->user()->isAdmin())
                    Viewing all projects across the workspace.
                @else
                    Viewing projects you belong to.
                @endif
            </p>
        </div>

        @can('create', Project::class)
            <a
                href="{{ route('projects.create') }}"
                class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500"
            >
                New Project
            </a>
        @endcan
    </div>

    @if ($projects->isEmpty())
        <div class="rounded-xl border border-dashed border-slate-300 bg-white p-12 text-center">
            <h2 class="text-base font-medium text-slate-900">No projects yet</h2>
            <p class="mt-1 text-sm text-slate-500">
                @can('create', Project::class)
                    Create your first project to generate a workflow profile suggestion.
                @else
                    You are not assigned to any projects yet.
                @endcan
            </p>
            @can('create', Project::class)
                <a
                    href="{{ route('projects.create') }}"
                    class="mt-4 inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-500"
                >
                    Create project
                </a>
            @endcan
        </div>
    @else
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Key</th>
                        <th class="px-5 py-3">Project</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3">Profile</th>
                        <th class="px-5 py-3">Team</th>
                        <th class="px-5 py-3">Duration</th>
                        <th class="px-5 py-3">Criticality</th>
                        <th class="px-5 py-3 text-right">Members</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($projects as $project)
                        <tr class="transition hover:bg-slate-50/80">
                            <td class="whitespace-nowrap px-5 py-4 font-mono text-xs font-semibold text-indigo-700">
                                <a href="{{ route('projects.show', $project) }}" class="hover:underline">
                                    {{ $project->key }}
                                </a>
                            </td>
                            <td class="px-5 py-4">
                                <a href="{{ route('projects.show', $project) }}" class="font-medium text-slate-900 hover:text-indigo-600">
                                    {{ $project->name }}
                                </a>
                                <p class="mt-0.5 line-clamp-1 text-xs text-slate-500">{{ $project->objective }}</p>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium {{ $project->status === ProjectStatus::Active ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $project->status->label() }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium {{ match ($project->profile) {
                                    ProjectProfile::Lite => 'bg-sky-100 text-sky-800',
                                    ProjectProfile::Standard => 'bg-indigo-100 text-indigo-800',
                                    ProjectProfile::Formal => 'bg-violet-100 text-violet-800',
                                } }}">
                                    {{ $project->profile->label() }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-700">{{ $project->team_size }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-700">{{ $project->duration_weeks }} wk</td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-700">{{ $project->criticality->label() }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-right text-slate-700">{{ $project->members_count }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-layouts.app>
