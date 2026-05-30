@extends('layouts.app')

@section('content')

    <x-h1>Create a new project</x-h1>

    <form method="POST" action="{{ route('project.store') }}">
        @csrf

        <x-input name="name" type="text" label="Name of the project" placeholder="Laravel website" required
                 minlength="3" maxlength="255"/>
        <textarea name="description" placeholder="Description of the project" maxlength="65535"></textarea>
        <br/>

        <x-cta type="submit">Create project</x-cta>
    </form>

@endsection