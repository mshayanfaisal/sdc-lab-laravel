@extends('layouts.app')

@section('title', 'Product Page')

@section('content')
    <h1>{{ $product['name'] }}</h1>

    <p><b>Price:</b> Rs. {{ $product['price'] }}</p>

    @if ($product['available'])
        <p style="color:green;">Product Available</p>
    @else
        <p style="color:red;">Out of Stock</p>
    @endif

    <p>Description: {!! $product['description'] !!}</p>
@endsection