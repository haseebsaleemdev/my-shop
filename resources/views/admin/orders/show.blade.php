@extends('layouts.admin')
@section('title', 'Order '.$order->order_number)

@php use App\Models\Order; use App\Models\StoreSetting; @endphp

@section('content')
<div class="no-print" style="display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:14px;flex-wrap:wrap;">
    <a href="{{ route('admin.orders.index') }}" class="btn btn-outline btn-sm">&larr; Back to Orders</a>
    <button type="button" onclick="window.print()" class="btn btn-primary btn-sm">Print Invoice</button>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:16px;">
    <div class="card">
        <div class="card-head">
            <h2 class="card-title">Customer & Shipping</h2>
            <span class="badge badge-{{ $order->status }}">{{ Order::STATUSES[$order->status] ?? $order->status }}</span>
        </div>
        <p style="margin:0 0 6px;"><strong>{{ $order->customer_name }}</strong></p>
        <p style="margin:0 0 4px;color:var(--muted);">Phone: {{ $order->customer_phone }}</p>
        <p style="margin:0 0 4px;color:var(--muted);">Email: {{ $order->customer_email }}</p>
        <p style="margin:8px 0 4px;">{{ $order->shipping_address }}, {{ $order->shipping_city }}</p>
        @if($order->notes)
            <p style="margin:8px 0 0;background:#FAFAF8;padding:10px;border-radius:8px;font-size:13px;"><strong>Note:</strong> {{ $order->notes }}</p>
        @endif
    </div>

    <div class="card no-print">
        <h2 class="card-title" style="margin-bottom:12px;">Update Order Status</h2>
        <form action="{{ route('admin.orders.status', $order) }}" method="POST">
            @csrf
            @method('PATCH')
            <div class="form-group">
                <label class="form-label">Order Status</label>
                <select name="status" class="form-control">
                    @foreach(Order::STATUSES as $k => $v)
                        <option value="{{ $k }}" {{ $order->status === $k ? 'selected' : '' }}>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Payment Status ({{ Order::PAYMENT_METHODS[$order->payment_method] ?? $order->payment_method }})</label>
                <select name="payment_status" class="form-control">
                    @foreach(Order::PAYMENT_STATUSES as $k => $v)
                        <option value="{{ $k }}" {{ $order->payment_status === $k ? 'selected' : '' }}>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Save Status</button>
        </form>
    </div>
</div>

<div class="card">
    <h2 class="card-title" style="margin-bottom:12px;">Order Items</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>SKU</th>
                    <th>Original</th>
                    <th>Sale / Unit</th>
                    <th>Qty</th>
                    <th>Line Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td><strong>{{ $item->product_name }}</strong></td>
                        <td>{{ $item->product_sku ?: '—' }}</td>
                        <td>{{ StoreSetting::money($item->original_price) }}</td>
                        <td>{{ StoreSetting::money($item->unit_price) }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td><strong>{{ StoreSetting::money($item->line_total) }}</strong></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div style="max-width:340px;margin-left:auto;margin-top:16px;padding-top:12px;border-top:1px solid var(--border);">
        <div style="display:flex;justify-content:space-between;padding:4px 0;"><span>Subtotal</span><span>{{ StoreSetting::money($order->subtotal) }}</span></div>
        @if($order->product_discount_total > 0)
            <div style="display:flex;justify-content:space-between;padding:4px 0;color:var(--success);"><span>Product Sale Savings</span><span>-{{ StoreSetting::money($order->product_discount_total) }}</span></div>
        @endif
        @if($order->coupon_discount > 0)
            <div style="display:flex;justify-content:space-between;padding:4px 0;color:var(--success);"><span>Coupon ({{ $order->coupon_code }})</span><span>-{{ StoreSetting::money($order->coupon_discount) }}</span></div>
        @endif
        <div style="display:flex;justify-content:space-between;padding:4px 0;"><span>Delivery</span><span>{{ $order->shipping_cost > 0 ? StoreSetting::money($order->shipping_cost) : 'FREE' }}</span></div>
        <div style="display:flex;justify-content:space-between;padding:8px 0 0;margin-top:6px;border-top:1px solid var(--border);font-size:17px;font-weight:700;">
            <span>Grand Total</span>
            <span>{{ StoreSetting::money($order->total) }}</span>
        </div>
    </div>
</div>
@endsection
