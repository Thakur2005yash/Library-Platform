<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'LibraryHub'); ?> — Keyword-Based Library Explorer</title>
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    
    <nav class="navbar">
        <div class="navbar-inner">
            <a href="<?php echo e(route('home')); ?>" class="navbar-brand">
                <div class="logo-icon">📚</div>
                <span>LibraryHub</span>
            </a>
            <div class="navbar-nav">
                <a href="<?php echo e(route('home')); ?>" class="hide-mobile">Home</a>
                <?php if(auth()->guard()->check()): ?>
                    <?php if(auth()->user()->isAdmin()): ?>
                        <a href="<?php echo e(route('admin.dashboard')); ?>" class="hide-mobile">Dashboard</a>
                    <?php elseif(auth()->user()->isLibrarian()): ?>
                        <a href="<?php echo e(route('librarian.dashboard')); ?>" class="hide-mobile">Dashboard</a>
                    <?php else: ?>
                        <a href="<?php echo e(route('student.dashboard')); ?>" class="hide-mobile">Dashboard</a>
                    <?php endif; ?>
                    <form method="POST" action="<?php echo e(route('logout')); ?>" style="display:inline;">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn btn-secondary btn-sm">Logout</button>
                    </form>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="hide-mobile">Login</a>
                    <a href="<?php echo e(route('register')); ?>" class="btn btn-primary btn-sm">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    
    <?php echo $__env->yieldContent('content'); ?>

    
    <footer class="site-footer">
        <p>© <?php echo e(date('Y')); ?> <span>LibraryHub</span> — Keyword-Based Exploration of Library Sources</p>
    </footer>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\yashv\Desktop\library-app\library-app\resources\views/layouts/public.blade.php ENDPATH**/ ?>