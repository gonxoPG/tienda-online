@extends('layouts.app')

@section('title', $product->name . ' — Atelier Sonoro')

@section('content')
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('products.index') }}" class="text-decoration-none">Catálogo</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('products.index', ['category' => $product->category->slug]) }}" class="text-decoration-none">
                    {{ $product->category->name }}
                </a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="card border-0 shadow-sm overflow-hidden">
        <div class="row g-0">
            <div class="col-md-5 bg-white d-flex align-items-center justify-content-center p-4 border-end">
                <img
                    src="{{ $product->imageUrl() }}"
                    class="img-fluid rounded"
                    alt="{{ $product->name }}"
                    style="max-height: 420px; object-fit: contain;"
                >
            </div>
            <div class="col-md-7">
                <div class="card-body p-4 p-lg-5 d-flex flex-column h-100">
                    <div class="mb-2">
                        <a href="{{ route('products.index', ['category' => $product->category->slug]) }}"
                           class="badge text-bg-warning text-dark text-decoration-none">
                            {{ $product->category->name }}
                        </a>
                    </div>

                    <h1 class="h2 fw-bold mb-3">{{ $product->name }}</h1>

                    <div class="d-flex flex-wrap align-items-center gap-3 mb-4">
                        <span class="display-6 fw-bold text-dark mb-0">
                            {{ number_format((float) $product->price, 2, ',', '.') }} &euro;
                        </span>

                        @if ($product->stock > 0)
                            <span class="badge text-bg-success fs-6 fw-normal">
                                <i class="bi bi-check-circle me-1"></i>
                                En stock ({{ $product->stock }} {{ $product->stock === 1 ? 'unidad disponible' : 'unidades disponibles' }})
                            </span>
                        @else
                            <span class="badge text-bg-danger fs-6 fw-normal">
                                <i class="bi bi-x-circle me-1"></i>
                                Agotado
                            </span>
                        @endif
                    </div>

                    <div class="mb-4">
                        <h2 class="h6 text-uppercase text-muted fw-semibold">Descripción</h2>
                        <p class="card-text text-secondary mb-0">
                            {{ $product->description ?: 'Este producto todavía no tiene descripción detallada.' }}
                        </p>
                    </div>

                    <div class="mb-4">
                        @if ($product->stock > 0)
                            <form method="POST" action="{{ route('cart.store') }}" class="row g-2 align-items-center">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <div class="col-auto">
                                    <label for="quantity" class="visually-hidden">Cantidad</label>
                                    <input
                                        type="number"
                                        id="quantity"
                                        name="quantity"
                                        value="{{ old('quantity', 1) }}"
                                        min="1"
                                        max="{{ $product->stock }}"
                                        class="form-control @error('quantity') is-invalid @enderror"
                                        style="width: 90px;"
                                    >
                                </div>
                                <div class="col-auto">
                                    <button type="submit" class="btn btn-dark">
                                        <i class="bi bi-cart-plus me-1"></i> Añadir al carrito
                                    </button>
                                </div>
                                @error('quantity')
                                    <div class="col-12 text-danger small">{{ $message }}</div>
                                @enderror
                            </form>
                        @else
                            <button type="button" class="btn btn-secondary" disabled>
                                <i class="bi bi-cart-x me-1"></i> Producto agotado
                            </button>
                        @endif
                    </div>

                    <div class="mt-auto pt-3 border-top d-flex flex-wrap gap-2">
                        <a href="{{ route('products.index') }}" class="btn btn-outline-dark">
                            <i class="bi bi-arrow-left me-1"></i> Volver al catálogo
                        </a>
                        <a href="{{ route('products.index', ['category' => $product->category->slug]) }}" class="btn btn-outline-secondary">
                            Más en {{ $product->category->name }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
