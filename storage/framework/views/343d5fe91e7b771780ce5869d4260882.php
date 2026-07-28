<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>HSC | Login</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --brand: #059669;
            --slate: #475569;
            --white: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f8fafc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        .login-card {
            background: var(--white);
            border-radius: 12px;
            padding: 1.5rem 1.25rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.06);
            border-top: 4px solid var(--brand);
            width: 100%;
            max-width: 400px;
        }

        .login-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 0.3rem;
        }

        .back-home-link {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            font-size: 0.65rem;
            font-weight: 500;
            color: var(--slate);
            text-decoration: none;
            padding: 0.2rem 0.5rem;
            border-radius: 4px;
            background: #f1f5f9;
            transition: background 0.2s;
        }

        .back-home-link:hover {
            background: #e2e8f0;
            text-decoration: none;
        }

        .back-home-link i {
            font-size: 0.6rem;
        }

        .brand-header {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            justify-content: center;
            margin-bottom: 1rem;
        }

        .brand-header img {
            height: 34px;
            width: auto;
        }

        .brand-title {
            font-size: 0.85rem;
            font-weight: 700;
            color: #000;
        }

        .brand-title span {
            color: var(--brand);
        }

        label {
            font-size: 0.75rem;
            font-weight: 500;
            color: var(--slate);
            margin-bottom: 0.15rem;
            display: block;
        }

        .input-group {
            position: relative;
        }

        input[type="email"],
        input[type="password"],
        input[type="text"] {
            width: 100%;
            padding: 0.5rem 0.7rem;
            padding-right: 2.5rem;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            font-size: 0.85rem;
            outline: none;
            transition: border-color 0.2s;
            background: white;
        }

        input:focus {
            border-color: var(--brand);
            box-shadow: 0 0 0 2px rgba(5,150,105,0.15);
        }

        .toggle-password {
            position: absolute;
            right: 0.5rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #94a3b8;
            transition: color 0.2s;
        }

        .toggle-password:hover {
            color: var(--brand);
        }

        .toggle-password svg {
            width: 16px;
            height: 16px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0.75rem;
        }

        .checkbox-group input[type="checkbox"] {
            accent-color: var(--brand);
            width: 0.9rem;
            height: 0.9rem;
        }

        .checkbox-group label {
            margin-bottom: 0;
            font-size: 0.8rem;
        }

        .actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 0.5rem;
        }

        .btn-login {
            background: var(--brand);
            color: var(--white);
            padding: 0.5rem 1.2rem;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.85rem;
            border: none;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-login:hover {
            background: #047857;
        }

        .link-green {
            color: var(--brand);
            text-decoration: none;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .link-green:hover {
            text-decoration: underline;
        }

        .footer-text {
            text-align: center;
            margin-top: 1rem;
            font-size: 0.8rem;
            color: var(--slate);
        }

        .footer-text a {
            color: var(--brand);
            text-decoration: none;
            font-weight: 600;
        }

        .footer-text a:hover {
            text-decoration: underline;
        }

        .error {
            color: #ef4444;
            font-size: 0.7rem;
            margin-top: 0.15rem;
        }

        .form-group {
            margin-bottom: 0.6rem;
        }

        .status-message {
            color: var(--brand);
            font-size: 0.8rem;
            margin-bottom: 0.75rem;
            padding: 0.4rem 0.6rem;
            background: #f0fdf4;
            border-radius: 6px;
            border-left: 3px solid var(--brand);
        }

        @media (max-width: 480px) {
            body { padding: 0.75rem; }
            .login-card { padding: 1.25rem 1rem; }
            .brand-header img { height: 30px; }
            .brand-title { font-size: 0.75rem; }
            .actions {
                flex-direction: column;
                align-items: stretch;
                gap: 0.5rem;
            }
            .btn-login {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="login-card">
        <!-- Header with Back to Home -->
        <div class="login-header">
            <div></div>
            <a href="http://127.0.0.1:8000/national/dashboard" class="back-home-link">
                <i class="fa-solid fa-home"></i> Home
            </a>
        </div>

        <!-- Brand Header -->
        <div class="brand-header">
            <img src="<?php echo e(asset('images/hsc-logo.png')); ?>" alt="HSC Logo">
            <div class="brand-title">HEALTH SERVICE <span>COMMISSION</span></div>
        </div>

        <!-- Session Status -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('status')): ?>
            <div class="status-message">
                <?php echo e(session('status')); ?>

            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <form method="POST" action="<?php echo e(route('login')); ?>">
            <?php echo csrf_field(); ?>

            <!-- Email -->
            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus autocomplete="username">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="error"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <!-- Password with toggle -->
            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-group">
                    <input id="password" type="password" name="password" required autocomplete="current-password">
                    <button type="button" class="toggle-password" aria-label="Toggle password visibility" onclick="togglePassword()">
                        <svg id="eye-open" viewBox="0 0 24 24">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                        <svg id="eye-closed" viewBox="0 0 24 24" style="display: none;">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/>
                            <line x1="1" y1="1" x2="23" y2="23"/>
                        </svg>
                    </button>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="error"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <!-- Remember Me -->
            <div class="checkbox-group">
                <input id="remember_me" type="checkbox" name="remember">
                <label for="remember_me">Remember me</label>
            </div>

            <!-- Actions -->
            <div class="actions">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Route::has('password.request')): ?>
                    <a class="link-green" href="<?php echo e(route('password.request')); ?>">Forgot your password?</a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <button type="submit" class="btn-login">Log in</button>
            </div>
        </form>

        <!-- Register link -->
        <div class="footer-text">
            Don't have an account?
            <a href="<?php echo e(route('register')); ?>">Create one here</a>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordField = document.getElementById('password');
            const eyeOpen = document.getElementById('eye-open');
            const eyeClosed = document.getElementById('eye-closed');

            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                eyeOpen.style.display = 'none';
                eyeClosed.style.display = 'block';
            } else {
                passwordField.type = 'password';
                eyeOpen.style.display = 'block';
                eyeClosed.style.display = 'none';
            }
        }
    </script>
</body>
</html><?php /**PATH D:\hsc-ohsew-system\resources\views/auth/login.blade.php ENDPATH**/ ?>