@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')
    <h1>Contact Form</h1>

    <form action="{{ route('contact.submit') }}" method="POST">
        @csrf
        <label>Name:</label><br>
        <input type="text" name="name"><br><br>

        <label>Email:</label><br>
        <input type="email" name="email"><br><br>

        <label>Message:</label><br>
        <textarea name="message"></textarea><br><br>

        <button type="submit">Submit</button>
    </form>
@endsection

@push('styles')
<style>
    input, textarea {
        width: 250px;
        padding: 5px;
    }
</style>
@endpush