<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Login | Oromia Bureau of Agriculture</title>
    <!-- Google Fonts + Font Awesome + Bootstrap -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Inter', sans-serif;
            background: #eef3ea;
            height: 100vh;
            overflow: hidden;
        }
        :root {
            --primary-dark: #1a4d2e;
            --primary: #2b6e3c;
            --primary-light: #eaf7e6;
            --accent-gold: #d9a13b;
            --gray-light: #f8fafc;
        }
        .login-wrapper {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }
        /* Left side - brand & illustration (inspired by moa.gov.et aesthetic) */
        .login-hero {
            flex: 1;
            background: linear-gradient(135deg, #0c2f1b 0%, #154e29 100%);
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 3rem;
            color: white;
            overflow: hidden;
        }
        .login-hero::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" opacity="0.08"><path fill="none" stroke="%23ffffff" stroke-width="1.2" d="M769 229L1037 260.9M927 880L731 737 520 660 309 538 40 599 295 764 126.5 879.5 40 599-197 493 102 382-31 229 126.5 79.5-69-63"/><path fill="none" stroke="%23ffffff" stroke-width="0.8" d="M192 352L300 464 391 522 531 600 650 694 711 766 801 820"/><circle cx="276" cy="158" r="8"/><circle cx="557" cy="427" r="12"/></svg>');
            background-repeat: repeat;
            background-size: 60px;
            opacity: 0.12;
            pointer-events: none;
        }
        .brand-icon {
            font-size: 3.5rem;
            color: var(--accent-gold);
            margin-bottom: 1rem;
        }
        .login-hero h1 {
            font-weight: 800;
            font-size: 2.3rem;
            letter-spacing: -0.02em;
        }
        .hero-quote {
            margin-top: 2rem;
            border-left: 3px solid var(--accent-gold);
            padding-left: 1.2rem;
            font-style: italic;
            opacity: 0.9;
        }
        /* Right side - login form */
        .login-form-container {
            flex: 1;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            box-shadow: -8px 0 30px rgba(0, 0, 0, 0.05);
        }
        .login-card {
            width: 100%;
            max-width: 440px;
        }
        .login-header {
            margin-bottom: 2rem;
        }
        .login-header h3 {
            font-weight: 800;
            color: var(--primary-dark);
        }
        .input-group-custom {
            border-radius: 1rem;
            border: 1px solid #e2e8f0;
            transition: all 0.2s;
            background: #ffffff;
        }
        .input-group-custom:focus-within {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(43, 110, 60, 0.1);
        }
        .input-group-text {
            background: transparent;
            border: none;
            color: #94a3b8;
        }
        .form-control {
            border: none;
            padding: 0.75rem 0;
            font-size: 0.95rem;
            background: transparent;
        }
        .form-control:focus {
            box-shadow: none;
            background: transparent;
        }
        .btn-login {
            background: var(--primary);
            border: none;
            padding: 0.85rem;
            font-weight: 700;
            border-radius: 2rem;
            transition: all 0.2s;
            font-size: 1rem;
        }
        .btn-login:hover {
            background: #135c2d;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(27, 94, 46, 0.25);
        }
        .forgot-link, .register-link {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.85rem;
        }
        .forgot-link:hover, .register-link:hover {
            text-decoration: underline;
        }
        .separator {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 1.5rem 0;
        }
        .separator::before, .separator::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #e2e8f0;
        }
        .separator span {
            padding: 0 0.8rem;
            color: #94a3b8;
            font-size: 0.75rem;
        }
        .btn-outline-secondary-custom {
            border-radius: 2rem;
            border: 1px solid #cbd5e1;
            padding: 0.6rem;
            font-weight: 500;
            transition: 0.2s;
        }
        .btn-outline-secondary-custom:hover {
            background: #f8fafc;
            border-color: var(--primary);
        }
        @media (max-width: 768px) {
            .login-wrapper {
                flex-direction: column;
            }
            .login-hero {
                padding: 2rem;
                text-align: center;
            }
            .hero-quote {
                border-left: none;
                border-top: 2px solid var(--accent-gold);
                padding-top: 1rem;
            }
            body {
                overflow: auto;
                height: auto;
            }
        }
        .alert-message {
            font-size: 0.8rem;
            margin-top: 0.5rem;
        }
        .stat-badge-login {
            background: rgba(255,215,120,0.18);
            border-radius: 40px;
            padding: 0.3rem 1rem;
            display: inline-block;
            font-size: 0.75rem;
        }
    </style>
</head>
<body>
<div class="login-wrapper">
    <!-- Left Side: Hero / Branding (similar to MoA style) -->
    <div class="login-hero">
        <div>
            <div class="brand-icon">
                <i class="fas fa-seedling"></i>
            </div>
            <h1>Oromia Bureau<br>of Agriculture</h1>
            <p class="mt-3 opacity-75">Driving agricultural transformation, ensuring food security and sustainable development.</p>
            <div class="hero-quote">
                <i class="fas fa-quote-left me-2" style="color: var(--accent-gold);"></i> Beyond Production! ከማምረት በላይ!
            </div>
            <div class="mt-5 d-none d-md-block">
                <div class="stat-badge-login">
                    <i class="fas fa-tractor me-1"></i> Empowering 2.8M+ farmers
                </div>
                <div class="stat-badge-login ms-2 mt-2">
                    <i class="fas fa-chart-line me-1"></i> Largest wheat producer in Africa
                </div>
            </div>
        </div>
    </div>

    <!-- Right Side: Login Form -->
    <div class="login-form-container">
        <div class="login-card">
            <div class="login-header text-center text-md-start">
                <h3>Welcome back</h3>
                <p class="text-muted">Sign in to access your dashboard & manage agricultural services</p>
            </div>
<form method="POST" action="{{ route('login') }}">
    @csrf

    @if ($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <input type="email" name="email" placeholder="Email" required class="form-control mb-2">

    <input type="password" name="password" placeholder="Password" required class="form-control mb-2">

    <label>
        <input type="checkbox" name="remember"> Remember me
    </label>

    <button type="submit" class="btn btn-success w-100">Login</button>
</form></div>

<!-- Bootstrap JS + custom validation demo (mock login) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Toggle password visibility
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('passwordInput');
    const toggleIcon = document.getElementById('toggleIcon');

    if (togglePassword) {
        togglePassword.addEventListener('click', function () {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            toggleIcon.classList.toggle('fa-eye');
            toggleIcon.classList.toggle('fa-eye-slash');
        });
    }

    // Simple login demo with validation & feedback (mock authentication)
    const loginForm = document.getElementById('loginForm');
    const demoAlert = document.getElementById('demoAlert');
    const alertMsgSpan = document.getElementById('alertMsg');

    loginForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const email = document.getElementById('emailInput').value.trim();
        const password = document.getElementById('passwordInput').value.trim();

        // Basic demo validation (show attractive feedback)
        if (!email || !password) {
            showAlert('Please fill in both email and password fields.', 'warning');
            return;
        }

        if (!email.includes('@') || !email.includes('.')) {
            showAlert('Enter a valid email address (e.g., user@oromiaboagri.gov.et)', 'warning');
            return;
        }

        if (password.length < 4) {
            showAlert('Password must be at least 4 characters (demo purpose).', 'warning');
            return;
        }

        // Mock successful login - simulate redirect to dashboard (like moa portal)
        showAlert('✅ Login successful! Redirecting to dashboard...', 'success');
        setTimeout(() => {
            // demo redirection (just a placeholder alert)
            alert("Demo: Welcome to Oromia Bureau of Agriculture Employee Portal.\n(Redirect to dashboard)");
            // In real scenario: window.location.href = "/dashboard";
        }, 1200);
    });

    function showAlert(message, type) {
        if (demoAlert) {
            alertMsgSpan.innerText = message;
            demoAlert.classList.remove('alert-warning', 'alert-success', 'alert-danger');
            if (type === 'warning') demoAlert.classList.add('alert-warning');
            else if (type === 'success') demoAlert.classList.add('alert-success');
            else demoAlert.classList.add('alert-danger');
            demoAlert.style.display = 'block';
            setTimeout(() => {
                demoAlert.style.display = 'none';
            }, 4000);
        } else {
            alert(message);
        }
    }

    // Additional interaction for register / forgot links (smooth alerts)
    document.querySelectorAll('.forgot-link, .register-link').forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            showAlert('Demo: Password reset / registration feature will be available soon. Please contact HR.', 'info');
        });
    });
</script>
</body>
</html>