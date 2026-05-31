@extends('layouts.app')

@section('content')

    <x-back/>

    <header class="mb-6">
        <div class="mb-2">
            <x-h1>{{ $project->name }}</x-h1>
            <p class="text-neutral-500 text-lg max-w-lg">{{ $project->description }}</p>
        </div>

        <div class="flex flex-row items-center gap-2">
            <x-cta href="{{ route('project.edit', $project->id) }}" variant="secondary">Edit project</x-cta>

            <form method="POST" action="{{ route('project.destroy', $project->id) }}">
                @csrf
                @method('DELETE')
                <x-cta type="submit" variant="danger">Delete project</x-cta>
            </form>
        </div>
    </header>

    <h3 class="font-semibold text-2xl mb-2">Issues</h3>

    <x-cta class="w-full text-center max-w-md" href="{{ route('issue.create', $project->id) }}">Create issue</x-cta>
    <ul class="my-2 flex flex-col gap-2 w-full max-w-md">
        @forelse($issues as $issue)
            <li class="border border-neutral-300 rounded-lg p-4">

                <header class="flex flex-row items-center justify-between">
                    <span class="font-semibold text-lg">{{ $issue->title }}</span>
                    @if($issue->status === 'open')
                        <span class="block rounded-full w-fit text-xs px-4 py-1 text-green-800 bg-green-500/20">Open</span>
                    @else
                        <span class="block rounded-full w-fit text-xs px-4 py-1 text-red-800 bg-red-500/20">Closed</span>
                    @endif
                </header>
                <p>{{ $issue->description }}</p>
                <span class="text-neutral-500 text-sm">{{ $issue->created_at->format('d/m/Y') }}</span>

                <div class="flex flex-row items-center gap-2 mt-2">

                    <x-cta href="{{ route('issues.edit', $issue->id) }}" variant="secondary">Edit issue</x-cta>

                    <form method="POST" action="{{ route('issues.update', $issue->id) }}">
                        @csrf
                        @method('PUT')

                        <input type="hidden" name="title" value="{{ $issue->title }}"/>
                        <input type="hidden" name="description" value="{{ $issue->description }}"/>

                        @if($issue->status === 'open')
                            <input type="hidden" name="status" value="closed"/>
                            <x-cta type="submit" variant="secondary">Close issue</x-cta>
                        @else
                            <input type="hidden" name="status" value="open"/>
                            <x-cta type="submit" variant="secondary">Reopen issue</x-cta>
                        @endif
                    </form>

                    <form method="POST" action="{{ route('issues.destroy', $issue->id) }}">
                        @csrf
                        @method('DELETE')
                        <x-cta type="submit" variant="danger">Delete issue</x-cta>
                    </form>
                </div>
            </li>
        @empty
            <li>No issues in this project.</li>
        @endforelse
    </ul>

    <div class="mt-4">
        {{ $issues->links('pagination::tailwind') }}
    </div>

@endsection
