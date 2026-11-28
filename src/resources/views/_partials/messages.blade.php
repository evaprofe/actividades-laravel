{{-- Mensajes flash del sistema: se muestran una sola vez, tras una redirección --}}
@if (session('success'))
    <div class="flash alert alert-success">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div class="flash alert alert-danger">{{ session('error') }}</div>
@endif
