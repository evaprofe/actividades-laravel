<nav class="nav">
    <a class="nav__logo" href="{{ route('home') }}">東京 Tokio</a>
    <ul>
        <li><a href="{{ route('home') }}" @class(['activo' => request()->routeIs('home')])>Inicio</a></li>
        <li><a href="{{ route('services') }}" @class(['activo' => request()->routeIs('services')])>Productos</a></li>
        <li><a href="{{ route('contact') }}" @class(['activo' => request()->routeIs('contact')])>Contacto</a></li>
        <li><a href="{{ route('product.index') }}" @class(['activo' => request()->routeIs('product.*')])>Gestión</a></li>
        <li><a href="{{ route('employees.byId') }}" @class(['activo' => request()->routeIs('employees.*')])>Empleados</a></li>
    </ul>

    {{-- Actividad 11: zona de usuario --}}
    <div class="nav__usuario">
        @auth
            <span>{{ auth()->user()->name }}@if (auth()->user()->isAdmin()) <em>(admin)</em>@endif</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Cerrar sesión</button>
            </form>
        @endauth

        @guest
            <a href="{{ route('login') }}">Iniciar sesión</a>
            <a href="{{ route('register') }}">Registrarse</a>
        @endguest
    </div>
</nav>
