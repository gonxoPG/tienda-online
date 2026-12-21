@extends('layouts.app')

@section('title', 'Mis pedidos — Atelier Sonoro')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h2 mb-1">Mis pedidos</h1>
            <p class="text-muted mb-0">Historial de pedidos realizados con tu cuenta</p>
        </div>
        <a href="{{ route('account.show') }}" class="btn btn-outline-dark btn-sm">
            <i class="bi bi-person me-1"></i> Volver a mi cuenta
        </a>
    </div>

    @if ($orders->isEmpty())
        <div class="card border-0 shadow-sm text-center py-5">
            <div class="card-body">
                <i class="bi bi-receipt display-4 text-secondary d-block mb-3"></i>
                <h2 class="h5">Todavía no has realizado ningún pedido</h2>
                <p class="text-muted mb-3">Añade productos al carrito para crear tu primer pedido.</p>
                <a href="{{ route('products.index') }}" class="btn btn-dark">Explorar catálogo</a>
            </div>
        </div>
    @else
        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Pedido</th>
                            <th>Fecha</th>
                            <th>Estado</th>
                            <th class="text-center">Líneas</th>
                            <th class="text-end">Total</th>
                            <th class="text-end">Detalle</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td class="fw-semibold">#{{ $order->id }}</td>
                                <td class="text-muted">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <span class="badge {{ $order->statusBadgeClass() }}">
                                        {{ $order->statusLabel() }}
                                    </span>
                                </td>
                                <td class="text-center">{{ $order->items_count }}</td>
                                <td class="text-end fw-semibold">
                                    {{ number_format((float) $order->total, 2, ',', '.') }} &euro;
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('orders.show', $order) }}" class="btn btn-outline-dark btn-sm">
                                        Ver pedido
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        @if ($orders->hasPages())
            <div class="mt-4 d-flex justify-content-center">
                {{ $orders->links() }}
            </div>
        @endif
    @endif
@endsection
