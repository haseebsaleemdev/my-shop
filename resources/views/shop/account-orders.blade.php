@extends('layouts.shop')
@section('title', 'My Orders')

@php use App\Models\Order; use App\Models\StoreSetting; @endphp

@section('content')
<div class="container" style="max-width:860px;padding-top:24px;padding-bottom:44px;">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:18px;">
        <div>
            <h1 class="section-title" style="font-size:26px;">My Orders</h1>
            <p style="margin:2px 0 0;color:var(--ink-muted);font-size:13.5px;">Signed in as {{ auth()->user()->name }} ({{ auth()->user()->email }})</p>
        </div>
        <form action="{{ route('logout') }}" method="POST" style="margin:0;">
            @csrf
            <button type="submit" class="btn btn-outline btn-sm">Sign Out</button>
        </form>
    </div>

    @if($orders->isEmpty())
        <div class="card" style="text-align:center;padding:40px 20px;">
            <p style="color:var(--ink-muted);margin:0 0 14px;">You haven't placed any orders yet.</p>
            <a href="{{ route('shop.index') }}" class="btn btn-primary">Explore Shop</a>
        </div>
    @else
        <div style="display:flex;flex-direction:column;gap:12px;">
            @foreach($orders as $order)
                <div class="card">
                    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;margin-bottom:10px;">
                        <div>
                            <strong>{{ $order->order_number }}</strong>
                            <span style="color:var(--ink-muted);font-size:13px;margin-left:8px;">{{ $order->created_at->format('d M Y') }}</span>
                        </div>
                        <span class="status-pill status-{{ $order->status }}">{{ Order::STATUSES[$order->status] ?? $order->status }}</span>
                    </div>
                    @foreach($order->items as $item)
                        <div class="summary-row" style="font-size:13.5px;">
                            <span>{{ $item->product_name }} &times; {{ $item->quantity }}</span>
                            <span>{{ StoreSetting::money($item->line_total) }}</span>
                        </div>
                    @endforeach
                    <div class="summary-row summary-total" style="font-size:15px;">
                        <span>Total ({{ Order::PAYMENT_METHODS[$order->payment_method] ?? $order->payment_method }})</span>
                        <span>{{ StoreSetting::money($order->total) }}</span>
                    </div>
                </div>
            @endforeach
        </div>
        <div style="margin-top:18px;">{{ $orders->links() }}</div>
    @endif
</div>
@endsection
