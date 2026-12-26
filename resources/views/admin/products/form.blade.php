@extends('layouts.admin')
@section('title', $product->exists ? 'Edit Product' : 'Add New Product')

@section('content')
<div style="margin-bottom:14px;">
    <a href="{{ route('admin.products.index') }}" class="btn btn-outline btn-sm">&larr; Back to Products</a>
</div>

<form
    action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}"
    method="POST"
    enctype="multipart/form-data"
    class="card"
>
    @csrf
    @if($product->exists) @method('PUT') @endif

    <div class="form-grid">
        <div class="form-group">
            <label class="form-label">Product Name *</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="form-control">
        </div>
        <div class="form-group">
            <label class="form-label">SKU *</label>
            <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" required class="form-control" placeholder="e.g. LUN-1011">
        </div>
        <div class="form-group">
            <label class="form-label">Category</label>
            <select name="category_id" class="form-control">
                <option value="">Uncategorized</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ (string) old('category_id', $product->category_id) === (string) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label class="form-label">Badge (Optional)</label>
            <input type="text" name="badge" value="{{ old('badge', $product->badge) }}" placeholder="Flash Sale, Best Seller, New..." class="form-control">
        </div>
    </div>

    <div class="form-grid">
        <div class="form-group">
            <label class="form-label">Regular Price *</label>
            <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" required class="form-control">
        </div>
        <div class="form-group">
            <label class="form-label">Sale / Discounted Price (Optional)</label>
            <input type="number" step="0.01" name="sale_price" value="{{ old('sale_price', $product->sale_price) }}" placeholder="Leave empty for no sale" class="form-control">
        </div>
        <div class="form-group">
            <label class="form-label">Sale Ends At (Optional)</label>
            <input type="datetime-local" name="sale_ends_at" value="{{ old('sale_ends_at', $product->sale_ends_at?->format('Y-m-d\TH:i')) }}" class="form-control">
        </div>
        <div class="form-group">
            <label class="form-label">Stock Quantity *</label>
            <input type="number" name="stock" value="{{ old('stock', $product->stock ?? 10) }}" required min="0" class="form-control">
        </div>
    </div>

    <div class="form-grid">
        <div class="form-group">
            <label class="form-label">Upload Product Image (cPanel friendly — saves in public/uploads)</label>
            <input type="file" name="image_file" accept="image/*" class="form-control">
        </div>
        <div class="form-group">
            <label class="form-label">Or Image URL</label>
            <input type="text" name="image_url" value="{{ old('image_url', $product->image_url) }}" placeholder="https://..." class="form-control">
        </div>
    </div>

    <div class="form-group">
        <label class="form-label">Short Description</label>
        <input type="text" name="short_description" value="{{ old('short_description', $product->short_description) }}" class="form-control">
    </div>

    <div class="form-group">
        <label class="form-label">Full Description</label>
        <textarea name="description" rows="4" class="form-control">{{ old('description', $product->description) }}</textarea>
    </div>

    <div style="display:flex;gap:20px;margin-bottom:18px;flex-wrap:wrap;">
        <label style="display:flex;align-items:center;gap:8px;font-weight:600;">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }}> Active (Visible in shop)
        </label>
        <label style="display:flex;align-items:center;gap:8px;font-weight:600;">
            <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}> Featured on Homepage
        </label>
    </div>

    <button type="submit" class="btn btn-primary">{{ $product->exists ? 'Save Changes' : 'Create Product' }}</button>
</form>
@endsection
