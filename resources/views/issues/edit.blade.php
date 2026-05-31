@extends('layouts.app')

@section('content')

    <x-back href="{{ route('project.show', $issue->project_id) }}" />
    <x-h1>Edit an issue</x-h1>

    <form method="POST" action="{{ route('issues.update', $issue->id) }}">
        @csrf
        @method('PUT')

        <x-input name="title" type="text" label="Title of the issue" placeholder="Issue #1" required minlength="3"
                 maxlength="255" value="{{ $issue->title }}"/>
        <x-textarea name="description" label="Description of the issue" placeholder="The issue was found at ..." maxlength="65535">{{ $issue->description }}</x-textarea>
        <input type="hidden" name="status" value="{{ $issue->status }}" />

        <x-cta type="submit" class="mt-4">Edit issue</x-cta>
    </form>

@endsection