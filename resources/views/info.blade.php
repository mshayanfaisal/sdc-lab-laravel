@extends('layouts.app')

@section('title', 'Info Page')

@push('styles')
<style>
    p { color: #222; }
</style>
@endpush

@section('content')
    <h1>Student Information</h1>
    <p><b>Name:</b> {{ $name }}</p>
    <p><b>Course:</b> {{ $course }}</p>
    <p><b>Semester:</b> {{ $semester }}</p>

    @isset($name)
        <p style="color:green;">✔ Name variable exists</p>
    @endisset
    
@endsection