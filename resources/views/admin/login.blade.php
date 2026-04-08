<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VIVANT | Admin Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root { --bg: #0a0a0b; --primary: #d4af37; --text: #fff; }
        body { font-family: 'Outfit', sans-serif; background: var(--bg); color: var(--text); height: 100vh; display: flex; align-items: center; justify-content: center; margin: 0; }
        .login-card { background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.1); padding: 3rem; border-radius: 8px; width: 100%; max-width: 400px; backdrop-filter: blur(10px); }
        .logo { color: var(--primary); font-size: 2rem; text-align: center; margin-bottom: 2rem; letter-spacing: 4px; }
        .form-group { margin-bottom: 1.5rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-size: 0.8rem; color: #888; text-transform: uppercase; }
        input { width: 100%; padding: 0.8rem; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 4px; color: white; outline: none; transition: 0.3s; }
        input:focus { border-color: var(--primary); }
        .btn { width: 100%; padding: 1rem; background: var(--primary); color: #000; border: none; border-radius: 4px; font-weight: 600; cursor: pointer; transition: 0.3s; margin-top: 1rem; }
        .btn:hover { background: #f1d279; }
        .error { color: #ff4d4d; font-size: 0.8rem; margin-top: 0.5rem; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="logo">VIVANT</div>
        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Email Address</label>
                <input type="text" name="email" value="{{ old('email') }}" required autofocus placeholder="admin">
                @error('email') <div class="error">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required placeholder="••••••••">
            </div>
            <button type="submit" class="btn">Access Dashboard</button>
        </form>
    </div>
</body>
</html>
