@extends('layouts.app')

@section('title', 'Carrito — Atelier Sonoro')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h2 mb-1">Tu carrito</h1>
            <p class="text-muted mb-0">
                {{ $lineCount }} {{ $lineCount === 1 ? 'producto distinto' : 'productos distintos' }}
            </p>
        </div>
        <a href="{{ route('products.index') }}" class="btn btn-outline-dark btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Seguir comprando
        </a>
    </div>

    @if ($items->isEmpty())
        <div class="card border-0 shadow-sm text-center py-5">
            <div class="card-body">
                <i class="bi bi-cart-x display-4 text-secondary d-block mb-3"></i>
                <h2 class="h5">Tu carrito está vacío</h2>
                <p class="text-muted mb-3">Explora nuestro catálogo para añadir cañas, boquillas, partituras o accesorios.</p>
                <a href="{{ route('products.index') }}" class="btn btn-dark">Ver catálogo</a>
            </div>
        </div>
    @else
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Producto</th>
                                    <th class="text-end">Precio</th>
                                    <th style="width: 170px;">Cantidad</th>
                                    <th class="text-end">Subtotal</th>
                                    <th class="text-end">Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($items as $item)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <img
                                                    src="{{ $item->product->imageUrl() }}"
                                                    alt="{{ $item->product->name }}"
                                                    class="rounded border bg-white"
                                                    style="width: 56px; height: 56px; object-fit: cover;"
                                                >
                                                <div>
                                                    <a href="{{ route('products.show', $item->product) }}" class="fw-semibold text-dark text-decoration-none">
                                                        {{ $item->product->name }}
                                                    </a>
                                                    <div class="small text-muted">
                                                        {{ $item->product->category->name }} · Stock: {{ $item->product->stock }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-end text-nowrap">
                                            {{ number_format((float) $item->product->price, 2, ',', '.') }} &euro;
                                        </td>
                                        <td>
                                            <form method="POST" action="{{ route('cart.update', $item->product) }}" class="d-flex gap-1">
                                                @csrf
                                                @method('PATCH')
                                                <input
                                                    type="number"
                                                    name="quantity"
                                                    value="{{ $item->quantity }}"
                                                    min="1"
                                                    max="{{ max(1, $item->product->stock) }}"
                                                    class="form-control form-control-sm text-center"
                                                    aria-label="Cantidad de {{ $item->product->name }}"
                                                >
                                                <button type="submit" class="btn btn-outline-dark btn-sm" title="Actualizar cantidad">
                                                    <i class="bi bi-arrow-repeat"></i>
                                                </button>
                                            </form>
                                        </td>
                                        <td class="text-end fw-semibold text-nowrap">
                                            {{ number_format($item->subtotal, 2, ',', '.') }} &euro;
                                        </td>
                                        <td class="text-end">
                                            <form method="POST" action="{{ route('cart.destroy', $item->product) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm" title="Eliminar producto">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer bg-white d-flex justify-content-end py-3">
                        <form method="POST" action="{{ route('cart.clear') }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-x-circle me-1"></i> Vaciar carrito
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h2 class="h5 fw-bold mb-3">Resumen del pedido</h2>

                        <div class="d-flex justify-content-between mb-2 text-muted">
                            <span>Líneas</span>
                            <span>{{ $lineCount }}</span>
                        </div>
                        <div class="d-flex justify-content-between border-top pt-3 mb-4 fs-5 fw-bold">
                            <span>Total</span>
                            <span>{{ number_format($total, 2, ',', '.') }} &euro;</span>
                        </div>

                        <form method="POST" action="{{ route('checkout.store') }}" class="d-grid">
                            @csrf
                            <button type="submit" class="btn btn-dark btn-lg">
                                <i class="bi bi-bag-check me-1"></i> Confirmar pedido
                            </button>
                        </form>

                        @guest
                            <p class="small text-muted mt-3 mb-0">
                                <i class="bi bi-info-circle me-1"></i>
                                Para confirmar el pedido deberás iniciar sesión. Tu carrito actual se conservará automáticamente.
                            </p>
                        @endguest
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection
