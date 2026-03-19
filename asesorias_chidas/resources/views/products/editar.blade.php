
<form action="{{ route('products.update',$product->id) }}" 
method="POST">
    @csrf
    @method('PUT')
    <input type="text" name="name" value={{$product->name}}
    placeholder="Nombre"><br><br>
    <textarea name="descripcion" placeholder="Descripción">
    {{$product->descripcion}}
    </textarea>
    <br><br>
    <input type="number" step="0.01" name="price" 
    value={{$product->price}}
    placeholder="Precio">
    <br><br>
    <button type="submit">Actualizar</button>
</form>



