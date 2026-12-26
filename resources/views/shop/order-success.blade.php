@extends('layouts.shop')
@section('title', 'Order Confirmed')

@php use App\Models\Order; use App\Models\StoreSetting; @endphp

@section('content')
<div class="container" style="max-width:680px;padding-top:28px;padding-bottom:44px;">
    <div class="card" style="text-align:center;padding:30px 22px;">
        <div style="width:56px;height:56px;border-radius:999px;background:var(--success-soft);color:var(--success);display:inline-flex;align-items:center;justify-content:center;font-size:26px;font-weight:700;margin-bottom:12px;">
            &#10003;
        </div>
        <h1 style="font-family:var(--font-serif);margin:0 0 6px;font-size:28px;">Thank You for Your Order!</h1>
        <p style="color:var(--ink-muted);margin:0 0 18px;">
            Your order <strong style="color:var(--ink);">{{ $order->order_number }}</strong> has been received and is being prepared.
        </p>

        <div style="background:var(--bg);border:1px solid var(--border);border-radius:14px;padding:14px;text-align:left;margin-bottom:18px;">
            <div class="summary-row"><span style="color:var(--ink-muted);">Customer</span><strong>{{ $order->customer_name }}</strong></div>
            <div class="summary-row"><span style="color:var(--ink-muted);">Phone</span><span>{{ $order->customer_phone }}</span></div>
            <div class="summary-row"><span style="color:var(--ink-muted);">Delivery</span><span>{{ $order->shipping_address }}, {{ $order->shipping_city }}</span></div>
            <div class="summary-row"><span style="color:var(--ink-muted);">Payment</span><span>{{ Order::PAYMENT_METHODS[$order->payment_method] ?? $order->payment_method }}</span></div>
            <div class="summary-row summary-total"><span>Total Payable</span><span>{{ StoreSetting::money($order->total) }}</span></div>
        </div>

        <div style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap;">
            <a href="{{ route('order.track', ['order_number' => $order->order_number]) }}" class="btn btn-primary">Track Order</a>
            <a href="{{ route('shop.index') }}" class="btn btn-outline">Continue Shopping</a>
        </div>
    </div>
</div>
@endsection
