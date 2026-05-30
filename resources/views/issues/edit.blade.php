@extends('layouts.app')

@section('content')

    <x-h1>Edit an issue</x-h1>

    <form method="POST" action="{{ route('issues.update', $issue->id) }}">
        @csrf
        @method('PUT')

        <input name="title" type="text" placeholder="Title of the issue" required minlength="3" maxlength="255" value="{{ $issue->title }}" />
        <br />
        <textarea name="description" placeholder="Description of the issue" maxlength="65535">{{ $issue->description }}</textarea>
        <br />
        <input type="hidden" name="status" value="{{ $issue->status }}" />

        <x-cta type="submit">Edit issue</x-cta>
    </form>

@endsection