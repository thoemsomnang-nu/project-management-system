<x-layouts.app title="Edit {{ $project->key }}">
    <div class="mb-6">
        <a href="{{ route('projects.show', $project) }}" class="text-sm font-medium text-indigo-600 hover:underline">&larr; Back to {{ $project->key }}</a>
        <h1 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">Edit {{ $project->name }}</h1>
        <p class="mt-1 text-sm text-slate-600">Adjust project parameters, workflow profile, or assigned members.</p>
    </div>

    <form method="POST" action="{{ route('projects.update', $project) }}">
        @csrf
        @method('PUT')
        @include('projects._form', ['project' => $project])
    </form>
</x-layouts.app>
