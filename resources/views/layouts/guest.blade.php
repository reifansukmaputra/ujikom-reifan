<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Galeri Sekolah') }} - Auth</title>
    <!-- Bootstrap & Fonts -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #8b7070;
            --primary-dark: #715a5a;
            --primary-light: #a08888;
            --secondary-color: #5d4a4a;
            --accent-color: #9d8080;
            --bg-primary: #0a0f1a;
            --bg-secondary: #0f1526;
            --bg-card: rgba(20, 28, 45, 0.92);
            --border-color: rgba(139, 112, 112, 0.15);
            --text-primary: #f3f4f6;
            --text-secondary: #9ca3af;
            --text-muted: #6b7280;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            min-height: 100vh;
            background: 
                radial-gradient(ellipse 1200px 500px at 25% 10%, rgba(139, 112, 112, 0.15), transparent 50%),
                radial-gradient(ellipse 1000px 400px at 75% 90%, rgba(113, 90, 90, 0.12), transparent 50%),
                linear-gradient(180deg, #0a0f1a 0%, #0f1526 50%, #0a0f1a 100%);
            background-attachment: fixed;
            color: var(--text-primary);
            line-height: 1.6;
            letter-spacing: -0.01em;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            overflow-x: hidden;
        }

        /* Animated Background Orbs */
        body::before,
        body::after {
            content: '';
            position: fixed;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.08;
            animation: float 20s ease-in-out infinite;
            pointer-events: none;
            z-index: 0;
        }
        
        body::before {
            width: 600px;
            height: 600px;
            background: var(--primary-color);
            top: -300px;
            right: -200px;
            animation-delay: -5s;
        }
        
        body::after {
            width: 500px;
            height: 500px;
            background: var(--accent-color);
            bottom: -250px;
            left: -150px;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(30px, -30px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Container */
        .auth-container {
            position: relative;
            z-index: 1;
            animation: fadeInUp 0.8s ease-out;
        }

        /* Typography */
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Poppins', sans-serif;
            letter-spacing: -0.02em;
            font-weight: 700;
            color: var(--text-primary);
        }
        
        h2 { font-size: 1.75rem; margin-bottom: 0.5rem; }
        h3 { font-size: 1.35rem; font-weight: 600; }
        
        label {
            font-weight: 600;
            font-size: 0.875rem;
            letter-spacing: 0.01em;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }
        
        .small, small { 
            color: var(--text-secondary);
            font-size: 0.875rem;
        }

        /* Brand Mark */
        .brand-mark {
            width: 72px;
            height: 72px;
            border-radius: 18px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--accent-color) 100%);
            color: white;
            font-size: 2rem;
            box-shadow: 
                0 20px 40px rgba(139, 112, 112, 0.3),
                0 0 0 1px rgba(255, 255, 255, 0.1) inset;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        
        .brand-mark::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        
        .brand-mark:hover {
            transform: translateY(-4px) scale(1.05);
            box-shadow: 
                0 25px 50px rgba(139, 112, 112, 0.4),
                0 0 0 1px rgba(255, 255, 255, 0.15) inset;
        }
        
        .brand-mark:hover::before {
            left: 100%;
        }

        .brand-title {
            font-weight: 700;
            font-size: 1.5rem;
            letter-spacing: -0.03em;
            background: linear-gradient(135deg, var(--text-primary) 0%, var(--text-secondary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.25rem;
        }
        
        .brand-subtitle {
            color: var(--text-muted);
            font-size: 0.875rem;
            font-weight: 500;
            letter-spacing: 0.02em;
        }

        /* Auth Card */
        .auth-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 24px;
            box-shadow: 
                0 25px 60px rgba(0, 0, 0, 0.4),
                0 0 0 1px rgba(255, 255, 255, 0.03) inset;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            padding: 2.5rem;
            position: relative;
            overflow: hidden;
            animation: slideIn 0.6s ease-out 0.2s both;
        }
        
        .auth-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(139, 112, 112, 0.3), transparent);
        }

        /* Form Controls */
        .form-control {
            background: rgba(15, 22, 41, 0.6);
            border: 1.5px solid rgba(139, 112, 112, 0.2);
            border-radius: 12px;
            color: var(--text-primary);
            padding: 0.875rem 1rem;
            font-size: 0.95rem;
            font-weight: 500;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        
        .form-control::placeholder {
            color: var(--text-muted);
            opacity: 0.6;
        }
        
        .form-control:hover {
            border-color: rgba(139, 112, 112, 0.35);
            background: rgba(15, 22, 41, 0.8);
        }
        
        .form-control:focus {
            background: rgba(15, 22, 41, 0.9);
            border-color: var(--primary-color);
            box-shadow: 
                0 0 0 4px rgba(139, 112, 112, 0.15),
                0 4px 12px rgba(0, 0, 0, 0.15);
            outline: none;
        }

        /* Checkbox */
        .form-check-input {
            width: 1.125rem;
            height: 1.125rem;
            border: 2px solid rgba(139, 112, 112, 0.3);
            border-radius: 6px;
            background-color: rgba(15, 22, 41, 0.6);
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .form-check-input:checked {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(139, 112, 112, 0.2);
        }
        
        .form-check-input:focus {
            box-shadow: 0 0 0 3px rgba(139, 112, 112, 0.2);
            border-color: var(--primary-color);
        }
        
        .form-check-label {
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--text-secondary);
            cursor: pointer;
            user-select: none;
        }

        /* Buttons */
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            border: none;
            color: #ffffff;
            font-weight: 700;
            font-size: 1rem;
            padding: 0.875rem 1.5rem;
            border-radius: 12px;
            letter-spacing: 0.02em;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 
                0 8px 20px rgba(139, 112, 112, 0.3),
                0 0 0 1px rgba(255, 255, 255, 0.1) inset;
            position: relative;
            overflow: hidden;
        }
        
        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--primary-light) 0%, var(--primary-color) 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 
                0 12px 28px rgba(139, 112, 112, 0.4),
                0 0 0 1px rgba(255, 255, 255, 0.15) inset;
        }
        
        .btn-primary:hover::before {
            opacity: 1;
        }
        
        .btn-primary:active {
            transform: translateY(0);
            box-shadow: 
                0 4px 12px rgba(139, 112, 112, 0.3),
                0 0 0 1px rgba(255, 255, 255, 0.1) inset;
        }
        
        .btn-primary span {
            position: relative;
            z-index: 1;
        }

        /* Links */
        a {
            color: var(--text-secondary);
            text-decoration: none;
            transition: all 0.2s ease;
            font-weight: 500;
        }
        
        a:hover {
            color: var(--primary-light);
        }
        
        .forgot-password {
            font-size: 0.9rem;
            color: var(--primary-light);
            font-weight: 600;
        }
        
        .forgot-password:hover {
            color: var(--primary-color);
            text-decoration: underline;
        }

        /* Alert */
        .alert {
            border-radius: 12px;
            border: 1px solid rgba(139, 112, 112, 0.2);
            padding: 1rem 1.25rem;
            font-size: 0.9rem;
            font-weight: 500;
        }
        
        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            color: #6ee7b7;
            border-color: rgba(16, 185, 129, 0.3);
        }

        /* Error Messages */
        .text-danger {
            color: #fca5a5 !important;
            font-size: 0.85rem;
            font-weight: 500;
            margin-top: 0.375rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .auth-card {
                padding: 2rem 1.5rem;
                border-radius: 20px;
            }
            
            .brand-mark {
                width: 64px;
                height: 64px;
                font-size: 1.75rem;
            }
            
            .brand-title {
                font-size: 1.25rem;
            }
            
            h2 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="container py-5 auth-container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="text-center mb-4">
                    <a href="/" class="text-decoration-none d-inline-block">
                        <div class="brand-mark mb-3 mx-auto">
                            <i class="fas fa-camera"></i>
                        </div>
                        <div class="brand-title">Galeri Sekolah</div>
                        <div class="brand-subtitle">Sistem Manajemen Galeri</div>
                    </a>
                </div>
                <div class="auth-card">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/js/all.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
