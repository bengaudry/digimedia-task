@extends('layouts.app')

@section('content')

    <x-h1>Create a new issue</x-h1>

    <form method="POST" action="{{ route('issues.store', $project_id) }}">
        @csrf

        <input name="title" type="text" placeholder="Title of the issue" required minlength="3" maxlength="255" />
        <br />
        <textarea name="description" placeholder="Description of the issue" maxlength="65535"></textarea>
        <br />

        <x-cta type="submit">Submit issue</x-cta>
    </form>

@endsection