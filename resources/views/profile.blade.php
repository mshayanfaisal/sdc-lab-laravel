@extends('layouts.app')

@section('title', 'Profile Page')

@section('content')
    <h1>User Profile</h1>

    <p><b>Name:</b> {{ $name }}</p>
    <p><b>Age:</b> {{ $age }}</p>

    <h3>Skills:</h3>
    <ul>
        @foreach ($skills as $skill)
            <li>{{ $skill }}</li>
        @endforeach
    </ul>

    <h3>Skills:</h3>
    @for ($i = 0; $i < count($skills); $i++)
        <p>{{ $i + 1 }}. {{ $skills[$i] }}</p>
    @endfor
@endsection