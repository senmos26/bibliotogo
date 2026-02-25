<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BiblioToGo - Bibliothèque IFTS</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #1e3a5f 0%, #2563eb 50%, #3b82f6 100%);
            font-family: 'Figtree', sans-serif;
            min-height: 100vh;
            margin: 0;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            position: relative;
            overflow: hidden;
        }

        /* Animated background */
        body::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(ellipse at 20% 50%, rgba(255,255,255,0.08) 0%, transparent 50%),
                        radial-gradient(ellipse at 80% 20%, rgba(255,255,255,0.06) 0%, transparent 50%),
                        radial-gradient(ellipse at 50% 80%, rgba(255,255,255,0.04) 0%, transparent 50%);
            animation: bgShift 15s ease-in-out infinite alternate;
            pointer-events: none;
        }

        @keyframes bgShift {
            0% { transform: translate(0, 0) rotate(0deg); }
            100% { transform: translate(2%, 2%) rotate(3deg); }
        }

        /* Floating book shapes */
        .floating-shape {
            position: absolute;
            opacity: 0.06;
            pointer-events: none;
        }
        .floating-shape.s1 {
            top: 8%;
            left: 5%;
            width: 80px;
            height: 100px;
            border: 3px solid white;
            border-radius: 4px;
            animation: floatA 8s ease-in-out infinite;
        }
        .floating-shape.s2 {
            bottom: 12%;
            right: 6%;
            width: 60px;
            height: 80px;
            border: 3px solid white;
            border-radius: 4px;
            animation: floatB 10s ease-in-out infinite;
        }
        .floating-shape.s3 {
            top: 55%;
            left: 7%;
            width: 50px;
            height: 65px;
            border: 3px solid white;
            border-radius: 4px;
            animation: floatC 12s ease-in-out infinite;
        }
        .floating-shape.s4 {
            top: 20%;
            right: 10%;
            width: 45px;
            height: 58px;
            border: 3px solid white;
            border-radius: 4px;
            animation: floatA 14s ease-in-out infinite reverse;
        }

        @keyframes floatA {
            0%, 100% { transform: translateY(0) rotate(-15deg); }
            50% { transform: translateY(-20px) rotate(-15deg); }
        }
        @keyframes floatB {
            0%, 100% { transform: translateY(0) rotate(10deg); }
            50% { transform: translateY(-15px) rotate(10deg); }
        }
        @keyframes floatC {
            0%, 100% { transform: translateY(0) rotate(20deg); }
            50% { transform: translateY(-18px) rotate(20deg); }
        }

        .main-container {
            position: relative;
            z-index: 1;
            text-align: center;
            padding: 20px;
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            0% { opacity: 0; transform: translateY(20px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        /* Logo */
        .logo-section {
            margin-bottom: 24px;
        }

        .logo-section img {
            height: 72px;
            width: auto;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease;
        }

        .logo-section img:hover {
            transform: scale(1.05);
        }

        /* Hero card */
        .hero-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 48px 40px 40px;
            max-width: 520px;
            width: 100%;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15),
                        0 0 0 1px rgba(255, 255, 255, 0.2);
        }

        .hero-title {
            font-size: 28px;
            font-weight: 800;
            color: #1e3a5f;
            margin: 0 0 8px;
            letter-spacing: -0.5px;
            line-height: 1.2;
        }

        .hero-subtitle {
            font-size: 15px;
            color: #64748b;
            margin: 0 0 12px;
            line-height: 1.5;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #eff6ff;
            color: #2563eb;
            font-size: 12px;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 20px;
            margin-bottom: 32px;
        }

        .hero-badge svg {
            width: 14px;
            height: 14px;
        }

        /* Buttons */
        .buttons-wrapper {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 14px 28px;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            border-radius: 14px;
            transition: all 0.3s ease;
            cursor: pointer;
            border: none;
        }

        .btn svg {
            width: 18px;
            height: 18px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.35);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(37, 99, 235, 0.4);
        }

        .btn-secondary {
            background: white;
            color: #1e3a5f;
            border: 2px solid #e2e8f0;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        }

        .btn-secondary:hover {
            border-color: #2563eb;
            color: #2563eb;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
        }

        /* Footer */
        .footer-text {
            margin-top: 32px;
            font-size: 13px;
            color: rgba(255, 255, 255, 0.6);
            letter-spacing: 0.3px;
        }

        /* Responsive */
        @media (max-width: 520px) {
            .hero-card {
                margin: 0 16px;
                padding: 36px 24px 32px;
            }

            .hero-title {
                font-size: 22px;
            }

            .buttons-wrapper {
                gap: 10px;
            }
        }

        @media (min-width: 520px) {
            .buttons-wrapper {
                flex-direction: row;
                justify-content: center;
            }

            .btn {
                flex: 1;
            }
        }
    </style>
</head>
<body>
    <!-- Floating shapes -->
    <div class="floating-shape s1"></div>
    <div class="floating-shape s2"></div>
    <div class="floating-shape s3"></div>
    <div class="floating-shape s4"></div>

    <div class="main-container">
        <!-- Logo -->
        <div class="logo-section">
            <img src="{{ asset('images/images.png') }}" alt="BiblioToGo Logo">
        </div>

        <!-- Hero Card -->
        <div class="hero-card">
            <h1 class="hero-title">Bienvenue à la bibliothèque de l'IFTS</h1>
            <p class="hero-subtitle">Accédez à la plateforme de gestion des documents de soutenance</p>

            <div class="hero-badge">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                </svg>
                BiblioToGo
            </div>

            <div class="buttons-wrapper">
                <a href="{{ route('login') }}" class="btn btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                    </svg>
                    Connexion
                </a>
                <a href="{{ route('register') }}" class="btn btn-secondary">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.766z" />
                    </svg>
                    S'inscrire
                </a>
            </div>
        </div>

        <div class="footer-text">Plateforme de Gestion des Documents de Soutenance - IFTS</div>
    </div>
</body>
</html>
