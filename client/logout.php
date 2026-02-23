<?php

session_start();
if (empty($_SESSION["id"])) {
    header("location:forbidden");
}

unset($_SESSION["id"]);
unset($_SESSION["username"]);
session_unset();
session_destroy();
header("Refresh: 5;url=./login");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PeekyTomato</title>
    <link rel="shortcut icon" href="./uploads/Favicon.svg" type="image/*">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1a4d14, #2d5016, #4a7c59, #6b8e23);
            background-size: 400% 400%;
            animation: gradientShift 8s ease infinite;
            min-height: 100vh;
            overflow: hidden;
            position: relative;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Animated particle system */
        .particles {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 1;
        }

        .particle {
            position: absolute;
            font-size: 1.5rem;
            opacity: 0.3;
            animation: particleFloat 12s infinite linear;
        }

        .particle:nth-child(1) { left: 5%; animation-delay: 0s; font-size: 1.2rem; }
        .particle:nth-child(2) { left: 15%; animation-delay: -1s; font-size: 1.8rem; }
        .particle:nth-child(3) { left: 25%; animation-delay: -2s; font-size: 1rem; }
        .particle:nth-child(4) { left: 35%; animation-delay: -3s; font-size: 1.6rem; }
        .particle:nth-child(5) { left: 45%; animation-delay: -4s; font-size: 1.4rem; }
        .particle:nth-child(6) { left: 55%; animation-delay: -5s; font-size: 1.1rem; }
        .particle:nth-child(7) { left: 65%; animation-delay: -6s; font-size: 1.7rem; }
        .particle:nth-child(8) { left: 75%; animation-delay: -7s; font-size: 1.3rem; }
        .particle:nth-child(9) { left: 85%; animation-delay: -8s; font-size: 1.5rem; }
        .particle:nth-child(10) { left: 95%; animation-delay: -9s; font-size: 1.2rem; }

        @keyframes particleFloat {
            0% { 
                transform: translateY(100vh) rotate(0deg); 
                opacity: 0;
            }
            10% { opacity: 0.3; }
            90% { opacity: 0.3; }
            100% { 
                transform: translateY(-100px) rotate(360deg); 
                opacity: 0;
            }
        }

        /* Main container */
        .logout-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            text-align: center;
            padding: 2rem;
            position: relative;
            z-index: 10;
        }

        /* Main tomato icon with complex animations */
        .main-icon {
            width: 140px;
            height: 140px;
            background: linear-gradient(45deg, #228B22, #32CD32, #90EE90);
            background-size: 200% 200%;
            animation: iconGradient 3s ease infinite, iconPulse 2s ease-in-out infinite;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 2rem;
            box-shadow: 
                0 0 30px rgba(34, 139, 34, 0.5),
                0 0 50px rgba(34, 139, 34, 0.3),
                inset 0 0 20px rgba(255, 255, 255, 0.1);
            border: 3px solid rgba(255, 255, 255, 0.2);
            position: relative;
            overflow: hidden;
        }

        .main-icon::before {
            content: "🍅";
            font-size: 4rem;
            animation: iconSpin 4s linear infinite;
            filter: drop-shadow(2px 2px 4px rgba(0,0,0,0.3));
        }

        .main-icon::after {
            content: "";
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.1), transparent);
            animation: iconShine 3s ease-in-out infinite;
        }

        @keyframes iconGradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        @keyframes iconPulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        @keyframes iconSpin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        @keyframes iconShine {
            0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
            50% { transform: translateX(100%) translateY(100%) rotate(45deg); }
            100% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
        }

        /* Title with typewriter effect */
        .logout-title {
            color: #90EE90;
            font-size: 3rem;
            font-weight: bold;
            margin-bottom: 1rem;
            text-shadow: 
                2px 2px 4px rgba(0,0,0,0.8),
                0 0 20px rgba(144, 238, 144, 0.5);
            animation: titleGlow 2s ease-in-out infinite alternate;
        }

        @keyframes titleGlow {
            from { 
                text-shadow: 
                    2px 2px 4px rgba(0,0,0,0.8),
                    0 0 20px rgba(144, 238, 144, 0.5);
            }
            to { 
                text-shadow: 
                    2px 2px 4px rgba(0,0,0,0.8),
                    0 0 30px rgba(144, 238, 144, 0.8),
                    0 0 40px rgba(144, 238, 144, 0.3);
            }
        }

        .logout-subtitle {
            color: #E8F5E8;
            font-size: 1.3rem;
            margin-bottom: 3rem;
            opacity: 0.9;
            animation: fadeInOut 3s ease-in-out infinite;
        }

        @keyframes fadeInOut {
            0%, 100% { opacity: 0.9; }
            50% { opacity: 0.6; }
        }

        /* Enhanced progress section */
        .progress-section {
            width: 100%;
            max-width: 450px;
            margin-bottom: 2rem;
        }

        .progress-label {
            color: #90EE90;
            font-size: 1.1rem;
            margin-bottom: 1rem;
            text-align: left;
            font-weight: 500;
        }

        .progress-container {
            background: rgba(0, 0, 0, 0.4);
            border-radius: 25px;
            padding: 8px;
            box-shadow: inset 0 2px 10px rgba(0,0,0,0.5);
            border: 1px solid rgba(34, 139, 34, 0.3);
        }

        .progress-bar {
            height: 20px;
            background: linear-gradient(90deg, #1a4d14, #228B22, #32CD32, #90EE90);
            background-size: 300% 100%;
            border-radius: 20px;
            width: 0%;
            animation: progressFill 6s ease-in-out infinite, progressShimmer 2s linear infinite;
            box-shadow: 0 0 15px rgba(34, 139, 34, 0.6);
            position: relative;
            overflow: hidden;
        }

        .progress-bar::after {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            animation: progressGlow 1.5s ease-in-out infinite;
        }

        @keyframes progressFill {
            0% { width: 0%; }
            20% { width: 25%; }
            40% { width: 45%; }
            60% { width: 70%; }
            80% { width: 85%; }
            100% { width: 100%; }
        }

        @keyframes progressShimmer {
            0% { background-position: 0% 50%; }
            100% { background-position: 300% 50%; }
        }

        @keyframes progressGlow {
            0% { left: -100%; }
            100% { left: 100%; }
        }

        .progress-percentage {
            color: #90EE90;
            font-family: 'Courier New', monospace;
            font-size: 1.1rem;
            margin-top: 0.5rem;
            text-align: right;
            font-weight: bold;
        }

        /* Status messages with enhanced styling */
        .status-container {
            background: rgba(0, 0, 0, 0.6);
            border-radius: 15px;
            padding: 1.5rem;
            border: 2px solid rgba(34, 139, 34, 0.4);
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.3);
            min-height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .status-text {
            color: #90EE90;
            font-family: 'Courier New', monospace;
            font-size: 1rem;
            text-align: center;
            animation: textBlink 1.5s infinite;
        }

        @keyframes textBlink {
            0%, 70% { opacity: 1; }
            71%, 100% { opacity: 0.4; }
        }

        /* Loading dots */
        .loading-dots {
            display: inline-block;
            margin-left: 5px;
        }

        .loading-dots span {
            display: inline-block;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #32CD32;
            margin: 0 2px;
            animation: dotBounce 1.4s infinite ease-in-out both;
        }

        .loading-dots span:nth-child(1) { animation-delay: -0.32s; }
        .loading-dots span:nth-child(2) { animation-delay: -0.16s; }
        .loading-dots span:nth-child(3) { animation-delay: 0s; }

        @keyframes dotBounce {
            0%, 80%, 100% { 
                transform: scale(0.7);
                opacity: 0.5;
            }
            40% { 
                transform: scale(1);
                opacity: 1;
            }
        }

        /* Floating action indicators */
        .action-indicator {
            position: absolute;
            font-size: 1.5rem;
            opacity: 0;
            animation: actionFloat 4s infinite ease-in-out;
        }

        .action-indicator:nth-child(1) { top: 20%; left: 15%; animation-delay: 0s; }
        .action-indicator:nth-child(2) { top: 30%; right: 20%; animation-delay: 1s; }
        .action-indicator:nth-child(3) { bottom: 30%; left: 10%; animation-delay: 2s; }
        .action-indicator:nth-child(4) { bottom: 25%; right: 15%; animation-delay: 3s; }

        @keyframes actionFloat {
            0%, 100% { 
                opacity: 0; 
                transform: translateY(0px) scale(0.8);
            }
            50% { 
                opacity: 0.6; 
                transform: translateY(-20px) scale(1);
            }
        }
    </style>
</head>
<body>
    <!-- Particle system -->
    <div class="particles">
        <div class="particle">🍃</div>
        <div class="particle">🌿</div>
        <div class="particle">🍅</div>
        <div class="particle">🍃</div>
        <div class="particle">🌱</div>
        <div class="particle">🌿</div>
        <div class="particle">🍅</div>
        <div class="particle">🍃</div>
        <div class="particle">🌱</div>
        <div class="particle">🌿</div>
    </div>

    <!-- Floating action indicators -->
    <div class="action-indicator">🔒</div>
    <div class="action-indicator">💾</div>
    <div class="action-indicator">🗂️</div>
    <div class="action-indicator">🔐</div>

    <!-- Main logout container -->
    <div class="logout-container">
        <div class="main-icon"></div>
        
        <h1 class="logout-title">Logging Out</h1>
        <p class="logout-subtitle">Securing your botanical research session</p>
        
        <div class="progress-section">
            <div class="progress-label">System Status</div>
            <div class="progress-container">
                <div class="progress-bar"></div>
            </div>
            <div class="progress-percentage" id="progressPercent">0%</div>
        </div>
        
        <div class="status-container">
            <div class="status-text" id="statusText">
                Initializing logout sequence<span class="loading-dots"><span></span><span></span><span></span></span>
            </div>
        </div>
    </div>

    <script>
        // Enhanced status messages with more detail
        const statusMessages = [
            "Initializing logout sequence",
            "Encrypting tomato leaf analysis data",
            "Saving classification model parameters",
            "Archiving plant disease detection results",
            "Clearing temporary image cache",
            "Securing botanical database connections",
            "Finalizing research session metadata",
            "Backing up phytopathology findings",
            "Cleaning agricultural data buffers",
            "Validating crop analysis integrity",
            "Synchronizing plant health records",
            "Terminating ML model instances",
            "Logout sequence completed successfully"
        ];

        let currentMessageIndex = 0;
        let progressValue = 0;

        function updateStatus() {
            const statusElement = document.getElementById('statusText');
            const progressElement = document.getElementById('progressPercent');
            
            // Update status message
            if (currentMessageIndex < statusMessages.length) {
                statusElement.innerHTML = statusMessages[currentMessageIndex] + 
                    '<span class="loading-dots"><span></span><span></span><span></span></span>';
                currentMessageIndex++;
            }
            
            // Update progress
            progressValue = Math.min(100, progressValue + (620 / statusMessages.length));
            progressElement.textContent = Math.round(progressValue) + '%';
            
            // Continue until complete
            if (currentMessageIndex < statusMessages.length) {
                setTimeout(updateStatus, 2000 + Math.random() * 1000); // Variable timing
            } else {
                // Final completion state
                setTimeout(() => {
                    statusElement.innerHTML = 'Session terminated securely ✓';
                    document.querySelector('.main-icon').style.animation = 'iconPulse 0.5s ease-in-out 3';
                }, 1000);
            }
        }

        // Start the logout sequence
        setTimeout(updateStatus, 1000);

        // Add some dynamic particle spawning
        function createParticle() {
            const particles = document.querySelector('.particles');
            const particle = document.createElement('div');
            particle.className = 'particle';
            particle.style.left = Math.random() * 100 + '%';
            particle.style.animationDelay = '0s';
            particle.style.fontSize = (1 + Math.random()) + 'rem';
            
            const icons = ['🍃', '🌿', '🍅', '🌱', '🔬', '📊'];
            particle.textContent = icons[Math.floor(Math.random() * icons.length)];
            
            particles.appendChild(particle);
            
            // Remove particle after animation
            setTimeout(() => {
                if (particle.parentNode) {
                    particle.parentNode.removeChild(particle);
                }
            }, 12000);
        }

        // Spawn new particles periodically
        setInterval(createParticle, 3000);
    </script>
</body>
</html>