@extends('layouts.admin')

@section('content')
<div class="header">
    <h1>Dashboard Overview</h1>
</div>

<div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem;">
    <div class="card" style="text-align: center;">
        <h2 style="font-size: 3rem; color: var(--primary);">{{ $stats['categories'] }}</h2>
        <p style="color: #888;">Main Categories</p>
    </div>
    <div class="card" style="text-align: center;">
        <h2 style="font-size: 3rem; color: var(--primary);">{{ $stats['sub_categories'] }}</h2>
        <p style="color: #888;">Sub Categories</p>
    </div>
    <div class="card" style="text-align: center;">
        <h2 style="font-size: 3rem; color: var(--primary);">{{ $stats['products'] }}</h2>
        <p style="color: #888;">Items in Boutique</p>
    </div>
</div>

<div class="card" style="margin-top: 3rem;">
    <h3>Quick Actions</h3>
    <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
        <a href="{{ route('admin.products.create') }}" class="btn">Add New Product</a>
        <a href="{{ route('admin.categories.create') }}" class="btn" style="background: #1a1a1a; color: #fff;">New Category</a>
        <a href="{{ route('admin.settings.index') }}" class="btn" style="background: #eee; color: #333;">Site Settings</a>
    </div>
</div>
@endsection
