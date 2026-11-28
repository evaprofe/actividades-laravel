<nav class="nav">
    <a class="nav__logo" href="{{ route('home') }}">東京 Tokio</a>
    <ul>
        <li><a href="{{ route('home') }}" @class(['activo' => request()->routeIs('home')])>Inicio</a></li>
        <li><a href="{{ route('services') }}" @class(['activo' => request()->routeIs('services')])>Productos</a></li>
        <li><a href="{{ route('contact') }}" @class(['activo' => request()->routeIs('contact')])>Contacto</a></li>
        <li><a href="{{ route('product.index') }}" @class(['activo' => request()->routeIs('product.*')])>Gestión</a></li>
        <li><a href="{{ route('employees.byId') }}" @class(['activo' => request()->routeIs('employees.*')])>Empleados</a></li>
    </ul>
</nav>
