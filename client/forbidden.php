<?php
session_start();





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
            background: linear-gradient(135deg, #2d5016, #4a7c59, #6b8e23);
            min-height: 100vh;
            overflow: hidden;
            position: relative;
        }

        /* Animated background leaves */
        .leaf-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 1;
        }

        .floating-leaf {
            position: absolute;
            opacity: 0.1;
            animation: float 15s infinite linear;
        }

        .floating-leaf:nth-child(1) { left: 10%; animation-delay: 0s; }
        .floating-leaf:nth-child(2) { left: 20%; animation-delay: -2s; }
        .floating-leaf:nth-child(3) { left: 70%; animation-delay: -4s; }
        .floating-leaf:nth-child(4) { left: 80%; animation-delay: -6s; }
        .floating-leaf:nth-child(5) { left: 50%; animation-delay: -8s; }

        @keyframes float {
            0% { transform: translateY(100vh) rotate(0deg); }
            100% { transform: translateY(-100px) rotate(360deg); }
        }

        /* Forbidden Screen */
        .forbidden-screen {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            text-align: center;
            padding: 2rem;
            position: relative;
            z-index: 10;
            background: radial-gradient(circle at center, rgba(139, 69, 19, 0.3), transparent 70%);
        }

        .forbidden-icon {
            width: 120px;
            height: 120px;
            background: linear-gradient(45deg, #8B4513, #A0522D);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            animation: pulse 2s infinite;
            border: 4px solid #228B22;
        }

        .forbidden-icon::before {
            content: "🍎";
            font-size: 3rem;
            filter: grayscale(100%) contrast(150%);
        }

        .forbidden-icon::after {
            content: "⚠️";
            position: absolute;
            font-size: 2rem;
            bottom: -10px;
            right: -10px;
            background: #FF4444;
            border-radius: 50%;
            padding: 5px;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        .forbidden-title {
            color: #FF6B6B;
            font-size: 3rem;
            font-weight: bold;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
            animation: glow 2s ease-in-out infinite alternate;
        }

        @keyframes glow {
            from { text-shadow: 2px 2px 4px rgba(0,0,0,0.5), 0 0 10px #FF6B6B; }
            to { text-shadow: 2px 2px 4px rgba(0,0,0,0.5), 0 0 20px #FF6B6B, 0 0 30px #FF6B6B; }
        }

        .forbidden-message {
            color: #E8F5E8;
            font-size: 1.2rem;
            max-width: 600px;
            line-height: 1.6;
            margin-bottom: 2rem;
            background: rgba(0,0,0,0.3);
            padding: 1.5rem;
            border-radius: 15px;
            border: 2px solid #228B22;
        }

        .error-code {
            color: #90EE90;
            font-family: 'Courier New', monospace;
            font-size: 1.1rem;
            margin-bottom: 2rem;
            background: rgba(0,0,0,0.5);
            padding: 1rem;
            border-radius: 8px;
            border-left: 4px solid #32CD32;
        }

        .login-button {
            background: linear-gradient(45deg, #228B22, #32CD32);
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 25px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(34, 139, 34, 0.3);
            text-decoration: none;
            display: inline-block;
        }

        .login-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 20px rgba(34, 139, 34, 0.4);
            background: linear-gradient(45deg, #32CD32, #228B22);
        }

        /* Logout Loading Screen */
        .logout-screen {
            display: none;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            text-align: center;
            padding: 2rem;
            position: relative;
            z-index: 10;
            background: radial-gradient(circle at center, rgba(34, 139, 34, 0.3), transparent 70%);
        }

        .logout-icon {
            width: 100px;
            height: 100px;
            background: linear-gradient(45deg, #228B22, #32CD32);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            animation: spin 2s linear infinite;
        }

        .logout-icon::before {
            content: "🍎";
            font-size: 2.5rem;
            animation: counter-spin 2s linear infinite;
        }

        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        @keyframes counter-spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(-360deg); }
        }

        .logout-title {
            color: #90EE90;
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .logout-message {
            color: #E8F5E8;
            font-size: 1.1rem;
            margin-bottom: 2rem;
        }

        .progress-bar {
            width: 300px;
            height: 8px;
            background: rgba(255,255,255,0.2);
            border-radius: 4px;
            overflow: hidden;
            margin-bottom: 1rem;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #228B22, #32CD32, #90EE90);
            width: 0%;
            animation: progress 3s ease-in-out infinite;
            border-radius: 4px;
        }

        @keyframes progress {
            0% { width: 0%; }
            50% { width: 70%; }
            100% { width: 100%; }
        }

        .status-text {
            color: #90EE90;
            font-family: 'Courier New', monospace;
            font-size: 0.9rem;
            animation: blink 1s infinite;
        }

        @keyframes blink {
            0%, 50% { opacity: 1; }
            51%, 100% { opacity: 0.5; }
        }

        /* Toggle buttons */
        .toggle-buttons {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 100;
            display: flex;
            gap: 10px;
        }

        .toggle-btn {
            background: rgba(0,0,0,0.7);
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: background 0.3s ease;
        }

        .toggle-btn:hover {
            background: rgba(0,0,0,0.9);
        }

        .toggle-btn.active {
            background: #228B22;
        }
    </style>
</head>
<body>
    <!-- Floating leaves background -->
    <div class="leaf-bg">
        <div class="floating-leaf">🍃</div>
        <div class="floating-leaf">🌿</div>
        <div class="floating-leaf">🍃</div>
        <div class="floating-leaf">🌿</div>
        <div class="floating-leaf">🍃</div>
    </div>

    <!-- Forbidden Access Screen -->
    <div class="forbidden-screen" id="forbiddenScreen">
        <div class="forbidden-icon"></div>
        <h1 class="forbidden-title">ACCESS DENIED</h1>
        <div class="forbidden-message">
            <strong>🔒 Restricted Agricultural Zone</strong><br>
            You do not have permission to access the Tomato Leaf Classification System. This area requires specialized botanical clearance and authenticated researcher credentials.
        </div>
        <div class="error-code">
            ERROR 403: PHYTOPATHOLOGY_ACCESS_DENIED<br>
            Timestamp: 2025-06-02 14:32:18 UTC<br>
            Session ID: TLC-7829-BF41-A3E9
        </div>
        <a href="login" class="login-button" name="loginBtn">
            🌱 Request Access
        </a>
    </div>


    <script>
        function showForbidden() {
            document.getElementById('forbiddenScreen').style.display = 'flex';
            document.getElementById('logoutScreen').style.display = 'none';
            document.querySelectorAll('.toggle-btn').forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
        }

        // Auto-cycle through status messages for logout screen
        const statusMessages = [
            "Encrypting plant data... Please wait",
            "Saving classification results...",
            "Clearing tomato image cache...",
            "Securing botanical database...",
            "Finalizing research session..."
        ];

        let messageIndex = 0;
        setInterval(() => {
            if (document.getElementById('logoutScreen').style.display !== 'none') {
                document.querySelector('.status-text').textContent = statusMessages[messageIndex];
                messageIndex = (messageIndex + 1) % statusMessages.length;
            }
        }, 2000);
    </script>
</body>
</html>