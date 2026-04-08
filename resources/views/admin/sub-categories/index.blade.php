@extends('layouts.admin')

@section('content')
<div class="header">
    <h1>Sub-Categories Management</h1>
    <a href="{{ route('admin.sub-categories.create') }}" class="btn">Add New Sub-Category</a>
</div>

<div class="card">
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
            @foreach($subCategories as $sub)
            <tr>
                <td style="font-weight: 600;">{{ $sub->name }}</td>
                <td>{{ $sub->category->name }}</td>
                <td>{{ $sub->slug }}</td>
                <td>
                    <a href="{{ route('admin.sub-categories.edit', $sub->id) }}" style="color: blue; margin-right: 1rem;">Edit</a>
                    <form action="{{ route('admin.sub-categories.destroy', $sub->id) }}" method="POST" style="display:inline;">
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
