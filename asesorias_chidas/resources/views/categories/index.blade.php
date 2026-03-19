@extends('layouts.app')

@section('contenido')

  <div class="container mt-4">
      <h1 class="mb-4">Categorías</h1>
      <a href="{{ route('categories.create') }}" 
      class="btn btn-success mb-3">Crear Nueva Categoría</a>

      <table class="table table-bordered table-striped align-middle 
      text-center">
      <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Activo</th>
                <th>Precio</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
               @foreach($categories as $cat)
               <td>{{ $cat->id }}</td>
               <td>{{ $cat->name }}</td>

               <td>
                    @if($cat->active)
                        <span class="badge bg-success">Sí</span>
                    @else
                        <span class="badge bg-secondary">No</span>
                    @endif
                </td>

                <td>${{ number_format($cat->price, 2) }}</td>
             
                <td>
                    <a href="{{ route('categories.edit',
                     $cat) }}" 
                    class="btn btn-primary btn-sm">Editar</a>
                    <form action="{{ route('categories.destroy', 
                    $cat) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm"
                                onclick="return confirm('¿Estás seguro de eliminar esta categoría?')">Eliminar</button>
                    </form>
                </td>
             
                @endforeach
        </tbody>
    </table>


   </div>

@endsection
