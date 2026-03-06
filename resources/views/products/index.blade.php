@extends('layouts.app')

@section('content')

<h2>Liste des Produits</h2>

<div class="row">

@foreach($products as $product)

<div class="col-md-4">

<x-product-card :product="$product"/>

</div>

@endforeach

</div>

@endsection