@extends('layouts.admin')

@section('content')
<div class="header">
    <h1>Sub-Categories Management</h1>
    <a href="{{ route('admin.sub-categories.create') }}" class="btn">Add New Sub-Category</a>
</div>

<div class="card">
    <form action="{{ route('admin.sub-categories.index') }}" method="GET" class="filter-bar">
        <div class="form-group">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search by name or main category...">
        </div>
        <button type="submit" class="btn" style="padding: 0.8rem 2rem;">Filter</button>
        @if(request('search'))
            <a href="{{ route('admin.sub-categories.index') }}" class="btn" style="background: #e2e8f0; color: #64748b; padding: 0.8rem 2rem;">Reset</a>
        @endif
    </form>

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Main Category</th>
                <th>Slug</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($subCategories as $sub)
            <tr>
                <td style="font-weight: 600;">{{ $sub->name }}</td>
                <td>{{ $sub->category->name }}</td>
                <td>{{ $sub->slug }}</td>
                <td>
                    <a href="{{ route('admin.sub-categories.edit', $sub->id) }}" style="color: blue; margin-right: 1.5rem;">Edit</a>
                    <form action="{{ route('admin.sub-categories.destroy', $sub->id) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" style="color: red; border: none; background: none; cursor: pointer;" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="text-align: center; padding: 3rem; color: #94a3b8;">No sub-categories found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 2rem;">
        {{ $subCategories->appends(request()->query())->links() }}
    </div>
</div>
@endsection
