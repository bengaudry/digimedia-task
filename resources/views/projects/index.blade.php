@extends('layouts.app')

@section('content')

    <img src="{{ asset('images/digiprojects-logo.png') }}" alt="Digiproject Logo" height="150" width="212"
         class="mx-auto mb-8 select-none"/>

    <header class="flex flex-row gap-4 items-center justify-between mb-6">
        <x-h1>Projects</x-h1>
        <x-cta href="{{ route('project.create') }}">Create project</x-cta>
    </header>

    <ul class="flex flex-col gap-2">
        @forelse($projects as $project)
            <li>
                <a href="{{ route('project.show', $project) }}"
                   class="block w-full h-full max-w-md border border-neutral-300 rounded-lg p-4 hover:bg-neutral-100">
                    <span class="text-lg font-semibold">{{ $project->name }}</span>
                    <p>{{ $project->description }}</p>
                    <span class="text-neutral-500 text-sm">{{ $project->issues()->count() }} issue(s)</span>
                </a>
            </li>
        @empty
            <li>No projects found.</li>
        @endforelse
    </ul>

    <div class="mt-4">
        {{ $projects->links('pagination::tailwind') }}
    </div>

@endsection
