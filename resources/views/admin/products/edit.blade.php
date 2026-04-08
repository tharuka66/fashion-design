@extends('layouts.admin')

@section('content')
<div class="header">
    <h1>Edit Product</h1>
    <a href="{{ route('admin.products.index') }}" style="color: #666; font-size: 0.8rem;">&larr; Back to List</a>
</div>

<div class="card" style="max-width: 800px;">
    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>Product Name</label>
            <input type="text" name="name" value="{{ $product->name }}" class="form-control" required>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <div class="form-group">
                <label>Category (Sub-category)</label>
                <select name="sub_category_id" class="form-control" required>
                    @foreach($subCategories as $sub)
                        <option value="{{ $sub->id }}" {{ $product->sub_category_id == $sub->id ? 'selected' : '' }}>{{ $sub->category->name }} &raquo; {{ $sub->name }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="form-group">
                <label>Price ($)</label>
                <input type="number" step="0.01" name="price" value="{{ $product->price }}" class="form-control" required>
            </div>
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="5" class="form-control">{{ $product->description }}</textarea>
        </div>

        <div class="form-group">
            <label>Product Image</label>
            <input type="file" name="image" class="form-control">
            @if($product->image)
                <small style="color: #888;">Current: <a href="{{ asset('images/' . $product->image) }}" target="_blank">{{ $product->image }}</a></small>
            @endif
        </div>

        <div style="display: flex; gap: 3rem; margin-top: 1rem;">
            <div class="form-group" style="display: flex; align-items: center; gap: 1rem;">
                <input type="checkbox" name="is_featured" value="1" id="is_featured" {{ $product->is_featured ? 'checked' : '' }}>
                <label for="is_featured" style="margin-bottom: 0;">Featured Item</label>
            </div>
            <div class="form-group" style="display: flex; align-items: center; gap: 1rem;">
                <input type="checkbox" name="is_best_selling" value="1" id="is_best_selling" {{ $product->is_best_selling ? 'checked' : '' }}>
                <label for="is_best_selling" style="margin-bottom: 0;">Best Selling</label>
            </div>
        </div>

        <button type="submit" class="btn" style="margin-top: 2rem; width: 100%;">Update Product</button>
    </form>
</div>
@endsection
