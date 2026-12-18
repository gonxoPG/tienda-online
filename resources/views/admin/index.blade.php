@extends('layouts.app')

@section('title', 'Administración — Atelier Sonoro')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-warning shadow-sm">
                <div class="card-header bg-warning text-dark fw-semibold d-flex align-items-center gap-2">
                    <i class="bi bi-shield-check"></i>
                    <span>Zona de Administración (ruta protegida)</span>
                </div>
                <div class="card-body p-4 p-md-5">
                    <h1 class="h4 fw-bold mb-2">Bienvenido/a, {{ $user->name }}</h1>
                    <p class="text-secondary mb-4">
                        Has accedido correctamente a <code>/admin</code> porque estás autenticado y tu rol es
                        <span class="badge text-bg-dark">{{ $user->role }}</span>.
                        Cualquier usuario con rol <code>customer</code> recibe un error HTTP 403 al intentar entrar aquí.
                    </p>

                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('account.show') }}" class="btn btn-outline-dark">Volver a mi cuenta</a>
                        <a href="{{ route('products.index') }}" class="btn btn-dark">Ver catálogo</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
