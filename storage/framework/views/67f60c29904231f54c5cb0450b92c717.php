<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful - Health Service Commission</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js" crossorigin="anonymous"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Inter"', 'sans-serif'] },
                    colors: {
                        brand: {
                            DEFAULT: '#0d7a3d',
                            light: '#1bb74d',
                            dark: '#0a5f30',
                        },
                        navy: '#1e3a5f',
                    }
                }
            }
        }
    </script>
    <style>
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeOut {
            from {
                opacity: 1;
            }
            to {
                opacity: 0;
            }
        }

        .animate-slide-in {
            animation: slideIn 0.6s ease-out;
        }

        .animate-fade-out {
            animation: fadeOut 1s ease-in-out forwards;
            animation-delay: 4s;
        }

        .checkmark {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: block;
            stroke-width: 2;
            stroke: #fff;
            stroke-miterlimit: 10;
            margin: 10% auto;
            box-shadow: inset 0px 0px 0px #0d7a3d;
            animation: fill .4s ease-in-out .4s forwards, scale .3s ease-in-out .9s both;
        }

        @keyframes stroke {
            100% {
                stroke-dashoffset: 0;
            }
        }

        @keyframes scale {
            0%, 100% {
                transform: none;
            }
            50% {
                transform: scale3d(1.1, 1.1, 1);
            }
        }

        @keyframes fill {
            100% {
                box-shadow: inset 0px 0px 0px 30px #0d7a3d;
            }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 to-slate-100 min-h-screen flex items-center justify-center p-4">

    <div class="max-w-md w-full animate-slide-in">
        <div class="bg-white rounded-2xl shadow-xl p-8 text-center">
            <!-- Success Icon -->
            <div class="mb-6">
                <svg class="checkmark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
                    <circle class="checkmark__circle" cx="26" cy="26" r="25" fill="none"/>
                    <path class="checkmark__check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8"/>
                </svg>
            </div>

            <!-- Success Message -->
            <h1 class="text-2xl font-bold text-navy mb-2">Registration Successful!</h1>
            <p class="text-slate-600 mb-2">Welcome to the Health Service Commission of Zimbabwe system.</p>
            <p class="text-sm text-slate-500 mb-6">Your account has been created and is pending admin approval.</p>

            <!-- Status Info -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                <p class="text-sm text-blue-900">
                    <i class="fa-solid fa-info-circle mr-2 text-blue-600"></i>
                    You will receive an email once your account has been approved.
                </p>
            </div>

            <!-- Redirect Message -->
            <div class="mb-4">
                <p class="text-slate-600 mb-3">Redirecting you to login page...</p>
                <div class="w-full h-1 bg-slate-200 rounded-full overflow-hidden">
                    <div class="h-full bg-brand animate-pulse" style="width: 33%; animation: progressBar 5s ease-in-out forwards;"></div>
                </div>
            </div>

            <!-- Countdown -->
            <p class="text-sm text-slate-500 mb-6">
                Redirecting in <span id="countdown">5</span> seconds...
            </p>

            <!-- Manual Redirect Button -->
            <a href="<?php echo e(route('login')); ?>" class="inline-block w-full bg-brand hover:bg-brand-dark text-white font-semibold py-3 px-6 rounded-lg transition-colors duration-200">
                Go to Login Now
            </a>
        </div>

        <!-- Footer -->
        <div class="text-center mt-6">
            <p class="text-sm text-slate-500">
                © 2026 Health Service Commission of Zimbabwe
            </p>
        </div>
    </div>

    <style>
        @keyframes progressBar {
            0% { width: 0%; }
            100% { width: 100%; }
        }
    </style>

    <script>
        // Countdown timer
        let countdown = 5;
        const countdownElement = document.getElementById('countdown');

        const timer = setInterval(() => {
            countdown--;
            countdownElement.textContent = countdown;

            if (countdown <= 0) {
                clearInterval(timer);
                // Redirect to login
                window.location.href = "<?php echo e(route('login')); ?>";
            }
        }, 1000);

        // Allow click on background to stop countdown (optional)
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                clearInterval(timer);
            }
        });
    </script>

</body>
</html>
<?php /**PATH D:\hsc-ohsew-system\resources\views/auth/register-success.blade.php ENDPATH**/ ?>