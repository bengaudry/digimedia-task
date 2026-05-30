@extends('layouts.app')

@section('content')

    <x-h1>Edit project</x-h1>

    <form method="POST" action="{{ route('project.update', $project->id) }}">
        @csrf
        @method('PUT')

        <input name="name" type="text" placeholder="Name of the project" required minlength="3" maxlength="255" value="{{ $project->name }}" />
        <br />
        <textarea name="description" placeholder="Description of the project" maxlength="65535">{{ $project->description }}</textarea>
        <br />

        <x-cta type="submit">Save changes</x-cta>
    </form>

@endsection
