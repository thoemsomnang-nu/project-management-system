<x-layouts.app title="{{ $project->key }} Sprints">
    <div class="mb-6">
        <a href="{{ route('projects.show', $project) }}" class="text-sm font-medium text-indigo-600 hover:underline">&larr; Back to {{ $project->key }}</a>
        <div class="mt-2 flex items-center gap-3">
            <span class="rounded-md bg-slate-200 px-2.5 py-1 font-mono text-xs font-bold text-slate-800">{{ $project->key }}</span>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Sprints</h1>
        </div>
    </div>

    <div class="rounded-xl border border-dashed border-slate-300 bg-white p-10 text-center">
        <h2 class="text-base font-medium text-slate-900">Sprints are enabled for this {{ $project->profile->label() }} project</h2>
        <p class="mt-1 text-sm text-slate-500">Sprint planning, capacity checks, and lifecycle transitions will be implemented in Week 3.</p>
    </div>
</x-layouts.app>
