<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Forgot Password - HSC Portal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --brand: #059669;
            --brand-dark: #047857;
            --slate: #475569;
            --dark: #0f172a;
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

        .container {
            width: 100%;
            max-width: 400px;
        }

        .card {
            background: var(--white);
            border-radius: 12px;
            padding: 1.5rem 1.25rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.06);
            border-top: 4px solid var(--brand);
            position: relative;
        }

        /* Header with Back to Home */
        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 0.5rem;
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

        .icon-container {
            width: 40px;
            height: 40px;
            background: #f0fdf4;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 0.75rem;
            color: var(--brand);
        }

        .header {
            text-align: center;
            margin-bottom: 1rem;
        }

        .header h1 {
            font-size: 1.1rem;
            font-weight: 800;
            color: var(--dark);
            margin-bottom: 0.2rem;
        }

        .header p {
            color: var(--slate);
            font-size: 0.8rem;
            line-height: 1.3;
            max-width: 320px;
            margin: 0 auto;
        }

        .form-group {
            margin-bottom: 0.75rem;
        }

        label {
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 0.2rem;
            display: block;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 0.6rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--slate);
            pointer-events: none;
        }

        input[type="email"] {
            width: 100%;
            padding: 0.5rem 0.7rem 0.5rem 2.2rem;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            font-size: 0.85rem;
            outline: none;
            transition: all 0.2s;
            background: var(--white);
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        input:focus {
            border-color: var(--brand);
            box-shadow: 0 0 0 2px rgba(5, 150, 105, 0.15);
        }

        input::placeholder {
            color: #cbd5e1;
        }

        .btn-submit {
            width: 100%;
            background: var(--brand);
            color: var(--white);
            padding: 0.5rem;
            border-radius: 6px;
            font-weight: 700;
            font-size: 0.85rem;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
        }

        .btn-submit:hover {
            background: var(--brand-dark);
        }

        .back-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            color: var(--slate);
            text-decoration: none;
            font-size: 0.75rem;
            margin-top: 0.75rem;
            transition: color 0.2s;
            font-weight: 500;
        }

        .back-link:hover {
            color: var(--brand);
        }

        .alert {
            padding: 0.5rem 0.6rem;
            border-radius: 6px;
            margin-bottom: 0.75rem;
            display: flex;
            align-items: flex-start;
            gap: 0.4rem;
            font-size: 0.75rem;
            line-height: 1.4;
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #6ee7b7;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }

        .alert-icon {
            flex-shrink: 0;
            margin-top: 1px;
        }

        .info-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 0.5rem 0.6rem;
            margin-top: 0.75rem;
            display: flex;
            gap: 0.4rem;
            align-items: flex-start;
        }

        .info-box-icon {
            color: var(--brand);
            flex-shrink: 0;
            margin-top: 1px;
        }

        .info-box-content {
            color: #475569;
            font-size: 0.7rem;
            line-height: 1.3;
        }

        .info-box-content strong {
            display: block;
            margin-bottom: 0.1rem;
            color: #047857;
            font-size: 0.75rem;
        }

        @media (max-width: 480px) {
            body { padding: 0.75rem; }
            .card { padding: 1.25rem 1rem; }
            .header h1 { font-size: 1rem; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <!-- Header with Back to Home -->
            <div class="card-header">
                <div></div>
                <a href="http://127.0.0.1:8000/national/dashboard" class="back-home-link">
                    <i class="fa-solid fa-home"></i> Home
                </a>
            </div>

            <div class="icon-container">
                <i data-lucide="key-round" size="24"></i>
            </div>

            <div class="header">
                <h1>Forgot password?</h1>
                <p>Enter your email and we'll send you a reset link.</p>
            </div>

            <!-- Session Status -->
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('status')): ?>
                <div class="alert alert-success">
                    <i data-lucide="check-circle" size="14" class="alert-icon"></i>
                    <div><?php echo e(session('status')); ?></div>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
                <div class="alert alert-error">
                    <i data-lucide="alert-circle" size="14" class="alert-icon"></i>
                    <div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <?php echo e($error); ?>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <form method="POST" action="<?php echo e(route('password.email')); ?>">
                <?php echo csrf_field(); ?>

                <div class="form-group">
                    <label for="email">Email address</label>
                    <div class="input-wrapper">
                        <i data-lucide="mail" size="16" class="input-icon"></i>
                        <input 
                            id="email" 
                            type="email" 
                            name="email" 
                            value="<?php echo e(old('email')); ?>" 
                            required 
                            autofocus
                            placeholder="you@example.com"
                        >
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    <i data-lucide="send" size="16"></i>
                    <span>Send Reset Link</span>
                </button>
            </form>

            <a href="<?php echo e(route('login')); ?>" class="back-link">
                <i data-lucide="arrow-left" size="14"></i>
                Back to login
            </a>

            <div class="info-box">
                <i data-lucide="info" size="14" class="info-box-icon"></i>
                <div class="info-box-content">
                    <strong>What happens next?</strong>
                    You'll receive an email with a secure reset link (valid for 60 minutes).
                </div>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html><?php /**PATH D:\hsc-ohsew-system\resources\views/auth/forgot-password.blade.php ENDPATH**/ ?>