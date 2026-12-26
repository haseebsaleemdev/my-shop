@extends('layouts.admin')
@section('title', 'Dashboard Overview')

@php use App\Models\Order; use App\Models\StoreSetting; @endphp

@section('content')
<div class="kpi-grid">
    <div class="kpi-card">
        <div class="kpi-label">Total Revenue</div>
        <div class="kpi-value">{{ StoreSetting::money($totalRevenue) }}</div>
        <div class="kpi-sub">Excluding cancelled orders</div>
    </div>
    <div class="kpi-card">
        <div class="kpi-label">Total Orders</div>
        <div class="kpi-value">{{ $totalOrders }}</div>
        <div class="kpi-sub">{{ $todayOrders }} placed today</div>
    </div>
    <div class="kpi-card">
        <div class="kpi-label">Pending Orders</div>
        <div class="kpi-value" style="color:var(--warning);">{{ $pendingOrders }}</div>
        <div class="kpi-sub"><a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" style="text-decoration:underline;">Review pending &rarr;</a></div>
    </div>
    <div class="kpi-card">
        <div class="kpi-label">Products & Sales</div>
        <div class="kpi-value">{{ $totalProducts }}</div>
        <div class="kpi-sub">{{ $onSaleCount }} on sale &bull; {{ $activeCoupons }} active coupons</div>
    </div>
</div>

{{-- Order Status Pills --}}
<div class="card">
    <div class="card-head">
        <h2 class="card-title">Order Pipeline</h2>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline btn-sm">Manage All Orders</a>
    </div>
    <div style="display:flex;flex-wrap:wrap;gap:10px;">
        @foreach(Order::STATUSES as $key => $label)
            <a href="{{ route('admin.orders.index', ['status' => $key]) }}" style="flex:1;min-width:130px;background:#FAFAF8;border:1px solid var(--border);border-radius:12px;padding:12px 14px;">
                <span class="badge badge-{{ $key }}">{{ $label }}</span>
                <div style="font-size:22px;font-weight:700;margin-top:6px;">{{ $statusCounts[$key] ?? 0 }}</div>
            </a>
        @endforeach
    </div>
</div>

{{-- Recent Orders --}}
<div class="card">
    <div class="card-head">
        <h2 class="card-title">Recent Orders</h2>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline btn-sm">View All</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>City</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentOrders as $order)
                    <tr>
                        <td><strong>{{ $order->order_number }}</strong></td>
                        <td>
                            <div>{{ $order->customer_name }}</div>
                            <div style="font-size:12px;color:var(--muted);">{{ $order->customer_phone }}</div>
                        </td>
                        <td>{{ $order->shipping_city }}</td>
                        <td>{{ $order->items->sum('quantity') }}</td>
                        <td><strong>{{ StoreSetting::money($order->total) }}</strong></td>
                        <td>
                            <div style="font-size:12px;">{{ Order::PAYMENT_METHODS[$order->payment_method] ?? $order->payment_method }}</div>
                            <span class="badge badge-{{ $order->payment_status }}">{{ $order->payment_status }}</span>
                        </td>
                        <td><span class="badge badge-{{ $order->status }}">{{ $order->status }}</span></td>
                        <td style="font-size:12.5px;color:var(--muted);">{{ $order->created_at->format('d M, H:i') }}</td>
                        <td><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-outline btn-sm">View</a></td>
                    </tr>
                @empty
                    <tr><td colspan="9" style="text-align:center;color:var(--muted);padding:24px;">No orders yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Low Stock Alerts --}}
@if($lowStockProducts->isNotEmpty())
<div class="card">
    <div class="card-head">
        <h2 class="card-title">Low Stock Alerts (&le; 10 left)</h2>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline btn-sm">Manage Inventory</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Product</th><th>SKU</th><th>Price</th><th>Stock</th><th></th></tr></thead>
            <tbody>
                @foreach($lowStockProducts as $p)
                    <tr>
                        <td><strong>{{ $p->name }}</strong></td>
                        <td>{{ $p->sku }}</td>
                        <td>{{ StoreSetting::money($p->effective_price) }}</td>
                        <td><span class="badge badge-unpaid">{{ $p->stock }} left</span></td>
                        <td><a href="{{ route('admin.products.edit', $p) }}" class="btn btn-outline btn-sm">Restock</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
