<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ket2 Admin Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #f8fafc;
            --sidebar: #ffffff;
            --primary: #e63946;
            --text: #334155;
            --border: #e2e8f0;
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family: 'Outfit', sans-serif; background: var(--bg); color: var(--text); display: flex; min-height: 100vh; }
        .sidebar { width: 260px; background: var(--sidebar); border-right: 1px solid var(--border); padding: 2rem; display: flex; flex-direction: column; }
        .logo { font-size: 1.5rem; font-weight: 700; margin-bottom: 3rem; color: #1a1a1a; text-transform: uppercase; letter-spacing: 2px; }
        .logo span { color: var(--primary); }
        .nav-links { list-style: none; flex: 1; }
        .nav-links li { margin-bottom: 1rem; }
        .nav-links a { text-decoration: none; color: #64748b; font-size: 0.9rem; font-weight: 500; display: block; padding: 0.8rem 1rem; border-radius: 8px; transition: 0.3s; }
        .nav-links a:hover, .nav-links a.active { background: #f1f5f9; color: var(--primary); }
        .content { flex: 1; padding: 3rem; overflow-y: auto; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 3rem; }
        .card { background: #fff; padding: 2rem; border-radius: 12px; border: 1px solid var(--border); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02); }
        .btn { padding: 0.8rem 1.5rem; background: var(--primary); color: #fff; border: none; border-radius: 6px; cursor: pointer; text-decoration: none; font-size: 0.85rem; font-weight: 600; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th { text-align: left; padding: 1rem; border-bottom: 2px solid var(--border); font-size: 0.8rem; text-transform: uppercase; color: #94a3b8; }
        td { padding: 1.2rem 1rem; border-bottom: 1px solid var(--border); font-size: 0.9rem; }
        .form-group { margin-bottom: 1.5rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-size: 0.85rem; font-weight: 600; color: #475569; }
        .form-control { width: 100%; padding: 0.8rem; border: 1px solid var(--border); border-radius: 8px; font-family: inherit; }
        
        /* Pagination Styling */
        .pagination { display: flex; gap: 0.5rem; margin-top: 2rem; list-style: none; padding: 0; }
        .pagination li a, .pagination li span { padding: 0.5rem 1rem; background: #fff; border: 1px solid var(--border); border-radius: 4px; color: #64748b; font-size: 0.8rem; text-decoration: none; }
        .pagination li.active span { background: var(--primary); color: #fff; border-color: var(--primary); }
        .pagination li.disabled span { opacity: 0.5; }
        nav[role="navigation"] ul.pagination { margin: 0; }
        nav[role="navigation"] div.hidden { display: none !important; } /* Hide Tailwind small/large text in Laravel 8+ */
        nav[role="navigation"] div.flex-1 { display: none !important; }
        nav[role="navigation"] { display: flex; justify-content: center; }
        
        /* Filter Bar */
        .filter-bar { display: flex; gap: 1rem; margin-bottom: 2rem; align-items: flex-end; }
        .filter-bar .form-group { margin-bottom: 0; flex: 1; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="logo">ket<span>2</span> Admin</div>
        <ul class="nav-links">
            <li><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
            <li><a href="{{ route('admin.categories.index') }}">Main Categories</a></li>
            <li><a href="{{ route('admin.sub-categories.index') }}">Sub-Categories</a></li>
            <li><a href="{{ route('admin.products.index') }}">Products Catalog</a></li>
            <li><a href="{{ route('admin.messages.index') }}">Inquiries</a></li>
            <li><a href="{{ route('admin.settings.index') }}">Store Settings</a></li>
        </ul>
        <div style="margin-top: auto; padding-top: 2rem; border-top: 1px solid var(--border);">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" style="background: none; border: none; color: #94a3b8; cursor: pointer; font-size: 0.9rem; display: flex; align-items: center; gap: 0.5rem;">Logout</button>
            </form>
            <a href="{{ route('home') }}" style="display: block; margin-top: 1rem; color: var(--primary); font-size: 0.8rem; text-decoration: none;">&larr; Back to Shop</a>
        </div>
    </div>
    <div class="content">
        @yield('content')
    </div>
</body>
</html>
