@extends('layouts.admin')

@section('content')
<div class="header">
    <h1>Add Sub-Category</h1>
    <a href="{{ route('admin.sub-categories.index') }}" style="color: #666; font-size: 0.8rem;">&larr; Back to List</a>
</div>

<div class="card" style="max-width: 500px;">
    <form action="{{ route('admin.sub-categories.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Main Category</label>
            <select name="category_id" class="form-control" required>
                <option value="">Select Main Category</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Sub-Category Name</label>
            <input type="text" name="name" class="form-control" placeholder="e.g. Slim Fit Shirts" required>
        </div>

        <button type="submit" class="btn" style="margin-top: 2rem; width: 100%;">Create Sub-Category</button>
    </form>
</div>
@endsection
