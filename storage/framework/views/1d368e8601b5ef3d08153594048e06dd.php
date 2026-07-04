<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — LibraryHub</title>
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
    <style>
        body {
            background: linear-gradient(135deg, #0d1b2a 0%, #1a2e45 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            padding: 1rem;
        }
    </style>
</head>
<body>
<div class="auth-page" style="background: none; flex: none; justify-content: center; align-items: center;">
    <div class="auth-card">
        <div class="auth-brand">
            <div class="logo-icon">📚</div>
            <h2>Welcome Back</h2>
            <p>Sign in to your LibraryHub account</p>
        </div>

        <?php if(session('error')): ?>
            <div class="alert alert-error">❌ <?php echo e(session('error')); ?></div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('login')); ?>">
            <?php echo csrf_field(); ?>

            <div class="form-group">
                <label class="form-label" for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-control"
                       value="<?php echo e(old('email')); ?>" placeholder="you@example.com" required autofocus>
                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="form-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control"
                       placeholder="••••••••" required>
                <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="form-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-group" style="display:flex; align-items:center; gap:.5rem;">
                <input type="checkbox" id="remember" name="remember" style="accent-color:var(--orange); width:16px; height:16px;">
                <label for="remember" style="font-size:.88rem; color:var(--grey-600); cursor:pointer;">Remember me</label>
            </div>

            <button type="submit" class="btn btn-primary btn-block btn-lg">🔓 Sign In</button>
        </form>

        <div class="auth-divider"><span>or</span></div>
        <div class="auth-footer">
            Don't have an account? <a href="<?php echo e(route('register')); ?>">Create one free</a>
        </div>
        <div style="text-align:center; margin-top:.8rem;">
            <a href="<?php echo e(route('home')); ?>" style="color:var(--grey-400); font-size:.82rem;">← Back to Home</a>
        </div>
    </div>
</div>
</body>
</html>
<?php /**PATH E:\library-app\library-app\resources\views/auth/login.blade.php ENDPATH**/ ?>