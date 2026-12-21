@extends('layouts.app')

@section('title', 'Pedido #' . $order->id . ' — Atelier Sonoro')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h2 mb-1">Pedido #{{ $order->id }}</h1>
            <p class="text-muted mb-0">Realizado el {{ $order->created_at->format('d/m/Y H:i') }}</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge {{ $order->statusBadgeClass() }} fs-6">
                {{ $order->statusLabel() }}
            </span>
            <a href="{{ route('orders.index') }}" class="btn btn-outline-dark btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Mis pedidos
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Producto</th>
                        <th class="text-end">Precio unitario</th>
                        <th class="text-center">Cantidad</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->items as $item)
                        <tr>
                            <td>
                                @if ($item->product)
                                    <a href="{{ route('products.show', $item->product) }}" class="fw-semibold text-dark text-decoration-none">
                                        {{ $item->product_name }}
                                    </a>
                                @else
                                    <span class="fw-semibold">{{ $item->product_name }}</span>
                                @endif
                            </td>
                            <td class="text-end">{{ number_format((float) $item->unit_price, 2, ',', '.') }} &euro;</td>
                            <td class="text-center">{{ $item->quantity }}</td>
                            <td class="text-end fw-semibold">
                                {{ number_format($item->subtotal(), 2, ',', '.') }} &euro;
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-light">
                    <tr>
                        <th colspan="3" class="text-end fs-5">Total del pedido</th>
                        <th class="text-end fs-5">{{ number_format((float) $order->total, 2, ',', '.') }} &euro;</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    @if ($order->canBeCancelled())
        <div class="d-flex justify-content-end">
            <form method="POST" action="{{ route('orders.cancel', $order) }}">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-outline-danger">
                    <i class="bi bi-x-circle me-1"></i> Cancelar pedido y devolver stock
                </button>
            </form>
        </div>
    @endif
@endsection
