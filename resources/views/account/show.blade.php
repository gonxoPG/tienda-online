@extends('layouts.app')

@section('title', 'Mi cuenta — Atelier Sonoro')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4 p-md-5">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                        <div>
                            <h1 class="h3 fw-bold mb-1">Área de usuario</h1>
                            <p class="text-muted mb-0">Tus datos básicos de perfil</p>
                        </div>
                        <span class="badge {{ $user->isAdmin() ? 'text-bg-warning text-dark' : 'text-bg-secondary' }} fs-6">
                            Rol: {{ $user->role }}
                        </span>
                    </div>

                    <dl class="row mb-4">
                        <dt class="col-sm-4 text-muted">Nombre</dt>
                        <dd class="col-sm-8 fw-semibold">{{ $user->name }}</dd>

                        <dt class="col-sm-4 text-muted">Correo electrónico</dt>
                        <dd class="col-sm-8">{{ $user->email }}</dd>

                        <dt class="col-sm-4 text-muted">Miembro desde</dt>
                        <dd class="col-sm-8">{{ $user->created_at->format('d/m/Y H:i') }}</dd>
                    </dl>

                    <div class="d-flex flex-wrap gap-2 pt-3 border-top">
                        <a href="{{ route('orders.index') }}" class="btn btn-dark">
                            <i class="bi bi-receipt me-1"></i> Mis pedidos
                        </a>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-dark">
                            <i class="bi bi-shop me-1"></i> Ir al catálogo
                        </a>

                        @if ($user->isAdmin())
                            <a href="{{ route('admin.index') }}" class="btn btn-warning">
                                <i class="bi bi-shield-lock me-1"></i> Ir al panel de administración
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
