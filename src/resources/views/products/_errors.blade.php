{{-- Lista de todos los errores de validación, al principio del formulario --}}
@if ($errors->any())
    <div class="alert alert-danger">
        <p>Revisa los siguientes errores:</p>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
