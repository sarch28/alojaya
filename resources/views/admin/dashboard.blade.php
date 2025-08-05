@extends('layouts.admin')

@section('title', 'Panel de Administración')

@section('content')
<link rel="icon" href="{{ asset('images/logo.ico') }}">
<div class="container mt-5">
    <h1 class="display-4 text-center">¡Bienvenido al Panel de Administración!</h1>
    <p class="text-gray-600 mb-4 text-center">Gestiona y controla todos los aspectos del sistema de manera eficiente y sencilla.</p>
    <div class="text-center mt-4">
        <a href="{{ route('admin.reservas.index') }}" class="btn btn-primary m-2">Ir a Reservas</a>
        <a href="{{ route('admin.propiedades.index') }}" class="btn btn-success m-2">Ir Propiedades</a>
        <a href="{{ route('admin.usuarios.index') }}" class="btn btn-secondary m-2">Ir a Usuarios</a>
    </div>
</div>
@endsection