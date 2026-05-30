@extends('layouts.app')

@section('content')

    <x-h1>Edit project</x-h1>

    <form method="POST" action="{{ route('project.update', $project->id) }}">
        @csrf
        @method('PUT')

        <x-input name="name" type="text" label="Name of the project" placeholder="Laravel website" required
                 minlength="3" maxlength="255" value="{{ $project->name }}"/>
        <textarea name="description" placeholder="Description of the project" maxlength="65535">{{ $project->description }}</textarea>
        <br />

        <x-cta type="submit">Save changes</x-cta>
    </form>

@endsection
