@extends('layouts.admin')

@section('content')
<div class="header">
    <h1>Categories Management</h1>
    <a href="{{ route('admin.categories.create') }}" class="btn">Create New Category</a>
</div>

<div class="card">
    <form action="{{ route('admin.categories.index') }}" method="GET" class="filter-bar">
        <div class="form-group">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search categories by name...">
        </div>
        <button type="submit" class="btn" style="padding: 0.8rem 2rem;">Search</button>
        @if(request('search'))
            <a href="{{ route('admin.categories.index') }}" class="btn" style="background: #e2e8f0; color: #64748b; padding: 0.8rem 2rem;">Clear</a>
        @endif
    </form>

    <table>
        <thead>
            <tr>
                <th>Category Name</th>
                <th>Slug</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $category)
            <tr>
                <td style="font-weight: 600;">{{ $category->name }}</td>
                <td>{{ $category->slug }}</td>
                <td>
                    <a href="{{ route('admin.categories.edit', $category->id) }}" style="color: blue; margin-right: 1.5rem;">Edit</a>
                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" style="color: red; border: none; background: none; cursor: pointer;" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" style="text-align: center; padding: 3rem; color: #94a3b8;">No categories found matching your search.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 2rem;">
        {{ $categories->appends(request()->query())->links() }}
    </div>
</div>
@endsection
