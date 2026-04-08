<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VIVANT Admin Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #f8f9fa;
            --sidebar: #1a1a1a;
            --primary: #d4af37;
            --text: #333;
            --white: #fff;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Outfit', sans-serif; background: var(--bg); color: var(--text); display: flex; }
        
        /* Sidebar */
        .sidebar { width: 260px; height: 100vh; background: var(--sidebar); color: var(--white); position: fixed; padding: 2rem; }
        .sidebar h2 { color: var(--primary); margin-bottom: 3rem; text-transform: uppercase; letter-spacing: 2px; }
        .sidebar-links { list-style: none; }
        .sidebar-links li { margin-bottom: 1.5rem; }
        .sidebar-links a { color: #888; text-decoration: none; transition: 0.3s; font-size: 0.9rem; }
        .sidebar-links a:hover, .sidebar-links a.active { color: var(--primary); }
        
        /* Main Content */
        .main { margin-left: 260px; flex: 1; padding: 3rem; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 3rem; }
        .btn { padding: 0.8rem 1.5rem; background: var(--primary); color: #000; text-decoration: none; border-radius: 4px; font-weight: 600; font-size: 0.8rem; border: none; cursor: pointer; }
        
        .card { background: var(--white); padding: 2rem; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 2rem; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { text-align: left; padding: 1rem; border-bottom: 1px solid #eee; }
        th { color: #888; font-weight: 400; font-size: 0.8rem; text-transform: uppercase; }
        
        .form-group { margin-bottom: 1.5rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-size: 0.8rem; color: #666; }
        .form-control { width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 4px; font-family: inherit; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>VIVANT</h2>
        <ul class="sidebar-links">
            <li><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
            <li><a href="{{ route('admin.categories.index') }}">Categories</a></li>
            <li><a href="{{ route('admin.sub-categories.index') }}">Sub-Categories</a></li>
            <li><a href="{{ route('admin.products.index') }}">Products</a></li>
            <li><a href="{{ route('admin.settings.index') }}">Settings</a></li>
            <li style="margin-top: 2rem;">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" style="background: none; border: none; color: #888; cursor: pointer; font-family: inherit; font-size: 0.9rem; padding: 0;">Logout</button>
                </form>
            </li>
            <li style="margin-top: 2rem;"><a href="{{ route('home') }}" target="_blank">View Site</a></li>
        </ul>
    </div>
    
    <div class="main">
        @yield('content')
    </div>
</body>
</html>
