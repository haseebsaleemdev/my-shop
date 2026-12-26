@extends('layouts.admin')
@section('title', 'Orders Management')

@php use App\Models\Order; use App\Models\StoreSetting; @endphp

@section('content')
<div class="card">
    <form method="GET" style="display:flex;flex-wrap:wrap;gap:10px;align-items:center;">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Search Order #, Name, Phone, City..." class="form-control" style="flex:1;min-width:200px;">
        <select name="status" class="form-control" style="width:auto;min-width:150px;">
            <option value="">All Statuses</option>
            @foreach(Order::STATUSES as $k => $v)
                <option value="{{ $k }}" {{ request('status') === $k ? 'selected' : '' }}>{{ $v }}</option>
            @endforeach
        </select>
        <select name="payment_status" class="form-control" style="width:auto;min-width:150px;">
            <option value="">All Payments</option>
            @foreach(Order::PAYMENT_STATUSES as $k => $v)
                <option value="{{ $k }}" {{ request('payment_status') === $k ? 'selected' : '' }}>{{ $v }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-primary">Filter</button>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline">Reset</a>
    </form>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>City</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Coupon</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td><strong>{{ $order->order_number }}</strong></td>
                        <td>
                            <div>{{ $order->customer_name }}</div>
                            <div style="font-size:12px;color:var(--muted);">{{ $order->customer_phone }}</div>
                        </td>
                        <td>{{ $order->shipping_city }}</td>
                        <td>{{ $order->items->sum('quantity') }}</td>
                        <td><strong>{{ StoreSetting::money($order->total) }}</strong></td>
                        <td>{{ $order->coupon_code ?: '—' }}</td>
                        <td>
                            <div style="font-size:12px;">{{ Order::PAYMENT_METHODS[$order->payment_method] ?? $order->payment_method }}</div>
                            <span class="badge badge-{{ $order->payment_status }}">{{ $order->payment_status }}</span>
                        </td>
                        <td><span class="badge badge-{{ $order->status }}">{{ $order->status }}</span></td>
                        <td style="font-size:12.5px;color:var(--muted);">{{ $order->created_at->format('d M Y, H:i') }}</td>
                        <td><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-primary btn-sm">Manage</a></td>
                    </tr>
                @empty
                    <tr><td colspan="10" style="text-align:center;color:var(--muted);padding:26px;">No orders found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:16px;">{{ $orders->links() }}</div>
</div>
@endsection
