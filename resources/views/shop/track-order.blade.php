@extends('layouts.shop')
@section('title', 'Track Order')

@php use App\Models\Order; use App\Models\StoreSetting; @endphp

@section('content')
<div class="container" style="max-width:720px;padding-top:24px;padding-bottom:44px;">
    <h1 class="section-title" style="font-size:26px;margin-bottom:6px;">Track Your Order</h1>
    <p style="color:var(--ink-muted);margin:0 0 16px;">Enter your Order Number (e.g. ORD-20261226-1001) to view real-time delivery status.</p>

    <form action="{{ route('order.track') }}" method="GET" class="card" style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:18px;">
        <input
            type="text"
            name="order_number"
            value="{{ request('order_number') }}"
            placeholder="ORD-XXXXXXXX-XXXX"
            required
            class="form-control"
            style="flex:1;min-width:200px;text-transform:uppercase;"
        >
        <button type="submit" class="btn btn-primary">Track Now</button>
    </form>

    @if($searched && ! $order)
        <div class="flash-toast flash-error">No order found with that number. Please check and try again.</div>
    @endif

    @if($order)
        <div class="card">
            <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;padding-bottom:14px;border-bottom:1px solid var(--border);">
                <div>
                    <div style="font-size:12px;color:var(--ink-muted);">ORDER NUMBER</div>
                    <strong style="font-size:18px;">{{ $order->order_number }}</strong>
                </div>
                <span class="status-pill status-{{ $order->status }}">{{ Order::STATUSES[$order->status] ?? $order->status }}</span>
            </div>

            <div style="padding:14px 0;border-bottom:1px solid var(--border);font-size:14px;">
                <div><strong>{{ $order->customer_name }}</strong> &bull; {{ $order->customer_phone }}</div>
                <div style="color:var(--ink-muted);">{{ $order->shipping_address }}, {{ $order->shipping_city }}</div>
                <div style="color:var(--ink-muted);margin-top:4px;">Placed on {{ $order->created_at->format('d M Y, h:i A') }} &bull; {{ Order::PAYMENT_METHODS[$order->payment_method] ?? $order->payment_method }}</div>
            </div>

            <div style="padding:14px 0;">
                @foreach($order->items as $item)
                    <div class="summary-row">
                        <span>{{ $item->product_name }} &times; {{ $item->quantity }}</span>
                        <strong>{{ StoreSetting::money($item->line_total) }}</strong>
                    </div>
                @endforeach
                <div class="summary-row summary-total">
                    <span>Total</span>
                    <span>{{ StoreSetting::money($order->total) }}</span>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
