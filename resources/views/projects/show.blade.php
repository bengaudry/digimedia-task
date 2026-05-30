@extends('layouts.app')

@section('content')

    <x-h1>{{ $project->name }}</x-h1>
    <p>{{ $project->description }}</p>

    <x-cta href="{{ route('project.edit', $project->id) }}" variant="secondary">Edit project</x-cta>
    <x-cta href="{{ route('issue.create', $project->id) }}">Create issue</x-cta>

    <form method="POST" action="{{ route('project.destroy', $project->id) }}">
        @csrf
        @method('DELETE')
        <x-cta type="submit" variant="danger">Delete project</x-cta>
    </form>

    <ul>
        @forelse($issues as $issue)
            <li>
                <span>{{ $issue->title }}</span>
                <p>{{ $issue->description }}</p>

                <x-cta href="{{ route('issues.edit', $issue->id) }}" variant="secondary">Edit issue</x-cta>

                <form method="POST" action="{{ route('issues.update', $issue->id) }}">
                    @csrf
                    @method('PUT')

                    <input type="hidden" name="title" value="{{ $issue->title }}" />
                    <input type="hidden" name="description" value="{{ $issue->description }}" />

                    @if($issue->status === 'open')
                        <input type="hidden" name="status" value="closed" />
                        <x-cta type="submit" variant="secondary">Close issue</x-cta>
                    @else
                        <input type="hidden" name="status" value="open" />
                        <x-cta type="submit" variant="secondary">Reopen issue</x-cta>
                    @endif
                </form>

                <form method="POST" action="{{ route('issues.destroy', $issue->id) }}">
                    @csrf
                    @method('DELETE')
                    <x-cta type="submit" variant="danger">Delete issue</x-cta>
                </form>
            </li>
        @empty
            <li>No issues in this project.</li>
        @endforelse
    </ul>

@endsection
