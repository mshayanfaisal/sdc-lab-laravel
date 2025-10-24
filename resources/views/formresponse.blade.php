@extends('layouts.app')

@section('title', 'Form Response')

@section('content')
    <h1>Form Response</h1>

    @isset($status)
    <p>Status: <b>{{ $status }}</b></p>

    @if($status == 'Form submitted successfully!')
        <h3>Submitted Data:</h3>
        <ul>
            <li>Name: {{ $name }}</li>
            <li>Email: {{ $email }}</li>
            <li>Message: {{ $message }}</li>
        </ul>
    @endif

    @else
    <p>Status: <b>Please fill the form</b></p>
@endisset
@endsection

@push('scripts')
<script>
    console.log("Form Response Page Loaded");
</script>
@endpush