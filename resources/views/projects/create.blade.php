<x-layouts.app title="New Project">
    <div class="mb-6">
        <a href="{{ route('projects.index') }}" class="text-sm font-medium text-indigo-600 hover:underline">&larr; Back to projects</a>
        <h1 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">Create a project</h1>
        <p class="mt-1 text-sm text-slate-600">New projects start as Draft. You can accept or change the suggested profile.</p>
    </div>

    <form method="POST" action="{{ route('projects.store') }}">
        @csrf
        @include('projects._form')
    </form>
</x-layouts.app>
