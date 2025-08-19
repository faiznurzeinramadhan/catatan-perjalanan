<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travel Log - Adventure Awaits</title>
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
            animation: gradientShift 10s ease-in-out infinite;
        }

        @keyframes gradientShift {
            0%, 100% {
                background: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 25%, #16213e 50%, #0f1419 75%, #0c0c0c 100%);
            }
            50% {
                background: linear-gradient(135deg, #0c0c0c 0%, #16213e 25%, #1a1a2e 50%, #16213e 75%, #0a0a0a 100%);
            }
        }

        /* Advanced particle system */
        .cosmic-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
            overflow: hidden;
        }

        .star {
            position: absolute;
            width: 2px;
            height: 2px;
            background: #64ffda;
            border-radius: 50%;
            animation: twinkle 3s infinite;
        }

        .star:nth-child(odd) {
            background: #ff6b6b;
            animation-delay: 1s;
        }

        .star:nth-child(3n) {
            background: #ffd93d;
            animation-delay: 2s;
        }

        @keyframes twinkle {
            0%, 100% { opacity: 0.3; transform: scale(1); }
            50% { opacity: 1; transform: scale(1.5); }
        }

        .shooting-star {
            position: absolute;
            width: 4px;
            height: 4px;
            background: linear-gradient(90deg, #64ffda, transparent);
            border-radius: 50%;
            animation: shoot 4s infinite linear;
        }

        @keyframes shoot {
            0% {
                transform: translateX(-100vw) translateY(100vh);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translateX(100vw) translateY(-100vh);
                opacity: 0;
            }
        }

        /* Floating geometric elements */
        .floating-elements {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 2;
        }

        .geometric-shape {
            position: absolute;
            opacity: 0.15;
            animation: floatRotate 12s infinite ease-in-out;
        }

        .shape-hexagon {
            width: 60px;
            height: 60px;
            background: linear-gradient(60deg, #64ffda, #4fc3f7);
            clip-path: polygon(50% 0%, 100% 25%, 100% 75%, 50% 100%, 0% 75%, 0% 25%);
            top: 20%;
            left: 10%;
            animation-delay: 0s;
        }

        .shape-diamond {
            width: 80px;
            height: 80px;
            background: linear-gradient(45deg, #ff6b6b, #ffd93d);
            transform: rotate(45deg);
            top: 60%;
            right: 15%;
            animation-delay: 2s;
        }

        .shape-triangle {
            width: 0;
            height: 0;
            border-left: 30px solid transparent;
            border-right: 30px solid transparent;
            border-bottom: 60px solid #64ffda;
            top: 80%;
            left: 20%;
            animation-delay: 1s;
        }

        .shape-pentagon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #ffd93d, #ff6b6b);
            clip-path: polygon(50% 0%, 100% 38%, 82% 100%, 18% 100%, 0% 38%);
            top: 30%;
            right: 20%;
            animation-delay: 3s;
        }

        @keyframes floatRotate {
            0%, 100% {
                transform: translateY(0px) rotate(0deg) scale(1);
            }
            25% {
                transform: translateY(-30px) rotate(90deg) scale(1.1);
            }
            50% {
                transform: translateY(-20px) rotate(180deg) scale(0.9);
            }
            75% {
                transform: translateY(-40px) rotate(270deg) scale(1.05);
            }
        }

        /* Enhanced glowing orbs with movement */
        .aurora-orbs {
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
            filter: blur(2px);
            animation: aurora 8s ease-in-out infinite;
        }

        .orb-large {
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(100, 255, 218, 0.3) 0%, rgba(79, 195, 247, 0.1) 50%, transparent 100%);
            top: 10%;
            left: 5%;
            animation-delay: 0s;
        }

        .orb-medium {
            width: 150px;
            height: 150px;
            background: radial-gradient(circle, rgba(255, 107, 107, 0.25) 0%, rgba(255, 193, 7, 0.1) 50%, transparent 100%);
            bottom: 20%;
            right: 10%;
            animation-delay: 2s;
        }

        .orb-small {
            width: 100px;
            height: 100px;
            background: radial-gradient(circle, rgba(255, 193, 7, 0.3) 0%, rgba(100, 255, 218, 0.1) 50%, transparent 100%);
            top: 70%;
            left: 70%;
            animation-delay: 1s;
        }

        @keyframes aurora {
            0%, 100% {
                transform: scale(1) translate(0, 0);
                opacity: 0.3;
            }
            25% {
                transform: scale(1.3) translate(20px, -20px);
                opacity: 0.6;
            }
            50% {
                transform: scale(0.8) translate(-15px, 15px);
                opacity: 0.8;
            }
            75% {
                transform: scale(1.1) translate(10px, -10px);
                opacity: 0.4;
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
            padding: 30px 20px;
        }

        /* Enhanced login card */
        .login-card {
            background: rgba(8, 8, 20, 0.95);
            backdrop-filter: blur(30px);
            border: 2px solid;
            border-image: linear-gradient(135deg, 
                rgba(100, 255, 218, 0.4) 0%, 
                rgba(255, 107, 107, 0.3) 50%, 
                rgba(255, 193, 7, 0.4) 100%
            ) 1;
            border-radius: 28px;
            padding: 50px 45px;
            width: 100%;
            max-width: 450px;
            position: relative;
            overflow: hidden;
            box-shadow: 
                0 30px 60px rgba(0, 0, 0, 0.6),
                0 0 100px rgba(100, 255, 218, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.2);
            animation: cardGlow 4s ease-in-out infinite;
        }

        @keyframes cardGlow {
            0%, 100% {
                box-shadow: 
                    0 30px 60px rgba(0, 0, 0, 0.6),
                    0 0 100px rgba(100, 255, 218, 0.1),
                    inset 0 1px 0 rgba(255, 255, 255, 0.2);
            }
            50% {
                box-shadow: 
                    0 30px 60px rgba(0, 0, 0, 0.6),
                    0 0 120px rgba(100, 255, 218, 0.2),
                    inset 0 1px 0 rgba(255, 255, 255, 0.3);
            }
        }

        .login-card::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, #64ffda, #ff6b6b, #ffd93d, #4fc3f7);
            border-radius: 30px;
            z-index: -1;
            animation: borderRotate 6s linear infinite;
            opacity: 0.6;
        }

        @keyframes borderRotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .login-card::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            animation: shimmerWave 3s infinite;
        }

        @keyframes shimmerWave {
            0% { left: -100%; }
            100% { left: 100%; }
        }

        /* Header with enhanced typography */
        .header {
            text-align: center;
            margin-bottom: 45px;
            position: relative;
        }

        .title {
            font-size: 3.2rem;
            font-weight: 800;
            background: linear-gradient(135deg, 
                #64ffda 0%, 
                #4fc3f7 25%, 
                #ff6b6b 50%, 
                #ffd93d 75%, 
                #64ffda 100%
            );
            background-size: 300% 300%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 15px;
            animation: gradientText 4s ease-in-out infinite;
            text-shadow: 0 0 50px rgba(100, 255, 218, 0.5);
            letter-spacing: -0.02em;
        }

        @keyframes gradientText {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        .subtitle {
            color: #c0c0c0;
            font-size: 1.15rem;
            font-weight: 300;
            margin-bottom: 10px;
            opacity: 0.9;
        }

        .tagline {
            color: #888;
            font-size: 0.95rem;
            font-style: italic;
            opacity: 0.8;
        }

        /* Enhanced form elements */
        .form-group {
            margin-bottom: 30px;
            position: relative;
        }

        .form-label {
            display: block;
            margin-bottom: 12px;
            color: #f0f0f0;
            font-size: 1rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
        }

        .label-icon {
            font-size: 1.2rem;
            filter: drop-shadow(0 0 8px currentColor);
        }

        .form-input {
            width: 100%;
            padding: 20px 25px;
            background: rgba(255, 255, 255, 0.08);
            border: 2px solid rgba(255, 255, 255, 0.15);
            border-radius: 16px;
            color: #fff;
            font-size: 1.1rem;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            backdrop-filter: blur(20px);
            position: relative;
        }

        .form-input:focus {
            outline: none;
            border-color: #64ffda;
            background: rgba(255, 255, 255, 0.12);
            box-shadow: 
                0 0 30px rgba(100, 255, 218, 0.3),
                0 0 0 4px rgba(100, 255, 218, 0.1);
            transform: translateY(-2px) scale(1.01);
        }

        .form-input::placeholder {
            color: #aaa;
            transition: all 0.3s ease;
        }

        .form-input:focus::placeholder {
            color: #bbb;
            transform: translateX(8px);
        }

        /* Enhanced checkbox */
        .checkbox-container {
            display: flex;
            align-items: center;
            margin: 35px 0;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .checkbox-container:hover {
            transform: translateX(5px);
        }

        .checkbox {
            appearance: none;
            width: 22px;
            height: 22px;
            border: 2px solid rgba(100, 255, 218, 0.5);
            border-radius: 6px;
            margin-right: 15px;
            position: relative;
            cursor: pointer;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.05);
        }

        .checkbox:checked {
            background: linear-gradient(135deg, #64ffda, #4fc3f7);
            border-color: #64ffda;
            transform: scale(1.1);
            box-shadow: 0 0 20px rgba(100, 255, 218, 0.4);
        }

        .checkbox:checked::after {
            content: '✓';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) scale(1.2);
            color: #000;
            font-size: 14px;
            font-weight: bold;
            text-shadow: none;
        }

        .checkbox-label {
            color: #d0d0d0;
            font-size: 1rem;
            cursor: pointer;
            user-select: none;
            transition: color 0.3s ease;
        }

        .checkbox-container:hover .checkbox-label {
            color: #e0e0e0;
        }

        /* Enhanced buttons */
        .btn {
            padding: 18px 36px;
            border-radius: 16px;
            border: none;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            display: inline-block;
            text-align: center;
            position: relative;
            overflow: hidden;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.6s;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn-primary {
            background: linear-gradient(135deg, #64ffda 0%, #4fc3f7 100%);
            color: #000;
            box-shadow: 0 15px 35px rgba(100, 255, 218, 0.4);
            position: relative;
        }

        .btn-primary:hover {
            transform: translateY(-4px) scale(1.03);
            box-shadow: 0 25px 50px rgba(100, 255, 218, 0.6);
            background: linear-gradient(135deg, #4fc3f7 0%, #64ffda 100%);
        }

        .btn-primary:active {
            transform: translateY(-2px) scale(1.01);
        }

        .btn-link {
            background: none;
            color: #64ffda;
            padding: 8px 20px;
            font-size: 1rem;
            font-weight: 500;
            border: 2px solid rgba(100, 255, 218, 0.3);
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .btn-link:hover {
            color: #4fc3f7;
            background: rgba(100, 255, 218, 0.15);
            border-color: #4fc3f7;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(100, 255, 218, 0.3);
        }

        /* Form footer */
        .form-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 40px;
            flex-wrap: wrap;
            gap: 20px;
        }

        /* Laravel error messages styling */
        .text-red-600, .text-sm {
            color: #ff6b6b;
            font-size: 0.95rem;
            margin-top: 10px;
            opacity: 0.95;
            display: flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 107, 107, 0.1);
            padding: 8px 12px;
            border-radius: 8px;
            border-left: 3px solid #ff6b6b;
        }

        /* Laravel session status styling */
        .mb-4 {
            background: rgba(100, 255, 218, 0.15);
            border: 2px solid rgba(100, 255, 218, 0.4);
            color: #64ffda;
            padding: 18px 25px;
            border-radius: 14px;
            margin-bottom: 30px;
            font-size: 1rem;
            animation: statusSlide 0.6s ease;
            box-shadow: 0 10px 25px rgba(100, 255, 218, 0.2);
        }

        @keyframes statusSlide {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Travel themed icons with enhanced animation */
        .travel-icon {
            position: absolute;
            font-size: 2.5rem;
            animation: iconFloat 4s infinite ease-in-out;
            filter: drop-shadow(0 0 15px currentColor);
            pointer-events: none;
        }

        .icon-1 { 
            top: 30px; 
            right: 35px; 
            animation-delay: 0s;
            color: rgba(100, 255, 218, 0.6);
        }
        .icon-2 { 
            bottom: 35px; 
            left: 30px; 
            animation-delay: 2s;
            color: rgba(255, 193, 7, 0.6);
        }
        .icon-3 { 
            top: 50%; 
            right: -20px; 
            animation-delay: 1s;
            color: rgba(255, 107, 107, 0.6);
        }

        @keyframes iconFloat {
            0%, 100% { 
                transform: translateY(0) rotate(0deg); 
                opacity: 0.6; 
            }
            50% { 
                transform: translateY(-20px) rotate(5deg); 
                opacity: 0.9; 
            }
        }

        /* Responsive design */
        @media (max-width: 520px) {
            .login-card {
                padding: 40px 30px;
                margin: 20px 15px;
            }
            
            .title {
                font-size: 2.5rem;
            }
            
            .form-footer {
                flex-direction: column;
                gap: 25px;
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
            width: 24px;
            height: 24px;
            border: 3px solid transparent;
            border-top: 3px solid #000;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            transform: translate(-50%, -50%);
        }

        @keyframes spin {
            0% { transform: translate(-50%, -50%) rotate(0deg); }
            100% { transform: translate(-50%, -50%) rotate(360deg); }
        }
    </style>
</head>
<body>
    <!-- Cosmic background -->
    <div class="cosmic-bg" id="cosmicBg"></div>
    
    <!-- Floating elements -->
    <div class="floating-elements">
        <div class="geometric-shape shape-hexagon"></div>
        <div class="geometric-shape shape-diamond"></div>
        <div class="geometric-shape shape-triangle"></div>
        <div class="geometric-shape shape-pentagon"></div>
    </div>

    <!-- Aurora orbs -->
    <div class="aurora-orbs">
        <div class="aurora-orb orb-large"></div>
        <div class="aurora-orb orb-medium"></div>
        <div class="aurora-orb orb-small"></div>
    </div>

    <div class="container">
        <div class="login-card">
            <!-- Travel themed icons -->
            <div class="travel-icon icon-1">✈️</div>
            <div class="travel-icon icon-2">🗺️</div>
            <div class="travel-icon icon-3">🎒</div>
            
            <div class="header">
                <h1 class="title">Travel Log</h1>
                <p class="subtitle">Begin Your Epic Journey</p>
                <p class="tagline">Where every adventure becomes a story</p>
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" id="loginForm">
                @csrf

                <!-- Email field -->
                <div class="form-group">
                    <label for="email" class="form-label">
                        <span class="label-icon">📧</span>
                        Email Address
                    </label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        class="form-input" 
                        placeholder="your.email@adventure.com"
                        required 
                        autofocus 
                        autocomplete="username"
                        :value="old('email')"
                    />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Password field -->
                <div class="form-group">
                    <label for="password" class="form-label">
                        <span class="label-icon">🔐</span>
                        Password
                    </label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        class="form-input" 
                        placeholder="Enter your secret key"
                        required 
                        autocomplete="current-password"
                    />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Remember me -->
                <div class="checkbox-container">
                    <input type="checkbox" id="remember_me" name="remember" class="checkbox">
                    <label for="remember_me" class="checkbox-label">Remember me for future expeditions</label>
                </div>

                <!-- Form footer -->
                <div class="form-footer">
                    <a href="{{ route('password.request') }}" class="btn btn-link" id="forgotPassword">
                        Forgot Password?
                    </a>
                    <button type="submit" class="btn btn-primary" id="loginBtn">
                        Launch Adventure
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Create cosmic background
        function createCosmicBackground() {
            const cosmicBg = document.getElementById('cosmicBg');
            
            // Create stars
            for (let i = 0; i < 100; i++) {
                const star = document.createElement('div');
                star.className = 'star';
                star.style.left = Math.random() * 100 + '%';
                star.style.top = Math.random() * 100 + '%';
                star.style.animationDelay = Math.random() * 3 + 's';
                cosmicBg.appendChild(star);
            }

            // Create shooting stars
            for (let i = 0; i < 5; i++) {
                const shootingStar = document.createElement('div');
                shootingStar.className = 'shooting-star';
                shootingStar.style.left = Math.random() * 100 + '%';
                shootingStar.style.animationDelay = Math.random() * 4 + 's';
                shootingStar.style.animationDuration = (Math.random() * 2 + 3) + 's';
                cosmicBg.appendChild(shootingStar);
            }
        }

        // Enhanced form interactions
        document.addEventListener('DOMContentLoaded', function() {
            createCosmicBackground();

            const form = document.getElementById('loginForm');
            const inputs = document.querySelectorAll('.form-input');
            const loginBtn = document.getElementById('loginBtn');
            const statusMessage = document.getElementById('statusMessage');

            // Enhanced input effects
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.style.transform = 'translateY(-4px)';
                    this.parentElement.querySelector('.form-label').style.color = '#64ffda';
                });

                input.addEventListener('blur', function() {
                    this.parentElement.style.transform = 'translateY(0)';
                    if (!this.value) {
                        this.parentElement.querySelector('.form-label').style.color = '#f0f0f0';
                    }
                });

                // Real-time validation
                input.addEventListener('input', function() {
                    const errorEl = this.parentElement.querySelector('.error-message');
                    if (this.value.length > 0) {
                        this.style.borderColor = 'rgba(100, 255, 218, 0.5)';
                        if (errorEl) errorEl.style.display = 'none';
                    } else {
                        this.style.borderColor = 'rgba(255, 255, 255, 0.15)';
                    }
                });
            });

            // Form submission - let Laravel handle it naturally
            form.addEventListener('submit', function(e) {
                // Just add visual loading effect, don't prevent default
                const originalText = loginBtn.textContent;
                loginBtn.textContent = 'Preparing Launch...';
                loginBtn.classList.add('loading');
                loginBtn.disabled = true;
                
                // Re-enable after a short delay in case of validation errors
                setTimeout(() => {
                    loginBtn.textContent = originalText;
                    loginBtn.classList.remove('loading');
                    loginBtn.disabled = false;
                }, 3000);
            });

            // Forgot password effect - let Laravel handle the route
            document.getElementById('forgotPassword').addEventListener('click', function(e) {
                // Just add visual effect, don't prevent navigation
                this.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    this.style.transform = 'scale(1)';
                }, 150);
            });