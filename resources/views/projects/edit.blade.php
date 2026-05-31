@extends('layouts.app')

@section('content')

    <x-back href="{{ route('project.show', $project->id) }}" />
    <x-h1>Edit project</x-h1>

    <form method="POST" action="{{ route('project.update', $project->id) }}">
        @csrf
        @method('PUT')

        <x-input name="name" type="text" label="Name of the project" placeholder="Laravel website" required
                 minlength="3" maxlength="255" value="{{ $project->name }}"/>
        <x-textarea name="description" label="Description of the project" placeholder="This projects aims at ..."
                    maxlength="65535">{{ $project->description }}</x-textarea>

        <x-cta type="submit" class="mt-4">Save changes</x-cta>
    </form>

@endsection
