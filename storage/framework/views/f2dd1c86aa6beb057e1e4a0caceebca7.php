<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>HSC | Occupational Health & Safety Portal - Zimbabwe Healthcare Workers</title>
    <meta name="description" content="Report workplace incidents, exposures, and access occupational health services for Zimbabwe healthcare workers. Secure, fast, and confidential.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root {
            --brand: #059669;
            --brand-soft: #ecfdf5;
            --dark: #000000;
            --slate: #475569;
            --light: #f8fafc;
            --white: #ffffff;
            --accent: #ef4444;
            --glass: rgba(255, 255, 255, 0.7);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--light);
            color: #0f172a;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Emergency Banner - Compact */
        .emergency-banner {
            background: linear-gradient(135deg, #fef3c7, #fde68a);
            padding: 0.5rem 5%;
            text-align: center;
            font-weight: 600;
            color: #92400e;
            border-bottom: 2px solid #fbbf24;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            font-size: clamp(0.65rem, 1.2vw, 0.8rem);
            flex-wrap: wrap;
        }
        .emergency-banner i {
            color: #f59e0b;
        }

        /* Fixed Header - Compact */
        header {
            position: fixed;
            top: 0;
            width: 100%;
            padding: 0.5rem 4%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: var(--glass);
            backdrop-filter: blur(12px);
            z-index: 1000;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            font-weight: 800;
            font-size: clamp(0.8rem, 1.8vw, 1.1rem);
            color: var(--brand);
            letter-spacing: -0.02em;
            flex-shrink: 0;
        }
        .logo img {
            height: clamp(32px, 5vw, 50px);
            width: auto;
        }

        .nav-actions {
            display: flex;
            gap: 0.4rem;
            align-items: center;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.3rem;
            padding: 0.4rem 1rem;
            border-radius: 8px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 0.8rem;
            line-height: 1.2;
            height: 36px;
            white-space: nowrap;
            border: 1px solid transparent;
        }
        .btn i {
            width: 1rem;
            height: 1rem;
            flex-shrink: 0;
        }

        .btn-main {
            background: var(--brand);
            color: var(--white);
            box-shadow: 0 4px 12px rgba(5,150,105,0.3);
            border-color: var(--brand);
        }
        .btn-main:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 20px rgba(5,150,105,0.4);
        }

        .btn-ghost {
            color: #0f172a;
            border-color: #e2e8f0;
            background: white;
        }
        .btn-ghost:hover {
            border-color: var(--brand);
            background: var(--brand-soft);
        }

        /* Red edge / cool button for Track Incident */
        .btn-track {
            color: #dc2626;
            border-color: #dc2626;
            background: white;
            box-shadow: 0 0 0 1px #dc2626;
            transition: all 0.3s ease;
        }
        .btn-track:hover {
            background: #dc2626;
            color: white;
            box-shadow: 0 0 20px rgba(220, 38, 38, 0.4);
            transform: scale(1.05);
            border-color: #dc2626;
        }
        .btn-track i {
            color: #dc2626;
            transition: color 0.3s ease;
        }
        .btn-track:hover i {
            color: white;
        }

        @media (max-width: 768px) {
            .btn {
                padding: 0.3rem 0.7rem;
                font-size: 0.7rem;
                height: 32px;
            }
            .btn i {
                width: 0.9rem;
                height: 0.9rem;
            }
        }
        @media (max-width: 480px) {
            .btn {
                padding: 0.2rem 0.5rem;
                font-size: 0.6rem;
                height: 28px;
                border-radius: 6px;
            }
            .btn i {
                display: none;
            }
        }

        /* Hero Section - Compact */
        .hero {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            padding-top: 0;
            min-height: 90vh;
        }

        .hero-content {
            padding: 4rem 4% 3rem 6%;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .hero-content h1 {
            font-size: clamp(1.8rem, 4.5vw, 3rem);
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: -0.04em;
            margin-bottom: 0.4rem;
        }
        .hero-content h1 span {
            background: linear-gradient(90deg, var(--brand), #10b981);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .hero-content p {
            font-size: clamp(0.9rem, 1.2vw, 1.1rem);
            color: var(--slate);
            margin-bottom: 1.5rem;
            max-width: 600px;
            line-height: 1.5;
        }

        .section-tag {
            color: var(--brand);
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            font-size: clamp(0.6rem, 0.8vw, 0.7rem);
            display: block;
            text-align: left;
            margin-bottom: 0.2rem;
        }

        .hero-visual {
            background: linear-gradient(135deg, var(--brand) 0%, #064e3b 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        .hero-visual::after {
            content: '';
            position: absolute;
            width: 150%;
            height: 150%;
            background: url('https://www.transparenttextures.com/patterns/cubes.png');
            opacity: 0.1;
        }

        .floating-card {
            background: var(--white);
            padding: 1.5rem;
            border-radius: 20px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            z-index: 10;
            max-width: 260px;
            transform: rotate(-2deg);
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(-2deg); }
            70% { transform: translateY(-15px) rotate(1deg); }
        }
        /* ========================================
                   RESPONSIVE BREAKPOINTS
                ======================================== */

        @media (max-width: 1024px) {
            .hero {
                grid-template-columns: 1fr;
                min-height: auto;
                padding-top: 70px;
            }
            .hero-visual {
                display: none;
            }
            .hero-content {
                padding: 2.5rem 5%;
                align-items: center;
                text-align: center;
            }
            .hero-content h1 {
                font-size: clamp(2rem, 5vw, 2.8rem);
            }
            .hero-content p {
                max-width: 100%;
            }
            .section-tag {
                text-align: center;
            }
            .floating-card {
                display: none;
            }
        }

        @media (max-width: 768px) {
            header {
                padding: 0.4rem 3%;
                flex-wrap: wrap;
                gap: 0.3rem;
            }
            .logo {
                font-size: 0.8rem;
                gap: 0.2rem;
            }
            .logo img {
                height: 34px;
            }
            .nav-actions {
                gap: 0.3rem;
                width: 100%;
                justify-content: center;
                margin-top: 0.1rem;
            }
            .hero-content {
                padding: 2rem 4%;
            }
            .hero-content h1 {
                font-size: clamp(1.5rem, 4.5vw, 2.2rem);
            }
            .hero-content p {
                font-size: 0.85rem;
                margin-bottom: 1rem;
            }
            .emergency-banner {
                font-size: 0.65rem;
                padding: 0.4rem 3%;
            }
        }

        @media (max-width: 480px) {
            header {
                padding: 0.3rem 3%;
            }
            .logo {
                font-size: 0.65rem;
            }
            .logo img {
                height: 28px;
            }
            .nav-actions {
                gap: 0.2rem;
            }
            .hero-content {
                padding: 1.5rem 4%;
            }
            .hero-content h1 {
                font-size: clamp(1.2rem, 4vw, 1.8rem);
            }
            .hero-content p {
                font-size: 0.75rem;
                margin-bottom: 0.8rem;
            }
            .section-tag {
                font-size: 0.55rem;
            }
            .emergency-banner {
                font-size: 0.55rem;
                padding: 0.3rem 3%;
                flex-direction: column;
                gap: 0.1rem;
            }
        }

        @media (min-width: 1440px) {
            .hero-content {
                padding: 6rem 10% 5rem 12%;
            }
            .hero-content h1 {
                font-size: 3.8rem;
            }
            .hero-content p {
                font-size: 1.2rem;
                max-width: 700px;
            }
            .floating-card {
                max-width: 320px;
                padding: 2rem;
            }
        }

        /* Additional style for the track button in hero */
        .track-action {
            margin-top: 1.5rem;
            display: flex;
            gap: 0.8rem;
            flex-wrap: wrap;
        }
        .track-action .btn {
            font-size: 0.9rem;
            padding: 0.5rem 1.4rem;
            height: 42px;
        }

        @media (max-width: 768px) {
            .track-action {
                justify-content: center;
            }
            .track-action .btn {
                font-size: 0.8rem;
                padding: 0.4rem 1.2rem;
                height: 38px;
            }
        }
        @media (max-width: 480px) {
            .track-action .btn {
                font-size: 0.7rem;
                padding: 0.3rem 0.9rem;
                height: 34px;
            }
        }
    </style>
</head>
<body>

    <!-- Emergency Banner -->
    <div class="emergency-banner">
        <i data-lucide="phone"></i>
        <span>Emergency? Call HSC Hotline: <strong>+263 XXX XXXX</strong> or email <strong>safety@hsc.gov.zw</strong></span>
    </div>

    <!-- Fixed Header -->
    <header>
        <div class="logo">
            <img src="<?php echo e(asset('images/hsc-logo.png')); ?>" alt="HSC Logo">
            HEALTH SERVICE COMMISSION
        </div>
        <div class="nav-actions">
            <a href="<?php echo e(route('incidents.create')); ?>" class="btn btn-main">
                <i data-lucide="plus-circle"></i>
                Report Incident
            </a>
            <a href="<?php echo e(route('login')); ?>" class="btn btn-ghost">Log In</a>
            <a href="<?php echo e(route('register')); ?>" class="btn btn-main">Register</a>
        </div>
    </header>

    <main>
        <section class="hero">
            <div class="hero-content">
                <span class="section-tag">Secure & Confidential</span>
                <h1>Occupational <span>Health</span> Reimagined.</h1>
                <p>Empowering Zimbabwe's healthcare workforce with a modern, secure, and comprehensive occupational health, safety, exposure and wellness management system. Report incidents confidentially, track your cases, and access the support you deserve.</p>

                <!-- Track Incident button with RED EDGE -->
                <div class="track-action">
                    <a href="<?php echo e(route('incidents.track')); ?>" class="btn btn-track" style="display: inline-flex; margin: 0 auto;">
                        <i data-lucide="search"></i> Track Incident
                    </a>
                </div>
            </div>
            <div class="hero-visual">
                <div class="floating-card">
                    <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                        <div style="width: 36px; height: 36px; background: #dcfce7; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #166534;">
                            <i data-lucide="check" size="18"></i>
                        </div>
                        <div>
                            <div style="font-weight: 800; font-size: 0.8rem;">Incident Verified</div>
                            <div style="font-size: 0.65rem; color: var(--slate);">By Supervisor</div>
                        </div>
                    </div>
                    <div style="height: 6px; width: 100%; background: #f1f5f9; border-radius: 4px; overflow: hidden;">
                        <div style="height: 100%; width: 100%; background: var(--brand);"></div>
                    </div>
                    <div style="margin-top: 0.5rem; font-size: 0.6rem; color: var(--slate); text-align: right;">Verified within 48h</div>
                </div>
            </div>
        </section>
    </main>

    <script>
        lucide.createIcons();
    </script>
</body>
</html><?php /**PATH D:\hsc-ohsew-system\resources\views/welcome.blade.php ENDPATH**/ ?>