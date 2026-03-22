<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <style>
        /* CSS LU TETAP SAMA (TIDAK BERUBAH) */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: "Segoe UI", sans-serif; }
        body { height: 100vh; background: url('https://images.unsplash.com/photo-1501785888041-af3ef285b470') no-repeat center center/cover; display: flex; justify-content: center; align-items: center; }
        .login-box { width: 350px; padding: 40px; background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(15px); border-radius: 12px; box-shadow: 0 8px 32px rgba(0,0,0,0.25); text-align: center; color: #333; }
        .logo { width: 60px; margin-bottom: 20px; }
        .input-group { margin-bottom: 20px; text-align: left; }
        .input-group label { font-size: 14px; margin-bottom: 5px; display: block; }
        .input-group input { width: 100%; padding: 10px; border-radius: 6px; border: none; outline: none; }
        .password-wrapper { position: relative; }
        .password-wrapper span { position: absolute; right: 10px; top: 10px; cursor: pointer; }
        .remember { display: flex; align-items: center; font-size: 14px; margin-bottom: 20px; }
        .remember input { margin-right: 8px; }
        button { width: 100%; padding: 12px; border: none; background: #1e88a8; color: white; font-size: 16px; border-radius: 6px; cursor: pointer; }
        button:hover { background: #166d86; }
        .links { margin-top: 15px; font-size: 13px; }
        .links a { color: #333; text-decoration: none; }
        .links a:hover { text-decoration: underline; }
        .error-msg { color: #b91c1c; font-size: 12px; margin-bottom: 10px; text-align: left; }
    </style>
</head>
<body>

<div class="login-box">
    <img src="https://cdn-icons-png.flaticon.com/512/847/847969.png" class="logo">

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="input-group">
            <label>Email Address</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus>
            @if($errors->has('email')) <p class="error-msg">{{ $errors->first('email') }}</p> @endif
        </div>

        <div class="input-group">
            <label>Password</label>
            <div class="password-wrapper">
                <input type="password" id="password" name="password" required>
                <span onclick="togglePassword()">👁️</span>
            </div>
            @if($errors->has('password')) <p class="error-msg">{{ $errors->first('password') }}</p> @endif
        </div>

        <div class="remember">
            <input type="checkbox" name="remember"> Remember Me
        </div>

        <button type="submit">Log In</button>
    </form>
    <div class="links">
        <p><a href="{{ route('password.request') }}">Lost your password?</a></p>
        <p><a href="{{ route('register') }}">Don't have an account? Register</a></p>
    </div>
</div>

<script>
    function togglePassword() {
        const pass = document.getElementById("password");
        pass.type = pass.type === "password" ? "text" : "password";
    }
</script>
</body>
</html>
