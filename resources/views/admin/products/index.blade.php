@extends('layouts.admin')
@section('title', 'Products')

@php use App\Models\StoreSetting; @endphp

@section('content')
<div class="card">
    <form method="GET" style="display:flex;flex-wrap:wrap;gap:10px;align-items:center;">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Search name or SKU..." class="form-control" style="flex:1;min-width:190px;">
        <select name="category_id" class="form-control" style="width:auto;min-width:160px;">
            <option value="">All Categories</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ (string) request('category_id') === (string) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
        </select>
        <label style="display:flex;align-items:center;gap:6px;font-size:13.5px;font-weight:600;">
            <input type="checkbox" name="on_sale" value="1" {{ request()->boolean('on_sale') ? 'checked' : '' }}> On Sale Only
        </label>
        <button type="submit" class="btn btn-primary">Filter</button>
        <a href="{{ route('admin.products.create') }}" class="btn btn-sale">+ New Product</a>
    </form>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Regular</th>
                    <th>Sale Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>
                            <div style="display:flex;align-items:center;gap:10px;">
                                <img src="{{ $product->display_image }}" alt="" style="width:44px;height:52px;object-fit:cover;border-radius:8px;background:#F2EDE7;" onerror="this.src='/images/placeholder-product.svg'">
                                <div>
                                    <strong>{{ $product->name }}</strong>
                                    <div style="font-size:12px;color:var(--muted);">SKU: {{ $product->sku }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $product->category?->name ?? '—' }}</td>
                        <td>{{ StoreSetting::money($product->price) }}</td>
                        <td>
                            @if($product->is_on_sale)
                                <strong style="color:var(--sale);">{{ StoreSetting::money($product->sale_price) }}</strong>
                                <span class="badge badge-cancelled">-{{ $product->discount_percentage }}%</span>
                            @else
                                <span style="color:var(--muted);">—</span>
                            @endif
                        </td>
                        <td>{{ $product->stock }}</td>
                        <td>
                            <span class="badge {{ $product->is_active ? 'badge-active' : 'badge-inactive' }}">
                                {{ $product->is_active ? 'Active' : 'Hidden' }}
                            </span>
                        </td>
                        <td>
                            <div style="display:flex;gap:6px;">
                                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-outline btn-sm">Edit</a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Delete this product?');" style="margin:0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline btn-sm" style="color:var(--sale);">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="text-align:center;color:var(--muted);padding:24px;">No products found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:16px;">{{ $products->links() }}</div>
</div>
@endsection
