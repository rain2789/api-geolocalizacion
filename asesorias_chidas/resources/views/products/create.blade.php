@extends(view: 'layouts.app')


@section('titulo')
Nuevo Producto
@endsection

@section('contenido')
<h1>Nuevo Producto</h1>
<a href="{{ route('products.index') }}">Regresar</a>


<form action="{{ route('products.store') }}" method="POST">
    @csrf
    <input type="text" name="name" placeholder="Nombre"><br><br>
    <textarea name="descripcion" placeholder="Descripción"></textarea>
    <br><br>
    <input type="number" step="0.01" name="price" placeholder="Precio"><br><br>
    <button type="submit">Guardar</button>
</form>
@endsection


