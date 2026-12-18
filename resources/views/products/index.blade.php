@extends('layouts.app')

@section('title', 'Catálogo — Atelier Sonoro')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h2 mb-1">Catálogo para músicos</h1>
            <p class="text-muted mb-0">
                Mostrando {{ $products->count() }} de {{ $products->total() }} {{ $products->total() === 1 ? 'producto' : 'productos' }}
            </p>
        </div>

        <form action="{{ route('products.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-auto">
                <select name="category" class="form-select form-select-sm" aria-label="Filtrar por categoría" onchange="this.form.submit()">
                    <option value="">Todas las categorías</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->slug }}" @selected($selectedCategory === $category->slug)>
                            {{ $category->name }} ({{ $category->products_count }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <input
                    type="search"
                    name="search"
                    value="{{ $search }}"
                    class="form-control form-control-sm"
                    placeholder="Buscar por nombre..."
                    aria-label="Buscar por nombre"
                >
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-dark btn-sm">Filtrar</button>
                @if ($selectedCategory || $search !== '')
                    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm">Limpiar</a>
                @endif
            </div>
        </form>
    </div>

    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('products.index', array_filter(['search' => $search !== '' ? $search : null])) }}"
           class="btn btn-sm {{ ! $selectedCategory ? 'btn-dark' : 'btn-outline-dark' }}">
            Todas
        </a>
        @foreach ($categories as $category)
            <a href="{{ route('products.index', array_filter(['category' => $category->slug, 'search' => $search !== '' ? $search : null])) }}"
               class="btn btn-sm {{ $selectedCategory === $category->slug ? 'btn-dark' : 'btn-outline-dark' }}">
                {{ $category->name }}
                <span class="badge {{ $selectedCategory === $category->slug ? 'text-bg-warning' : 'text-bg-secondary' }} ms-1">
                    {{ $category->products_count }}
                </span>
            </a>
        @endforeach
    </div>

    @if ($products->isEmpty())
        <div class="card border-0 shadow-sm text-center py-5">
            <div class="card-body">
                <i class="bi bi-music-note-list display-4 text-secondary d-block mb-3"></i>
                <h2 class="h5">No se encontraron productos</h2>
                <p class="text-muted mb-3">Prueba a cambiar la categoría o el término de búsqueda.</p>
                <a href="{{ route('products.index') }}" class="btn btn-dark">Ver todo el catálogo</a>
            </div>
        </div>
    @else
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
            @foreach ($products as $product)
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm product-card">
                        <a href="{{ route('products.show', $product) }}" class="text-decoration-none">
                            <img
                                src="{{ $product->imageUrl() }}"
                                class="card-img-top product-card-img bg-white"
                                alt="{{ $product->name }}"
                            >
                        </a>
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-2 gap-2">
                                <a href="{{ route('products.index', ['category' => $product->category->slug]) }}"
                                   class="badge text-bg-light border text-dark text-decoration-none position-relative z-2">
                                    {{ $product->category->name }}
                                </a>
                                @if ($product->stock === 0)
                                    <span class="badge text-bg-danger">Agotado</span>
                                @endif
                            </div>

                            <h2 class="h6 card-title mb-2">
                                <a href="{{ route('products.show', $product) }}" class="text-decoration-none text-dark stretched-link">
                                    {{ $product->name }}
                                </a>
                            </h2>

                            <div class="mt-auto pt-2 d-flex justify-content-between align-items-center">
                                <span class="fs-5 fw-bold text-dark">
                                    {{ number_format((float) $product->price, 2, ',', '.') }} &euro;
                                </span>
                                <span class="small text-primary fw-semibold">
                                    Ver ficha <i class="bi bi-arrow-right"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if ($products->hasPages())
            <div class="mt-5 d-flex justify-content-center">
                {{ $products->links() }}
            </div>
        @endif
    @endif
@endsection
