@extends('layouts.admin')
@section('title', 'Categories')

@section('content')
<div class="card">
    <h2 class="card-title" style="margin-bottom:12px;">Add New Category</h2>
    <form action="{{ route('admin.categories.store') }}" method="POST" class="form-grid" style="align-items:end;">
        @csrf
        <div class="form-group" style="margin:0;">
            <label class="form-label">Category Name *</label>
            <input type="text" name="name" required placeholder="e.g. Festive Wear" class="form-control">
        </div>
        <div class="form-group" style="margin:0;">
            <label class="form-label">Description</label>
            <input type="text" name="description" placeholder="Short tagline" class="form-control">
        </div>
        <div class="form-group" style="margin:0;">
            <label class="form-label">Sort Order</label>
            <input type="number" name="sort_order" value="0" class="form-control">
        </div>
        <input type="hidden" name="is_active" value="1">
        <div>
            <button type="submit" class="btn btn-primary">Add Category</button>
        </div>
    </form>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead><tr><th>Name</th><th>Slug</th><th>Products</th><th>Sort</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>
                @foreach($categories as $cat)
                    <tr>
                        <td><strong>{{ $cat->name }}</strong></td>
                        <td>{{ $cat->slug }}</td>
                        <td>{{ $cat->products_count }}</td>
                        <td>{{ $cat->sort_order }}</td>
                        <td><span class="badge {{ $cat->is_active ? 'badge-active' : 'badge-inactive' }}">{{ $cat->is_active ? 'Active' : 'Hidden' }}</span></td>
                        <td>
                            <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" onsubmit="return confirm('Delete category?');" style="margin:0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline btn-sm" style="color:var(--sale);">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
