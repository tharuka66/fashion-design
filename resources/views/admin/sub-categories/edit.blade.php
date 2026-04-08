@extends('layouts.admin')

@section('content')
<div class="header">
    <h1>Edit Sub-Category</h1>
    <a href="{{ route('admin.sub-categories.index') }}" style="color: #666; font-size: 0.8rem;">&larr; Back to List</a>
</div>

<div class="card" style="max-width: 500px;">
    <form action="{{ route('admin.sub-categories.update', $subCategory->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>Main Category</label>
            <select name="category_id" class="form-control" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ $subCategory->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Sub-Category Name</label>
            <input type="text" name="name" value="{{ $subCategory->name }}" class="form-control" required>
        </div>

        <button type="submit" class="btn" style="margin-top: 2rem; width: 100%;">Update Sub-Category</button>
    </form>
</div>
@endsection
