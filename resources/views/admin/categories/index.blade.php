@extends('layouts.admin')

@section('content')
<div class="header">
    <h1>Main Categories</h1>
    <a href="{{ route('admin.categories.create') }}" class="btn">Add New Category</a>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Slug</th>
                <th>Sub-Categories</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $category)
            <tr>
                <td>{{ $category->id }}</td>
                <td style="font-weight: 600;">{{ $category->name }}</td>
                <td>{{ $category->slug }}</td>
                <td>{{ $category->subCategories->count() }}</td>
                <td>
                    <a href="{{ route('admin.categories.edit', $category->id) }}" style="color: blue; margin-right: 1rem;">Edit</a>
                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" style="display:inline;">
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
