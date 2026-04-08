@extends('layouts.admin')

@section('content')
<div class="header">
    <h1>Products Management</h1>
    <a href="{{ route('admin.products.create') }}" class="btn">Add New Item</a>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Featured</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <td><img src="{{ asset('images/' . ($product->image ?? 'brand/hero.png')) }}" style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px;"></td>
                <td style="font-weight: 600;">{{ $product->name }}</td>
                <td>{{ $product->subCategory->name }}</td>
                <td>${{ number_format($product->price, 2) }}</td>
                <td>{{ $product->is_featured ? 'Yes' : 'No' }}</td>
                <td>
                    <a href="{{ route('admin.products.edit', $product->id) }}" style="color: blue; margin-right: 1rem;">Edit</a>
                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" style="color: red; border: none; background: none; cursor: pointer;" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@if(session('success'))
    <div style="background: #d4edda; color: #155724; padding: 1rem; border-radius: 4px; margin-top: 2rem;">
        {{ session('success') }}
    </div>
@endif
@endsection
