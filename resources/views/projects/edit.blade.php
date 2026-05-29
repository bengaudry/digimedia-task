@extends('layouts.app')

@section('content')

    <h1>Edit project</h1>

    <form method="POST" action="{{ route('project.update', $project->id) }}">
        @csrf
        @method('PUT')

        <input name="name" type="text" placeholder="Name of the project" required minlength="3" maxlength="255" value="{{ $project->name }}" />
        <br />
        <textarea name="description" placeholder="Description of the project" maxlength="65535">{{ $project->description }}</textarea>
        <br />

        <button type="submit">Save changes</button>
    </form>

@endsection
