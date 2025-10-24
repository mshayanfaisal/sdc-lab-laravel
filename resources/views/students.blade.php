@extends('layouts.app')

@section('title', 'Students List')

@section('content')
    <h1>Students Page</h1>
    <p>Total Students: {{ $count }}</p>

    <p>
        Status:
        <b style="color: {{ $status == 'Full Class' ? 'green' : 'orange' }}">
            {{ $status }}
        </b>
    </p>

    <ul>
        @foreach ($students as $student)
            <li>{{ $student }}</li>
        @endforeach
    </ul>

@endsection