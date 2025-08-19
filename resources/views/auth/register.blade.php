<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travel Log - Join the Adventure</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, 
                #0a0a0a 0%, 
                #1a1a2e 25%, 
                #16213e 50%, 
                #0f1419 75%, 
                #0c0c0c 100%
            );
            font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, sans-serif;
            overflow-x: hidden;
            position: relative;
            animation: gradientShift 12s ease-in-out infinite;
        }

        @keyframes gradientShift {
            0%, 100% {
                background: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 25%, #16213e 50%, #0f1419 75%, #0c0c0c 100%);
            }
            33% {
                background: linear-gradient(135deg, #0c0c0c 0%, #16213e 25%, #1a1a2e 50%, #16213e 75%, #0a0a0a 100%);
            }
            66% {
                background: linear-gradient(135deg, #16213e 0%, #0f1419 25%, #0a0a0a 50%, #1a1a2e 75%, #16213e 100%);
            }
        }

        /* Advanced cosmic background */
        .cosmic-canvas {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
        }

        .star-field {
            position: absolute;
            width: 100%;
            height: 100%;
        }

        .star {
            position: absolute;
            background: #64ffda;
            border-radius: 50%;
            animation: starTwinkle 4s infinite ease-in-out;
        }

        .star.size-1 { width: 1px; height: 1px; }
        .star.size-2 { width: 2px; height: 2px; }
        .star.size-3 { width: 3px; height: 3px; }

        .star.color-cyan { background: #64ffda; }
        .star.color-orange { background: #ffd93d; }
        .star.color-pink { background: #ff6b6b; }
        .star.color-blue { background: #4fc3f7; }

        @keyframes starTwinkle {
            0%, 100% { opacity: 0.3; transform: scale(1); }
            50% { opacity: 1; transform: scale(1.5); }
        }

        .meteor {
            position: absolute;
            width: 6px;
            height: 6px;
            background: linear-gradient(135deg, #64ffda, transparent);
            border-radius: 50%;
            animation: meteorFall 6s infinite linear;
        }

        @keyframes meteorFall {
            0% {
                transform: translateX(-200px) translateY(200px);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 0.8;
            }
            100% {
                transform: translateX(100vw) translateY(-100vh);
                opacity: 0;
            }
        }

        /* Floating geometric nebula */
        .nebula-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 2;
        }

        .nebula-shape {
            position: absolute;
            opacity: 0.12;
            animation: nebulaFloat 15s infinite ease-in-out;
            filter: blur(1px);
        }

        .nebula-hexagon {
            width: 80px;
            height: 80px;
            background: linear-gradient(60deg, #64ffda, #4fc3f7);
            clip-path: polygon(50% 0%, 100% 25%, 100% 75%, 50% 100%, 0% 75%, 0% 25%);
            top: 15%;
            left: 8%;
            animation-delay: 0s;
        }

        .nebula-octagon {
            width: 100px;
            height: 100px;
            background: linear-gradient(45deg, #ff6b6b, #ffd93d);
            clip-path: polygon(30% 0%, 70% 0%, 100% 30%, 100% 70%, 70% 100%, 30% 100%, 0% 70%, 0% 30%);
            top: 70%;
            right: 10%;
            animation-delay: 3s;
        }

        .nebula-star {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #ffd93d, #ff6b6b);
            clip-path: polygon(50% 0%, 61% 35%, 98% 35%, 68% 57%, 79% 91%, 50% 70%, 21% 91%, 32% 57%, 2% 35%, 39% 35%);
            bottom: 25%;
            left: 15%;
            animation-delay: 1.5s;
        }

        .nebula-diamond {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #4fc3f7, #64ffda);
            transform: rotate(45deg);
            top: 40%;
            right: 25%;
            animation-delay: 4.5s;
        }

        @keyframes nebulaFloat {
            0%, 100% {
                transform: translateY(0px) rotate(0deg) scale(1);
            }
            25% {
                transform: translateY(-40px) rotate(90deg) scale(1.2);
            }
            50% {
                transform: translateY(-20px) rotate(180deg) scale(0.8);
            }
            75% {
                transform: translateY(-60px) rotate(270deg) scale(1.1);
            }
        }

        /* Enhanced aurora orbs */
        .aurora-field {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
        }

        .aurora-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(3px);
            animation: auroraWave 10s ease-in-out infinite;
        }

        .aurora-1 {
            width: 250px;
            height: 250px;
            background: radial-gradient(circle, rgba(100, 255, 218, 0.3) 0%, rgba(79, 195, 247, 0.1) 50%, transparent 100%);
            top: 5%;
            left: 0%;
            animation-delay: 0s;
        }

        .aurora-2 {
            width: 180px;
            height: 180px;
            background: radial-gradient(circle, rgba(255, 107, 107, 0.25) 0%, rgba(255, 193, 7, 0.1) 50%, transparent 100%);
            bottom: 15%;
            right: 5%;
            animation-delay: 3s;
        }

        .aurora-3 {
            width: 120px;
            height: 120px;
            background: radial-gradient(circle, rgba(255, 193, 7, 0.3) 0%, rgba(100, 255, 218, 0.1) 50%, transparent 100%);
            top: 60%;
            left: 75%;
            animation-delay: 1.5s;
        }

        .aurora-4 {
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(79, 195, 247, 0.2) 0%, rgba(255, 107, 107, 0.1) 50%, transparent 100%);
            top: 35%;
            left: 40%;
            animation-delay: 2.5s;
        }

        @keyframes auroraWave {
            0%, 100% {
                transform: scale(1) translate(0, 0);
                opacity: 0.3;
            }
            25% {
                transform: scale(1.4) translate(30px, -30px);
                opacity: 0.7;
            }
            50% {
                transform: scale(0.7) translate(-20px, 20px);
                opacity: 0.9;
            }
            75% {
                transform: scale(1.2) translate(15px, -15px);
                opacity: 0.5;
            }
        }

        /* Main container */
        .container {
            position: relative;
            z-index: 10;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        /* Enhanced registration card */
        .register-card {
            background: rgba(6, 6, 18, 0.96);
            backdrop-filter: blur(35px);
            border: 3px solid transparent;
            background-clip: padding-box;
            border-radius: 32px;
            padding: 55px 50px;
            width: 100%;
            max-width: 500px;
            position: relative;
            overflow: hidden;
            box-shadow: 
                0 35px 70px rgba(0, 0, 0, 0.7),
                0 0 120px rgba(100, 255, 218, 0.15),
                inset 0 2px 0 rgba(255, 255, 255, 0.25);
            animation: cardPulse 6s ease-in-out infinite;
        }

        @keyframes cardPulse {
            0%, 100% {
                box-shadow: 
                    0 35px 70px rgba(0, 0, 0, 0.7),
                    0 0 120px rgba(100, 255, 218, 0.15),
                    inset 0 2px 0 rgba(255, 255, 255, 0.25);
            }
            50% {
                box-shadow: 
                    0 35px 70px rgba(0, 0, 0, 0.7),
                    0 0 150px rgba(100, 255, 218, 0.25),
                    inset 0 2px 0 rgba(255, 255, 255, 0.35);
            }
        }

        .register-card::before {
            content: '';
            position: absolute;
            top: -3px;
            left: -3px;
            right: -3px;
            bottom: -3px;
            background: linear-gradient(45deg, #64ffda, #4fc3f7, #ff6b6b, #ffd93d, #64ffda);
            border-radius: 35px;
            z-index: -1;
            animation: borderFlow 8s linear infinite;
            background-size: 400% 400%;
        }

        @keyframes borderFlow {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .register-card::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.15), transparent);
            animation: shimmerSweep 4s infinite;
        }

        @keyframes shimmerSweep {
            0% { left: -100%; }
            100% { left: 100%; }
        }

        /* Header with enhanced effects */
        .header {
            text-align: center;
            margin-bottom: 50px;
            position: relative;
        }

        .title {
            font-size: 3.5rem;
            font-weight: 900;
            background: linear-gradient(135deg, 
                #64ffda 0%, 
                #4fc3f7 20%, 
                #ff6b6b 40%, 
                #ffd93d 60%, 
                #64ffda 80%, 
                #4fc3f7 100%
            );
            background-size: 300% 300%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 18px;
            animation: gradientWave 5s ease-in-out infinite;
            text-shadow: 0 0 60px rgba(100, 255, 218, 0.6);
            letter-spacing: -0.03em;
            position: relative;
        }

        @keyframes gradientWave {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        .subtitle {
            color: #d0d0d0;
            font-size: 1.3rem;
            font-weight: 400;
            margin-bottom: 12px;
            opacity: 0.95;
        }

        .description {
            color: #a0a0a0;
            font-size: 1rem;
            line-height: 1.6;
            opacity: 0.9;
            max-width: 400px;
            margin: 0 auto;
        }

        /* Enhanced form elements */
        .form-group {
            margin-bottom: 32px;
            position: relative;
        }

        .form-group.mt-4 {
            margin-top: 32px;
        }

        .form-label {
            display: block;
            margin-bottom: 14px;
            color: #f5f5f5;
            font-size: 1.05rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.3s ease;
        }

        .label-icon {
            font-size: 1.3rem;
            filter: drop-shadow(0 0 10px currentColor);
        }

        .form-input {
            width: 100%;
            padding: 22px 28px;
            background: rgba(255, 255, 255, 0.09);
            border: 2px solid rgba(255, 255, 255, 0.18);
            border-radius: 18px;
            color: #fff;
            font-size: 1.15rem;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            backdrop-filter: blur(25px);
            position: relative;
        }

        .form-input:focus {
            outline: none;
            border-color: #64ffda;
            background: rgba(255, 255, 255, 0.15);
            box-shadow: 
                0 0 35px rgba(100, 255, 218, 0.35),
                0 0 0 5px rgba(100, 255, 218, 0.12);
            transform: translateY(-3px) scale(1.02);
        }

        .form-input::placeholder {
            color: #bbb;
            transition: all 0.3s ease;
        }

        .form-input:focus::placeholder {
            color: #ccc;
            transform: translateX(10px);
        }

        /* Password strength indicator */
        .password-strength {
            margin-top: 12px;
            height: 6px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 3px;
            overflow: hidden;
            display: none;
        }

        .strength-bar {
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, #ff6b6b 0%, #ffd93d 50%, #64ffda 100%);
            transition: width 0.4s ease;
            border-radius: 3px;
        }

        .strength-text {
            font-size: 0.9rem;
            color: #aaa;
            margin-top: 6px;
            text-align: right;
        }

        /* Enhanced buttons */
        .btn {
            padding: 20px 40px;
            border-radius: 18px;
            border: none;
            font-size: 1.15rem;
            font-weight: 800;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            display: inline-block;
            text-align: center;
            position: relative;
            overflow: hidden;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            transition: left 0.7s;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn-primary {
            background: linear-gradient(135deg, #64ffda 0%, #4fc3f7 100%);
            color: #000;
            box-shadow: 0 18px 40px rgba(100, 255, 218, 0.45);
            position: relative;
        }

        .btn-primary:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 30px 60px rgba(100, 255, 218, 0.65);
            background: linear-gradient(135deg, #4fc3f7 0%, #64ffda 100%);
        }

        .btn-primary:active {
            transform: translateY(-3px) scale(1.03);
        }

        .btn-link {
            background: none;
            color: #64ffda;
            padding: 12px 24px;
            font-size: 1rem;
            font-weight: 600;
            border: 2px solid rgba(100, 255, 218, 0.4);
            border-radius: 14px;
            transition: all 0.3s ease;
            text-transform: none;
            letter-spacing: normal;
        }

        .btn-link:hover {
            color: #4fc3f7;
            background: rgba(100, 255, 218, 0.18);
            border-color: #4fc3f7;
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(100, 255, 218, 0.35);
        }

        /* Form footer */
        .form-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 45px;
            flex-wrap: wrap;
            gap: 25px;
        }

        /* Laravel error messages styling */
        .text-red-600, .text-sm {
            color: #ff6b6b;
            font-size: 1rem;
            margin-top: 12px;
            opacity: 0.95;
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(255, 107, 107, 0.15);
            padding: 12px 16px;
            border-radius: 12px;
            border-left: 4px solid #ff6b6b;
            backdrop-filter: blur(10px);
        }

        .text-red-600::before {
            content: '⚠️';
            font-size: 1.1rem;
        }

        /* Travel themed icons with enhanced animation */
        .travel-icon {
            position: absolute;
            font-size: 2.8rem;
            animation: iconOrbit 6s infinite ease-in-out;
            filter: drop-shadow(0 0 20px currentColor);
            pointer-events: none;
        }

        .icon-1 { 
            top: 35px; 
            right: 40px; 
            animation-delay: 0s;
            color: rgba(100, 255, 218, 0.7);
        }
        .icon-2 { 
            bottom: 40px; 
            left: 35px; 
            animation-delay: 2s;
            color: rgba(255, 193, 7, 0.7);
        }
        .icon-3 { 
            top: 45%; 
            right: -25px; 
            animation-delay: 1s;
            color: rgba(255, 107, 107, 0.7);
        }
        .icon-4 { 
            top: 75%; 
            left: -20px; 
            animation-delay: 3s;
            color: rgba(79, 195, 247, 0.7);
        }

        @keyframes iconOrbit {
            0%, 100% { 
                transform: translateY(0) rotate(0deg) scale(1); 
                opacity: 0.7; 
            }
            25% { 
                transform: translateY(-25px) rotate(90deg) scale(1.1); 
                opacity: 0.9; 
            }
            50% { 
                transform: translateY(-15px) rotate(180deg) scale(0.9); 
                opacity: 1; 
            }
            75% { 
                transform: translateY(-30px) rotate(270deg) scale(1.05); 
                opacity: 0.8; 
            }
        }

        /* Responsive design */
        @media (max-width: 560px) {
            .register-card {
                padding: 45px 35px;
                margin: 20px 15px;
            }
            
            .title {
                font-size: 2.8rem;
            }
            
            .form-footer {
                flex-direction: column;
                gap: 30px;
            }

            .btn {
                width: 100%;
            }
        }

        /* Loading animation */
        .loading {
            position: relative;
            color: transparent;
        }

        .loading::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 28px;
            height: 28px;
            border: 4px solid transparent;
            border-top: 4px solid #000;
            border-radius: 50%;
            animation: spinLoader 1.2s linear infinite;
            transform: translate(-50%, -50%);
        }

        @keyframes spinLoader {
            0% { transform: translate(-50%, -50%) rotate(0deg); }
            100% { transform: translate(-50%, -50%) rotate(360deg); }
        }
    </style>
</head>
<body>
    <!-- Cosmic canvas -->
    <div class="cosmic-canvas">
        <div class="star-field" id="starField"></div>
    </div>
    
    <!-- Nebula container -->
    <div class="nebula-container">
        <div class="nebula-shape nebula-hexagon"></div>
        <div class="nebula-shape nebula-octagon"></div>
        <div class="nebula-shape nebula-star"></div>
        <div class="nebula-shape nebula-diamond"></div>
    </div>

    <!-- Aurora field -->
    <div class="aurora-field">
        <div class="aurora-orb aurora-1"></div>
        <div class="aurora-orb aurora-2"></div>
        <div class="aurora-orb aurora-3"></div>
        <div class="aurora-orb aurora-4"></div>
    </div>

    <div class="container">
        <div class="register-card">
            <!-- Travel themed icons -->
            <div class="travel-icon icon-1">🌟</div>
            <div class="travel-icon icon-2">🗺️</div>
            <div class="travel-icon icon-3">✈️</div>
            <div class="travel-icon icon-4">🎒</div>
            
            <div class="header">
                <h1 class="title">Travel Log</h1>
                <p class="subtitle">Join the Epic Adventure</p>
                <p class="description">Create your explorer profile and embark on a journey to document incredible adventures across the galaxy</p>
            </div>

            <form method="POST" action="{{ route('register') }}" id="registerForm">
                @csrf

                <!-- Name field -->
                <div class="form-group">
                    <x-input-label for="name" :value="__('Name')" class="form-label">
                        <span class="label-icon">👤</span>
                        Adventurer Name
                    </x-input-label>
                    <x-text-input 
                        id="name" 
                        class="form-input block mt-1 w-full" 
                        type="text" 
                        name="name" 
                        :value="old('name')" 
                        required 
                        autofocus 
                        autocomplete="name"
                        placeholder="Enter your galactic explorer name"
                    />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <!-- Email field -->
                <div class="form-group mt-4">
                    <x-input-label for="email" :value="__('Email')" class="form-label">
                        <span class="label-icon">📧</span>
                        Cosmic Communication
                    </x-input-label>
                    <x-text-input 
                        id="email" 
                        class="form-input block mt-1 w-full" 
                        type="email" 
                        name="email" 
                        :value="old('email')" 
                        required 
                        autocomplete="username"
                        placeholder="your.signal@starbase.galaxy"
                    />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Password field -->
                <div class="form-group mt-4">
                    <x-input-label for="password" :value="__('Password')" class="form-label">
                        <span class="label-icon">🔐</span>
                        Secret Access Code
                    </x-input-label>
                    <x-text-input 
                        id="password" 
                        class="form-input block mt-1 w-full"
                        type="password"
                        name="password"
                        required 
                        autocomplete="new-password"
                        placeholder="Create your cosmic security key"
                    />
                    <div class="password-strength">
                        <div class="strength-bar" id="strengthBar"></div>
                    </div>
                    <div class="strength-text" id="strengthText"></div>
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Confirm Password field -->
                <div class="form-group mt-4">
                    <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="form-label">
                        <span class="label-icon">🔒</span>
                        Verify Access Code
                    </x-input-label>
                    <x-text-input 
                        id="password_confirmation" 
                        class="form-input block mt-1 w-full"
                        type="password"
                        name="password_confirmation" 
                        required 
                        autocomplete="new-password"
                        placeholder="Confirm your cosmic security key"
                    />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                <!-- Form footer -->
                <div class="form-footer flex items-center justify-end mt-4">
                    <a class="btn btn-link underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}" id="loginLink">
                        {{ __('Already registered?') }}
                    </a>

                    <x-primary-button class="btn btn-primary ms-4" id="registerBtn">
                        {{ __('Register') }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Create cosmic star field
        function createStarField() {
            const starField = document.getElementById('starField');
            const starCount = 150;

            for (let i = 0; i < starCount; i++) {
                const star = document.createElement('div');
                star.className = 'star';
                
                // Random size
                const size = Math.floor(Math.random() * 3) + 1;
                star.classList.add(`size-${size}`);
                
                // Random color
                const colors = ['cyan', 'orange', 'pink', 'blue'];
                const color = colors[Math.floor(Math.random() * colors.length)];
                star.classList.add(`color-${color}`);
                
                // Random position
                star.style.left = Math.random() * 100 + '%';
                star.style.top = Math.random() * 100 + '%';
                star.style.animationDelay = Math.random() * 4 + 's';
                
                starField.appendChild(star);
            }

            // Create meteors
            for (let i = 0; i < 8; i++) {
                const meteor = document.createElement('div');
                meteor.className = 'meteor';
                meteor.style.left = Math.random() * 100 + '%';
                meteor.style.top = Math.random() * 100 + '%';
                meteor.style.animationDelay = Math.random() * 6 + 's';
                meteor.style.animationDuration = (Math.random() * 3 + 4) + 's';
                starField.appendChild(meteor);
            }
        }

        // Password strength checker
        function checkPasswordStrength(password) {
            let strength = 0;
            let text = '';
            
            if (password.length >= 8) strength += 25;
            if (password.match(/[a-z]/)) strength += 25;
            if (password.match(/[A-Z]/)) strength += 25;
            if (password.match(/[0-9]/)) strength += 25;
            
            if (strength <= 25