@extends('layouts.admin')

@section('content')
<div class="header">
    <h1>Add New Product</h1>
    <a href="{{ route('admin.products.index') }}" style="color: #666; font-size: 0.8rem;">&larr; Back to List</a>
</div>

<div class="card" style="max-width: 800px;">
    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label>Product Name</label>
            <input type="text" name="name" class="form-control" required placeholder="e.g. Royal Indigo Batik Shirt">
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <div class="form-group">
                <label>Category (Sub-category)</label>
                <select name="sub_category_id" class="form-control" required>
                    <option value="">Select Category</option>
                    @foreach($subCategories as $sub)
                        <option value="{{ $sub->id }}">{{ $sub->category->name }} &raquo; {{ $sub->name }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="form-group">
                <label>Price ($)</label>
                <input type="number" step="0.01" name="price" class="form-control" required placeholder="0.00">
            </div>
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="5" class="form-control" placeholder="Describe the item..."></textarea>
        </div>

        <div class="form-group">
            <label>Product Image</label>
            <input type="file" name="image" class="form-control">
        </div>

        <div style="display: flex; gap: 3rem; margin-top: 1rem;">
            <div class="form-group" style="display: flex; align-items: center; gap: 1rem;">
                <input type="checkbox" name="is_featured" value="1" id="is_featured">
                <label for="is_featured" style="margin-bottom: 0;">Featured Item</label>
            </div>
            <div class="form-group" style="display: flex; align-items: center; gap: 1rem;">
                <input type="checkbox" name="is_best_selling" value="1" id="is_best_selling">
                <label for="is_best_selling" style="margin-bottom: 0;">Best Selling</label>
            </div>
        </div>

        <button type="submit" class="btn" style="margin-top: 2rem; width: 100%;">Add Item to Boutique</button>
    </form>
</div>
@endsection
