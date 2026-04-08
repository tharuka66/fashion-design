@extends('layouts.admin')

@section('content')
<div class="header">
    <h1>Create Main Category</h1>
    <a href="{{ route('admin.categories.index') }}" style="color: #666; font-size: 0.8rem;">&larr; Back to List</a>
</div>

<div class="card" style="max-width: 500px;">
    <form action="{{ route('admin.categories.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Category Name</label>
            <input type="text" name="name" class="form-control" required placeholder="e.g. Denim Collection">
        </div>

        <button type="submit" class="btn" style="margin-top: 2rem; width: 100%;">Create Category</button>
    </form>
</div>
@endsection
