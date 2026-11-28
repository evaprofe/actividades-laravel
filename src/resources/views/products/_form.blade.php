{{-- Campos comunes de create y edit. Si $product no existe (create), los campos salen vacíos. --}}
<div class="campo">
    <label for="name">Nombre</label>
    <input type="text" id="name" name="name" value="{{ $product->name ?? '' }}" required>
</div>

<div class="campo">
    <label for="description">Descripción</label>
    <textarea id="description" name="description" rows="4">{{ $product->description ?? '' }}</textarea>
</div>

<div class="campo">
    <label for="price">Precio (€)</label>
    <input type="number" id="price" name="price" step="0.01" min="0" value="{{ $product->price ?? '' }}" required>
</div>

<div class="campo">
    <label for="stock">Stock</label>
    <input type="number" id="stock" name="stock" min="0" value="{{ $product->stock ?? '' }}" required>
</div>
