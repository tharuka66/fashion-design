@extends('layouts.admin')

@section('content')
<div class="header">
    <h1>Products Catalog</h1>
    <a href="{{ route('admin.products.create') }}" class="btn">Add New Product</a>
</div>

<div class="card">
    <form action="{{ route('admin.products.index') }}" method="GET" class="filter-bar">
        <div class="form-group" style="flex: 2;">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search by product name or description...">
        </div>
        <div class="form-group">
            <select name="sub_category_id" class="form-control">
                <option value="">All Categories</option>
                @foreach($subCategories as $sub)
                    <option value="{{ $sub->id }}" {{ request('sub_category_id') == $sub->id ? 'selected' : '' }}>{{ $sub->name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn" style="padding: 0.8rem 2rem;">Apply</button>
        @if(request('search') || request('sub_category_id'))
            <a href="{{ route('admin.products.index') }}" class="btn" style="background: #e2e8f0; color: #64748b; padding: 0.8rem 2rem;">Clear</a>
        @endif
    </form>

    <table>
        <thead>
            <tr>
                <th>Image</th>
                <th>Product Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
            <tr>
                <td><img src="{{ asset('images/' . ($product->image ?? 'brand/hero.png')) }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;"></td>
                <td style="font-weight: 600;">{{ $product->name }}</td>
                <td>{{ $product->subCategory->name }}</td>
                <td>${{ number_format($product->price, 2) }}</td>
                <td>
                    @if($product->is_featured)<span style="color: gold; font-size: 0.7rem;">★ FEATURED</span><br>@endif
                    @if($product->is_best_selling)<span style="color: var(--primary); font-size: 0.7rem;">❤ BEST SELLER</span>@endif
                </td>
                <td>
                    <a href="{{ route('admin.products.edit', $product->id) }}" style="color: blue; margin-right: 1rem;">Edit</a>
                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" style="color: red; border: none; background: none; cursor: pointer;" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; padding: 3rem; color: #94a3b8;">No products found in the catalog.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 2rem;">
        {{ $products->appends(request()->query())->links() }}
    </div>
</div>
@endsection
