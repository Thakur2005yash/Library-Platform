<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — LibraryHub</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="auth-page">
    <div class="auth-card">
        <div class="auth-brand">
            <div class="logo-icon">📚</div>
            <h2>Join LibraryHub</h2>
            <p>Create your free student account today</p>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-group">
                <label class="form-label" for="name">Full Name</label>
                <input type="text" id="name" name="name" class="form-control"
                       value="{{ old('name') }}" placeholder="John Smith" required autofocus>
                @error('name')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-control"
                       value="{{ old('email') }}" placeholder="you@example.com" required>
                @error('email')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control"
                       placeholder="Min. 8 characters" required>
                @error('password')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="password_confirmation">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation"
                       class="form-control" placeholder="Repeat your password" required>
            </div>

            <div class="form-group" style="background:var(--off-white); padding:.8rem 1rem; border-radius:var(--radius-sm); font-size:.82rem; color:var(--grey-600);">
                🎓 New accounts are registered as <strong>Students</strong>. Contact an admin to upgrade your role.
            </div>

            <button type="submit" class="btn btn-primary btn-block btn-lg">✅ Create Account</button>
        </form>

        <div class="auth-divider"><span>or</span></div>
        <div class="auth-footer">
            Already have an account? <a href="{{ route('login') }}">Sign in here</a>
        </div>
        <div style="text-align:center; margin-top:.8rem;">
            <a href="{{ route('home') }}" style="color:var(--grey-400); font-size:.82rem;">← Back to Home</a>
        </div>
    </div>
</div>
</body>
</html>
