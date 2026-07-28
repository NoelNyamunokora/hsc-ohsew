<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Your Incident Case</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f1f5f9;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        .container {
            max-width: 480px;
            width: 100%;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border-top: 4px solid #0d7a3d;
            overflow: hidden;
        }

        /* Header with Back to Home */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 1.25rem 0;
        }

        .back-home-link {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            font-size: 0.65rem;
            font-weight: 500;
            color: #475569;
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

        .header {
            background: #0d7a3d;
            color: white;
            padding: 1.25rem 1.25rem 1rem;
            text-align: center;
        }

        .header h1 {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 0.15rem;
        }

        .header p {
            font-size: 0.75rem;
            opacity: 0.9;
        }

        .content {
            padding: 1.25rem;
        }

        .alert {
            padding: 0.6rem 0.8rem;
            border-radius: 6px;
            margin-bottom: 1rem;
            display: flex;
            align-items: flex-start;
            gap: 0.5rem;
            font-size: 0.8rem;
            line-height: 1.4;
            border-left: 4px solid transparent;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left-color: #28a745;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border-left-color: #dc3545;
        }

        .alert-icon {
            font-size: 1rem;
            flex-shrink: 0;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        label {
            display: block;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 0.2rem;
            font-size: 0.75rem;
        }

        input {
            width: 100%;
            padding: 0.5rem 0.7rem;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            font-size: 0.85rem;
            transition: all 0.3s;
            font-family: inherit;
            background: white;
        }

        input:focus {
            outline: none;
            border-color: #0d7a3d;
            box-shadow: 0 0 0 2px rgba(13, 122, 61, 0.12);
        }

        .input-hint {
            font-size: 0.65rem;
            color: #94a3b8;
            margin-top: 0.15rem;
        }

        .input-hint.error {
            color: #dc3545;
        }

        .btn {
            width: 100%;
            padding: 0.5rem 1rem;
            background: #0d7a3d;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
        }

        .btn:hover {
            background: #0b6b34;
        }

        .footer {
            text-align: center;
            padding: 0.75rem;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
        }

        .footer a {
            color: #0d7a3d;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.75rem;
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            transition: color 0.3s;
        }

        .footer a:hover {
            color: #1bb74d;
        }

        @media (max-width: 480px) {
            body { padding: 0.75rem; }
            .header { padding: 1rem; }
            .header h1 { font-size: 1rem; }
            .content { padding: 1rem; }
            .page-header { padding: 0.5rem 1rem 0; }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header with Back to Home -->
        <div class="page-header">
            <div></div>
            <a href="http://127.0.0.1:8000/national/dashboard" class="back-home-link">
                <i class="fa-solid fa-home"></i> Home
            </a>
        </div>

        <div class="header">
            <h1>Track Your Incident Case</h1>
            <p>Enter your details to check your case status</p>
        </div>

        <div class="content">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
                <div class="alert alert-success">
                    <span class="alert-icon">✓</span>
                    <div><?php echo e(session('success')); ?></div>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('error')): ?>
                <div class="alert alert-error">
                    <span class="alert-icon">⚠</span>
                    <div><?php echo e(session('error')); ?></div>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <form action="<?php echo e(route('incidents.track.submit')); ?>" method="POST">
                <?php echo csrf_field(); ?>

                <div class="form-group">
                    <label for="incident_number">Incident Number</label>
                    <input 
                        type="text" 
                        id="incident_number" 
                        name="incident_number" 
                        placeholder="INC-2026-00123"
                        value="<?php echo e(old('incident_number')); ?>"
                        required
                        autofocus
                    >
                    <div class="input-hint">Format: INC-YYYY-XXXXX (e.g., INC-2026-00123)</div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['incident_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="input-hint error"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="worker_phone">Your Phone Number</label>
                    <input 
                        type="text" 
                        id="worker_phone" 
                        name="worker_phone" 
                        placeholder="0771234567"
                        value="<?php echo e(old('worker_phone')); ?>"
                        required
                    >
                    <div class="input-hint">Enter the phone number you provided when reporting</div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['worker_phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="input-hint error"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <button type="submit" class="btn">
                    <i class="fa-solid fa-search"></i>
                    Track My Case
                </button>
            </form>
        </div>

        <div class="footer">
            <a href="<?php echo e(url('/')); ?>">
                <i class="fa-solid fa-arrow-left"></i>
                Return to Home
            </a>
        </div>
    </div>
</body>
</html><?php /**PATH D:\hsc-ohsew-system\resources\views/incidents/track.blade.php ENDPATH**/ ?>