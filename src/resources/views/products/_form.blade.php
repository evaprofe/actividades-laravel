{{-- Campos comunes de create y edit.
     old('campo', valor) muestra lo que escribió el usuario si la validación falló;
     si no, el valor actual del producto (en edit) o nada (en create). --}}
<div class="campo">
    <label for="name">Nombre</label>
    <input type="text" id="name" name="name" value="{{ old('name', $product->name ?? '') }}">
    @error('name')
        <small class="alert alert-danger">{{ $message }}</small>
    @enderror
</div>

<div class="campo">
    <label for="description">Descripción</label>
    <textarea id="description" name="description" rows="4">{{ old('description', $product->description ?? '') }}</textarea>
    @error('description')
        <small class="alert alert-danger">{{ $message }}</small>
    @enderror
</div>

<div class="campo">
    <label for="price">Precio (€)</label>
    <input type="number" id="price" name="price" step="0.01" value="{{ old('price', $product->price ?? '') }}">
    @error('price')
        <small class="alert alert-danger">{{ $message }}</small>
    @enderror
</div>

<div class="campo">
    <label for="stock">Stock</label>
    <input type="number" id="stock" name="stock" value="{{ old('stock', $product->stock ?? '') }}">
    @error('stock')
        <small class="alert alert-danger">{{ $message }}</small>
    @enderror
</div>
