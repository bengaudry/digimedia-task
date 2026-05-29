@extends('layouts.app')

@section('content')

    <h1>{{ $project->name }}</h1>
    <p>{{ $project->title }}</p>

    <a href="{{ route('project.edit', $project->id) }}">Edit project</a>
    <a href="{{ route('issue.create', $project->id) }}">Create issue</a>

    <form method="POST" action="{{ route('project.destroy', $project->id) }}">
        @csrf
        @method('DELETE')
        <button type="submit">Delete project</button>
    </form>

    <ul>
        @forelse($issues as $issue)
            <li>
                <span>{{ $issue->title }}</span>
                <p>{{ $issue->description }}</p>

                <a href="{{ route('issues.edit', $issue->id) }}">Edit issue</a>

                <form method="POST" action="{{ route('issues.destroy', $issue->id) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete issue</button>
                </form>

                <form method="POST" action="{{ route('issues.update', $issue->id) }}">
                    @csrf
                    @method('PUT')

                    <input type="hidden" name="title" value="{{ $issue->title }}" />
                    <input type="hidden" name="description" value="{{ $issue->description }}" />

                    @if($issue->status === 'open')
                        <input type="hidden" name="status" value="closed" />
                        <button type="submit">Close issue</button>
                    @else
                        <input type="hidden" name="status" value="open" />
                        <button type="submit">Reopen issue</button>
                    @endif
                </form>
            </li>
        @empty
            <li>No issues in this project.</li>
        @endforelse
    </ul>

@endsection
