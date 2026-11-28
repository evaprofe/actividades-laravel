@extends('landing.layouts.landing')

@section('title', $titulo)

@section('content')
    <h1>{{ $titulo }}</h1>

    <nav class="filtros">
        <a href="{{ route('employees.byId') }}">Por ID</a> ·
        <a href="{{ route('employees.byLastName') }}">Por apellidos</a> ·
        <a href="{{ route('employees.starts') }}">Apellido por A</a> ·
        <a href="{{ route('employees.born') }}">Nacidos en 1990</a>
    </nav>

    @if ($employees->isEmpty())
        <p>No hay empleados que cumplan el criterio.</p>
    @else
        <table class="tabla">
            <caption>Total: {{ $employees->count() }} empleados</caption>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Apellidos</th>
                    <th>Nombre</th>
                    <th>Edad</th>
                    <th>Fecha de contratación</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($employees as $employee)
                    <tr>
                        <td>{{ $employee->emp_id }}</td>
                        <td>{{ $employee->emp_lastname }}</td>
                        <td>{{ $employee->emp_firstname }}</td>
                        <td>{{ $employee->emp_birth_date->age }}</td>
                        <td>{{ $employee->emp_hire_date->format('Y-m-d') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
