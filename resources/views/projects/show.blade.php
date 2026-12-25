@use('App\Enums\ProjectProfile')
@use('App\Enums\ProjectStatus')

<x-layouts.app title="{{ $project->key }} — {{ $project->name }}">
    <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
        <div>
            <a href="{{ route('projects.index') }}" class="text-sm font-medium text-indigo-600 hover:underline">&larr; All projects</a>
            <div class="mt-2 flex flex-wrap items-center gap-3">
                <span class="rounded-md bg-slate-200 px-2.5 py-1 font-mono text-xs font-bold text-slate-800">{{ $project->key }}</span>
                <h1 class="text-2xl font-semibold tracking-tight text-slate-900">{{ $project->name }}</h1>
                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium {{ $project->status === ProjectStatus::Active ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                    {{ $project->status->label() }}
                </span>
                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium {{ match ($project->profile) {
                    ProjectProfile::Lite => 'bg-sky-100 text-sky-800',
                    ProjectProfile::Standard => 'bg-indigo-100 text-indigo-800',
                    ProjectProfile::Formal => 'bg-violet-100 text-violet-800',
                } }}">
                    {{ $project->profile->label() }}
                </span>
            </div>
        </div>

        <div class="flex items-center gap-2.5">
            @can('update', $project)
                <a
                    href="{{ route('projects.edit', $project) }}"
                    class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
                >
                    Edit
                </a>
            @endcan

            @if ($project->isDraft())
                @can('activate', $project)
                    <form method="POST" action="{{ route('projects.activate', $project) }}">
                        @csrf
                        @method('PATCH')
                        <button
                            type="submit"
                            class="rounded-lg bg-emerald-600 px-3.5 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-500"
                        >
                            Activate Project
                        </button>
                    </form>
                @endcan
            @endif
        </div>
    </div>

    <nav class="mb-6 flex gap-6 border-b border-slate-200 text-sm font-medium">
        <a
            href="{{ route('projects.show', $project) }}"
            class="border-b-2 border-indigo-600 pb-3 text-indigo-600"
        >
            Overview
        </a>
        <span class="cursor-not-allowed pb-3 text-slate-400" title="Coming in Week 2">Backlog</span>
        <span class="cursor-not-allowed pb-3 text-slate-400" title="Coming in Week 2">Board</span>
        @if ($project->supportsSprints())
            <a
                href="{{ route('projects.sprints', $project) }}"
                class="border-b-2 border-transparent pb-3 text-slate-600 hover:border-slate-300 hover:text-slate-900"
            >
                Sprints
            </a>
        @endif
    </nav>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-base font-semibold text-slate-900">Objective</h2>
                <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-slate-700">{{ $project->objective }}</p>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-base font-semibold text-slate-900">Project profile &amp; parameters</h2>

                <dl class="mt-4 grid gap-4 sm:grid-cols-3">
                    <div class="rounded-lg bg-slate-50 p-3.5">
                        <dt class="text-xs font-medium text-slate-500">Team size</dt>
                        <dd class="mt-1 text-lg font-semibold text-slate-900">{{ $project->team_size }}</dd>
                    </div>
                    <div class="rounded-lg bg-slate-50 p-3.5">
                        <dt class="text-xs font-medium text-slate-500">Duration</dt>
                        <dd class="mt-1 text-lg font-semibold text-slate-900">{{ $project->duration_weeks }} weeks</dd>
                    </div>
                    <div class="rounded-lg bg-slate-50 p-3.5">
                        <dt class="text-xs font-medium text-slate-500">Criticality</dt>
                        <dd class="mt-1 text-lg font-semibold text-slate-900">{{ $project->criticality->label() }}</dd>
                    </div>
                    <div class="rounded-lg bg-slate-50 p-3.5">
                        <dt class="text-xs font-medium text-slate-500">External customer</dt>
                        <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $project->has_external_customer ? 'Yes' : 'No' }}</dd>
                    </div>
                    <div class="rounded-lg bg-slate-50 p-3.5">
                        <dt class="text-xs font-medium text-slate-500">Contract</dt>
                        <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $project->has_contract ? 'Yes' : 'No' }}</dd>
                    </div>
                    <div class="rounded-lg bg-slate-50 p-3.5">
                        <dt class="text-xs font-medium text-slate-500">Sprints page</dt>
                        <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $project->supportsSprints() ? 'Enabled' : 'Hidden (Lite)' }}</dd>
                    </div>
                </dl>

                <div class="mt-4 rounded-lg border border-indigo-100 bg-indigo-50/60 p-4 text-sm text-slate-700">
                    <div class="font-medium text-indigo-900">
                        Active profile: {{ $project->profile->label() }}
                        @if ($project->profile !== $project->suggested_profile)
                            <span class="ml-2 rounded bg-amber-100 px-2 py-0.5 text-xs font-medium text-amber-800">
                                Overrode suggestion ({{ $project->suggested_profile->label() }})
                            </span>
                        @endif
                    </div>
                    <p class="mt-1 text-xs text-slate-600">{{ $suggestionReason }}</p>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-base font-semibold text-slate-900">Team ({{ $project->members->count() }})</h2>
            <ul class="mt-4 divide-y divide-slate-100">
                @foreach ($project->members as $member)
                    <li class="flex items-center justify-between py-2.5 text-sm">
                        <div>
                            <div class="font-medium text-slate-900">{{ $member->name }}</div>
                            <div class="text-xs text-slate-500">{{ $member->email }}</div>
                        </div>
                        <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-700">
                            {{ $member->role->label() }}
                        </span>
                    </li>
                @endforeach
            </ul>
            <div class="mt-4 border-t border-slate-100 pt-3 text-xs text-slate-500">
                Created by {{ $project->creator->name }}
                @if ($project->activated_at)
                    · Activated {{ $project->activated_at->diffForHumans() }}
                @endif
            </div>
        </div>
    </div>
</x-layouts.app>
