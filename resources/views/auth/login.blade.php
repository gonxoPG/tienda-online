@extends('layouts.app')

@section('title', 'Iniciar sesión — Atelier Sonoro')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4 p-md-5">
                    <h1 class="h4 fw-bold mb-1">Iniciar sesión</h1>
                    <p class="text-muted small mb-4">Accede con tu correo y contraseña.</p>

                    <form method="POST" action="{{ route('login') }}" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">Correo electrónico</label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                class="form-control @error('email') is-invalid @enderror"
                                required
                                autofocus
                                autocomplete="email"
                            >
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Contraseña</label>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                required
                                autocomplete="current-password"
                            >
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4 form-check">
                            <input
                                type="checkbox"
                                class="form-check-input"
                                id="remember"
                                name="remember"
                                value="1"
                                @checked(old('remember'))
                            >
                            <label class="form-check-label small" for="remember">Recordar sesión</label>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-dark">Entrar</button>
                        </div>
                    </form>

                    <hr class="my-4">

                    <p class="text-center small text-muted mb-0">
                        ¿No tienes cuenta todavía?
                        <a href="{{ route('register') }}" class="text-decoration-none fw-semibold">Regístrate aquí</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
