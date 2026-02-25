<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'BiblioToGo') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        *, *::before, *::after {
            box-sizing: border-box;
        }

        body {
            font-family: 'Figtree', sans-serif;
            color: #1e293b;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #1e3a5f 0%, #2563eb 50%, #3b82f6 100%);
            flex-direction: column;
            position: relative;
            overflow-x: hidden;
        }

        /* Animated background shapes */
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

        /* Floating book decorations */
        .floating-decoration {
            position: absolute;
            opacity: 0.06;
            pointer-events: none;
        }

        .floating-decoration.book-1 {
            top: 10%;
            left: 5%;
            width: 80px;
            height: 100px;
            border: 3px solid white;
            border-radius: 4px;
            animation: floatBook1 8s ease-in-out infinite;
        }

        .floating-decoration.book-2 {
            bottom: 15%;
            right: 8%;
            width: 60px;
            height: 80px;
            border: 3px solid white;
            border-radius: 4px;
            animation: floatBook2 10s ease-in-out infinite;
        }

        .floating-decoration.book-3 {
            top: 60%;
            left: 8%;
            width: 50px;
            height: 65px;
            border: 3px solid white;
            border-radius: 4px;
            animation: floatBook3 12s ease-in-out infinite;
        }

        @keyframes floatBook1 {
            0%, 100% { transform: translateY(0) rotate(-15deg); }
            50% { transform: translateY(-20px) rotate(-15deg); }
        }
        @keyframes floatBook2 {
            0%, 100% { transform: translateY(0) rotate(10deg); }
            50% { transform: translateY(-15px) rotate(10deg); }
        }
        @keyframes floatBook3 {
            0%, 100% { transform: translateY(0) rotate(20deg); }
            50% { transform: translateY(-18px) rotate(20deg); }
        }

        .glass-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15),
                        0 0 0 1px rgba(255, 255, 255, 0.2);
            padding: 40px 36px;
            border-radius: 24px;
            width: 100%;
            max-width: 460px;
            text-align: center;
            position: relative;
            z-index: 1;
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            0% {
                opacity: 0;
                transform: translateY(30px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logo-wrapper {
            display: flex;
            justify-content: center;
            margin-bottom: 8px;
        }

        .logo-wrapper a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.3s ease;
        }

        .logo-wrapper a:hover {
            transform: scale(1.05);
        }

        .logo-wrapper img {
            height: 56px;
            width: auto;
            border-radius: 12px;
        }

        .welcome-title {
            font-size: 22px;
            font-weight: 700;
            color: #1e3a5f;
            margin: 12px 0 6px;
            letter-spacing: -0.5px;
        }

        .welcome-subtitle {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 28px;
        }

        .glass-container a {
            color: #2563eb;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .glass-container a:hover {
            color: #1d4ed8;
        }

        .button-return {
            position: fixed;
            bottom: 24px;
            right: 24px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            color: white;
            padding: 12px 24px;
            font-size: 14px;
            font-weight: 600;
            border-radius: 50px;
            text-decoration: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
            z-index: 10;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .button-return:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        }

        .button-return svg {
            width: 16px;
            height: 16px;
        }

        /* Responsive */
        @media (max-width: 520px) {
            .glass-container {
                margin: 16px;
                padding: 28px 20px;
                max-width: calc(100% - 32px);
            }

            .welcome-title {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Floating decorations -->
    <div class="floating-decoration book-1"></div>
    <div class="floating-decoration book-2"></div>
    <div class="floating-decoration book-3"></div>

    <div class="glass-container">
        <div class="logo-wrapper">
            <a href="/">
                <img src="{{ asset('images/images.png') }}" alt="BiblioToGo Logo">
            </a>
        </div>

        <div class="welcome-title">BiblioToGo</div>
        <div class="welcome-subtitle">Plateforme de Gestion Documentaire - IFTS</div>

        <div>
            {{ $slot }}
        </div>
    </div>

    <a href="{{ url()->previous() }}" class="button-return">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
        </svg>
        Retour
    </a>
</body>
</html>
