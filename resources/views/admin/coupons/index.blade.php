@extends('layouts.admin')
@section('title', 'Sales & Coupons')

@php use App\Models\StoreSetting; @endphp

@section('content')
{{-- Bulk Flash Sale Manager --}}
<div class="card">
    <div class="card-head">
        <div>
            <h2 class="card-title">Bulk Flash Sale Manager</h2>
            <p style="margin:3px 0 0;font-size:13px;color:var(--muted);">Currently <strong>{{ $onSaleCount }}</strong> products are on active sale. Apply or clear % discounts in one click.</p>
        </div>
    </div>

    <form action="{{ route('admin.sales.bulk-apply') }}" method="POST" class="form-grid" style="align-items:end;">
        @csrf
        <div class="form-group" style="margin:0;">
            <label class="form-label">Target Category</label>
            <select name="category_id" class="form-control">
                <option value="">All Products</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group" style="margin:0;">
            <label class="form-label">Discount % *</label>
            <input type="number" name="discount_percent" min="1" max="90" value="20" required class="form-control">
        </div>
        <div class="form-group" style="margin:0;">
            <label class="form-label">Sale Ends At (Optional)</label>
            <input type="datetime-local" name="sale_ends_at" class="form-control">
        </div>
        <div class="form-group" style="margin:0;">
            <label class="form-label">Badge Label</label>
            <input type="text" name="badge" placeholder="Flash Sale" class="form-control">
        </div>
        <div style="display:flex;gap:8px;">
            <button type="submit" class="btn btn-sale">Apply Sale</button>
        </div>
    </form>

    <form action="{{ route('admin.sales.bulk-clear') }}" method="POST" style="margin-top:12px;" onsubmit="return confirm('Clear all active product sales?');">
        @csrf
        <button type="submit" class="btn btn-outline btn-sm">Clear All Active Product Sales</button>
    </form>
</div>

{{-- Create Coupon --}}
<div class="card">
    <h2 class="card-title" style="margin-bottom:12px;">Create Promo Coupon</h2>
    <form action="{{ route('admin.coupons.store') }}" method="POST" class="form-grid" style="align-items:end;">
        @csrf
        <div class="form-group" style="margin:0;">
            <label class="form-label">Coupon Code *</label>
            <input type="text" name="code" required placeholder="EID25" class="form-control" style="text-transform:uppercase;">
        </div>
        <div class="form-group" style="margin:0;">
            <label class="form-label">Type *</label>
            <select name="type" class="form-control">
                <option value="percent">Percentage (%)</option>
                <option value="fixed">Fixed Amount ({{ StoreSetting::getValue('currency_symbol', 'Rs.') }})</option>
            </select>
        </div>
        <div class="form-group" style="margin:0;">
            <label class="form-label">Value *</label>
            <input type="number" step="0.01" name="value" required placeholder="15" class="form-control">
        </div>
        <div class="form-group" style="margin:0;">
            <label class="form-label">Min Order Amount</label>
            <input type="number" step="0.01" name="min_order_amount" value="0" class="form-control">
        </div>
        <div class="form-group" style="margin:0;">
            <label class="form-label">Max Discount (Optional)</label>
            <input type="number" step="0.01" name="max_discount_amount" class="form-control">
        </div>
        <div class="form-group" style="margin:0;">
            <label class="form-label">Expires At</label>
            <input type="datetime-local" name="expires_at" class="form-control">
        </div>
        <div class="form-group" style="margin:0;">
            <label class="form-label">Description</label>
            <input type="text" name="description" placeholder="15% off Eid collection" class="form-control">
        </div>
        <input type="hidden" name="is_active" value="1">
        <div>
            <button type="submit" class="btn btn-primary">Create Coupon</button>
        </div>
    </form>
</div>

{{-- Coupons List --}}
<div class="card">
    <h2 class="card-title" style="margin-bottom:12px;">All Coupons</h2>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Code</th><th>Discount</th><th>Min Order</th><th>Usage</th><th>Expires</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($coupons as $c)
                    <tr>
                        <td><strong>{{ $c->code }}</strong><div style="font-size:12px;color:var(--muted);">{{ $c->description }}</div></td>
                        <td>{{ $c->type === 'percent' ? ((int)$c->value.'% OFF') : (StoreSetting::money($c->value).' OFF') }}</td>
                        <td>{{ StoreSetting::money($c->min_order_amount) }}</td>
                        <td>{{ $c->used_count }} / {{ $c->usage_limit ?? '∞' }}</td>
                        <td>{{ $c->expires_at?->format('d M Y') ?? 'Never' }}</td>
                        <td><span class="badge {{ $c->is_active ? 'badge-active' : 'badge-inactive' }}">{{ $c->is_active ? 'Active' : 'Paused' }}</span></td>
                        <td>
                            <div style="display:flex;gap:6px;">
                                <form action="{{ route('admin.coupons.toggle', $c) }}" method="POST" style="margin:0;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-outline btn-sm">{{ $c->is_active ? 'Pause' : 'Enable' }}</button>
                                </form>
                                <form action="{{ route('admin.coupons.destroy', $c) }}" method="POST" onsubmit="return confirm('Delete coupon?');" style="margin:0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline btn-sm" style="color:var(--sale);">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="text-align:center;color:var(--muted);padding:24px;">No coupons created yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
