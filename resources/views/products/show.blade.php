@extends('layouts.app')

@section('content')

<h2>{{ $product['title'] }}</h2>

<img src="{{ asset('images/'.$product['image']) }}" width="300">

<p>Prix : {{ $product['price'] }} MAD</p>

<a href="{{ route('products.index') }}">Retour</a>

@endsection