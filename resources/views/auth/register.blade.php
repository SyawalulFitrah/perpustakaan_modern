<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <style>
        /* CSS LU TETAP SAMA */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: "Segoe UI", sans-serif; }
        body { height: 100vh; background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('https://images.unsplash.com/photo-1519681393784-d120267933ba') no-repeat center center/cover; display: flex; justify-content: center; align-items: center; }
        .register-box { width: 380px; padding: 35px; background: rgba(255, 255, 255, 0.12); backdrop-filter: blur(18px); border-radius: 14px; box-shadow: 0 10px 35px rgba(0,0,0,0.3); color: #fff; }
        .title { text-align: center; margin-bottom: 25px; }
        .title h2 { font-weight: 600; }
        .title p { font-size: 13px; opacity: 0.8; }
        .input-group { margin-bottom: 18px; }
        .input-group label { font-size: 13px; margin-bottom: 5px; display: block; }
        .input-group input { width: 100%; padding: 10px; border-radius: 6px; border: none; outline: none; color: #333; }
        .password-wrapper { position: relative; }
        .password-wrapper span { position: absolute; right: 10px; top: 10px; cursor: pointer; color: #333; }
        button { width: 100%; padding: 12px; border: none; background: linear-gradient(135deg, #00c6ff, #0072ff); color: white; font-size: 15px; border-radius: 6px; cursor: pointer; margin-top: 10px; }
        button:hover { opacity: 0.9; }
        .footer { text-align: center; margin-top: 15px; font-size: 13px; }
        .footer a { color: #fff; text-decoration: none; font-weight: bold; }
        .footer a:hover { text-decoration: underline; }
        .error-msg { color: #ff8a8a; font-size: 11px; margin-top: 5px; }
    </style>
</head>
<body>

<div class="register-box">
    <div class="title">
        <h2>Create Account</h2>
        <p>Join us and start your journey 🚀</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="input-group">
            <label>Full Name</label>
            <input type="text" name="name" value="{{ old('name') }}" required autofocus>
            @if($errors->has('name')) <p class="error-msg">{{ $errors->first('name') }}</p> @endif
        </div>

        <div class="input-group">
            <label>Email Address</label>
            <input type="email" name="email" value="{{ old('email') }}" required>
            @if($errors->has('email')) <p class="error-msg">{{ $errors->first('email') }}</p> @endif
        </div>

        <div class="input-group">
            <label>Password</label>
            <div class="password-wrapper">
                <input type="password" id="pass1" name="password" required>
                <span onclick="togglePass('pass1')">👁️</span>
            </div>
            @if($errors->has('password')) <p class="error-msg">{{ $errors->first('password') }}</p> @endif
        </div>

        <div class="input-group">
            <label>Confirm Password</label>
            <div class="password-wrapper">
                <input type="password" id="pass2" name="password_confirmation" required>
                <span onclick="togglePass('pass2')">👁️</span>
            </div>
        </div>

        <button type="submit">Register</button>
    </form>
    <div class="footer">
        <p>Already have an account? <a href="{{ route('login') }}">Login</a></p>
    </div>
</div>

<script>
    function togglePass(id) {
        const input = document.getElementById(id);
        input.type = input.type === "password" ? "text" : "password";
    }
</script>
</body>
</html>
