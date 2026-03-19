@extends('layouts.app')

@section('titulo')
Mostrar Producto
@endsection

@section('contenido')
<h1>Mostrar Producto</h1>
<a href="{{ route('products.index') }}">Regresar</a>

<h1>Producto {{ $product->name}} </h1>
<p>{{ $product->id}} </p>
<p>{{ $product->descripcion}} </p>
<p>{{ $product->price}} </p>

@endsection


