@extends('layouts.app')

@section('content')

    <x-back href="{{ route('project.show', $project_id) }}" />
    <x-h1>Create a new issue</x-h1>

    <form method="POST" action="{{ route('issues.store', $project_id) }}">
        @csrf

        <x-input name="title" type="text" label="Title of the issue" placeholder="Issue #1 : Security breach in input validation" required minlength="3"
                 maxlength="255"/>
        <x-textarea name="description" label="Description of the issue" placeholder="The issue was found at ..." maxlength="65535"></x-textarea>

        <x-cta type="submit" class="mt-4">Submit issue</x-cta>
    </form>

@endsection