@extends('layouts.admin')

@section('content')
<div class="header">
    <h1>Edit Category</h1>
    <a href="{{ route('admin.categories.index') }}" style="color: #666; font-size: 0.8rem;">&larr; Back to List</a>
</div>

<div class="card" style="max-width: 500px;">
    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>Category Name</label>
            <input type="text" name="name" value="{{ $category->name }}" class="form-control" required>
        </div>

        <button type="submit" class="btn" style="margin-top: 2rem; width: 100%;">Update Category</button>
    </form>
</div>
@endsection
