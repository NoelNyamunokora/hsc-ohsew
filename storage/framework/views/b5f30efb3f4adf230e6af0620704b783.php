<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>HSC | Incident Report Form</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

    <style>
        :root {
            --brand: #059669;
            --slate: #475569;
            --white: #ffffff;
            --danger: #ef4444;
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

        .incident-card {
            background: var(--white);
            border-radius: 12px;
            padding: 1.5rem 1.25rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.06);
            border-top: 4px solid var(--brand);
            width: 100%;
            max-width: 480px;
        }

        /* Header with Back to Home */
        .card-header {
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
            margin-bottom: 0.75rem;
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

        .form-title {
            text-align: center;
            font-size: 1.1rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 1rem;
        }

        /* Styles for Livewire component - compact */
        .incident-card label {
            font-size: 0.75rem;
            font-weight: 500;
            color: var(--slate);
            margin-bottom: 0.15rem;
            display: block;
        }

        .incident-card input[type="text"],
        .incident-card input[type="email"],
        .incident-card input[type="date"],
        .incident-card input[type="time"],
        .incident-card select,
        .incident-card textarea {
            width: 100%;
            padding: 0.5rem 0.7rem;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            font-size: 0.85rem;
            outline: none;
            transition: border-color 0.2s;
            background: white;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .incident-card input:focus,
        .incident-card select:focus,
        .incident-card textarea:focus {
            border-color: var(--brand);
            box-shadow: 0 0 0 2px rgba(5,150,105,0.15);
        }

        .incident-card .field-group {
            margin-bottom: 0.6rem;
        }

        .incident-card .inline-checkbox {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            margin-top: 0.3rem;
        }

        .incident-card .inline-checkbox input[type="checkbox"] {
            width: 0.9rem;
            height: 0.9rem;
            accent-color: var(--brand);
        }

        .incident-card .inline-checkbox label {
            margin-bottom: 0;
            font-size: 0.8rem;
        }

        .incident-card .error {
            color: var(--danger);
            font-size: 0.7rem;
            margin-top: 0.15rem;
        }

        .incident-card .btn-submit {
            background: var(--brand);
            color: var(--white);
            padding: 0.5rem 1.2rem;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.85rem;
            border: none;
            cursor: pointer;
            width: 100%;
            margin-top: 0.75rem;
            transition: background 0.2s;
        }

        .incident-card .btn-submit:hover {
            background: #047857;
        }

        @media (max-width: 480px) {
            body { padding: 0.75rem; }
            .incident-card { padding: 1.25rem 1rem; }
            .brand-header img { height: 30px; }
            .brand-title { font-size: 0.75rem; }
            .form-title { font-size: 1rem; }
        }
    </style>
</head>
<body>

    <div class="incident-card">
        <!-- Header with Back to Home -->
        <div class="card-header">
            <div></div>
            <a href="http://127.0.0.1:8000/national/dashboard" class="back-home-link">
                <i class="fa-solid fa-home"></i> Home
            </a>
        </div>

        <div class="brand-header">
            <img src="<?php echo e(asset('images/hsc-logo.png')); ?>" alt="HSC Logo">
            <div class="brand-title">HEALTH SERVICE <span>COMMISSION</span></div>
        </div>

        <h2 class="form-title">Incident Report Form</h2>

        
        <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('incident-report');

$__keyOuter = $__key ?? null;

$__key = null;
$__componentSlots = [];

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-3152053176-0', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key, $__componentSlots);

echo $__html;

unset($__html);
unset($__key);
$__key = $__keyOuter;
unset($__keyOuter);
unset($__name);
unset($__params);
unset($__componentSlots);
unset($__split);
?>
    </div>

    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

</body>
</html><?php /**PATH D:\hsc-ohsew-system\resources\views/incidents/report.blade.php ENDPATH**/ ?>