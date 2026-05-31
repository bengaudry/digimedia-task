@extends('layouts.app')

@section('content')

    <x-back />
    <x-h1>Create a new project</x-h1>

    <form method="POST" action="{{ route('project.store') }}">
        @csrf

        <x-input name="name" type="text" label="Name of the project" placeholder="Laravel website" required
                 minlength="3" maxlength="255"/>
        <x-textarea name="description" label="Description of the project" placeholder="This projects aims at ..."
                    maxlength="65535"></x-textarea>

        <x-cta type="submit" class="mt-4">Create project</x-cta>
    </form>

@endsection