<?php
session_start();

// Nếu đã đăng nhập, chuyển trực tiếp sang index.php
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unleash the Sound - NewMusic</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0a2e3d 0%, #1a4d5c 50%, #0f3a47 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            position: relative;
        }

        /* Animated background stars */
        .stars {
            position: fixed;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            z-index: 1;
        }

        .star {
            position: absolute;
            width: 2px;
            height: 2px;
            background: white;
            border-radius: 50%;
            animation: twinkle 3s infinite;
        }

        @keyframes twinkle {
            0%, 100% { opacity: 0.3; }
            50% { opacity: 1; }
        }

        .container {
            position: relative;
            z-index: 2;
            text-align: center;
            animation: fadeInDown 1s ease-out;
        }

        .title-badge {
            display: inline-block;
            padding: 8px 20px;
            border: 2px solid rgba(76, 175, 80, 0.6);
            border-radius: 30px;
            color: rgba(76, 175, 80, 0.8);
            font-size: 12px;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 30px;
            animation: fadeInDown 1s ease-out 0.2s backwards;
        }

        h1 {
            font-size: 72px;
            color: white;
            margin-bottom: 20px;
            font-weight: 300;
            letter-spacing: 2px;
            animation: fadeInDown 1s ease-out 0.4s backwards;
        }

        h1 .highlight {
            color: #4CAF50;
            font-weight: 600;
        }

        .guitar-icon {
            width: 320px;
            height: 380px;
            margin: 30px auto 50px;
            filter: drop-shadow(0 25px 50px rgba(165, 243, 252, 0.45)); /* glow xanh nhạt */
            animation: floatAndSlightRotate 7s ease-in-out infinite;
}

@keyframes floatAndSlightRotate {
    0%, 100% {
        transform: translateY(0px) rotate(-6deg);
    }
    50% {
        transform: translateY(-30px) rotate(6deg);
    }
}

        .glasses-icon svg {
            width: 100%;
            height: 100%;
            filter: drop-shadow(0 10px 30px rgba(76, 175, 80, 0.3));
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        .description {
            color: rgba(255, 255, 255, 0.6);
            font-size: 16px;
            max-width: 500px;
            margin: 0 auto 50px;
            line-height: 1.6;
            animation: fadeInDown 1s ease-out 0.8s backwards;
        }

        .description-highlight {
            color: rgba(255, 255, 255, 0.8);
            font-style: italic;
        }

        .cta-button {
            display: inline-block;
            padding: 14px 40px;
            border: 2px solid rgba(76, 175, 80, 0.6);
            color: white;
            text-decoration: none;
            border-radius: 30px;
            font-size: 14px;
            letter-spacing: 2px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.4s ease;
            animation: fadeInDown 1s ease-out 1s backwards;
            position: relative;
            overflow: hidden;
            background: transparent;
            font-weight: 600;
        }

        .cta-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: rgba(76, 175, 80, 0.2);
            transition: left 0.4s ease;
            z-index: -1;
        }

        .cta-button:hover::before {
            left: 0;
        }

        .cta-button:hover {
            color: #4CAF50;
            border-color: #4CAF50;
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(76, 175, 80, 0.3);
        }

        .cta-button:active {
            transform: translateY(-1px);
        }

        /* Exit animation */
        body.exit-animation {
            animation: fadeOutUp 1s ease-in forwards;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeOutUp {
            from {
                opacity: 1;
                transform: translateY(0);
            }
            to {
                opacity: 0;
                transform: translateY(-30px);
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            h1 {
                font-size: 48px;
            }

            .glasses-icon {
                width: 180px;
                height: 70px;
            }

            .description {
                font-size: 14px;
            }

            .cta-button {
                padding: 12px 30px;
                font-size: 12px;
            }
        }

        @media (max-width: 480px) {
            h1 {
                font-size: 36px;
            }

            .glasses-icon {
                width: 140px;
                height: 50px;
            }

            .cta-button {
                padding: 10px 25px;
                font-size: 11px;
            }
        }
    </style>
</head>
<body>
    <div class="stars" id="starsContainer"></div>

    <div class="container">
        <div class="title-badge">DOWNTOWN MUSIC / INSTRUMENTS</div>

        <h1>Unleash the <span class="highlight">Sound</span>.</h1>

        <div class="guitar-icon">
        <svg width="280" height="320" viewBox="0 0 280 320" fill="none" xmlns="http://www.w3.org/2000/svg">
        <!-- Thân đàn (body) - hình acoustic guitar -->
        <ellipse cx="140" cy="200" rx="65" ry="80" fill="#0f3a47" stroke="#e0f8ff" stroke-width="18" stroke-linejoin="round"/>
        
        <!-- Soundhole - nổi bật ở giữa thân -->
        <circle cx="140" cy="200" r="28" fill="none" stroke="#67e8f9" stroke-width="14"/>
        <circle cx="140" cy="200" r="20" fill="none" stroke="#0f3a47" stroke-width="1"/>
        
        <!-- Cần đàn (neck) - sáng màu, chìa ra từ thân -->
        <rect x="130" y="35" width="20" height="175" rx="6" fill="#e0f8ff"/>
        <rect x="130" y="35" width="20" height="175" rx="6" fill="none" stroke="#0f3a47" stroke-width="1" stroke-opacity="0.3"/>
        
        <!-- Đầu đàn (headstock) - hình truyền thống -->
        <path d="M130 35 Q115 25 110 15 L135 10 L140 8 L145 10 L170 15 Q165 25 150 35 Z" 
              fill="#e0f8ff" stroke="#0f3a47" stroke-width="1.5"/>
        
        <!-- Tuning pegs (móng đàn) -->
        <circle cx="115" cy="20" r="4" fill="#0f3a47" opacity="0.6"/>
        <circle cx="125" cy="12" r="4" fill="#0f3a47" opacity="0.6"/>
        <circle cx="145" cy="10" r="4" fill="#0f3a47" opacity="0.6"/>
        <circle cx="165" cy="15" r="4" fill="#0f3a47" opacity="0.6"/>
        
        <!-- Phím đàn (frets) - rõ ràng trên cần -->
        <line x1="125" y1="60" x2="155" y2="60" stroke="#0a2e3d" stroke-width="2.5" stroke-opacity="0.7"/>
        <line x1="125" y1="90" x2="155" y2="90" stroke="#0a2e3d" stroke-width="2.5" stroke-opacity="0.7"/>
        <line x1="125" y1="120" x2="155" y2="120" stroke="#0a2e3d" stroke-width="2.5" stroke-opacity="0.7"/>
        <line x1="125" y1="150" x2="155" y2="150" stroke="#0a2e3d" stroke-width="2.5" stroke-opacity="0.7"/>
        <line x1="125" y1="180" x2="155" y2="180" stroke="#0a2e3d" stroke-width="2.5" stroke-opacity="0.7"/>
        
        <!-- Dây đàn (strings) - 6 dây -->
        <line x1="133" y1="8" x2="133" y2="280" stroke="#ffffff" stroke-width="2.5" stroke-opacity="0.95"/>
        <line x1="137" y1="8" x2="137" y2="280" stroke="#ffffff" stroke-width="2.2" stroke-opacity="0.90"/>
        <line x1="140" y1="8" x2="140" y2="280" stroke="#ffffff" stroke-width="2" stroke-opacity="0.85"/>
        <line x1="143" y1="8" x2="143" y2="280" stroke="#ffffff" stroke-width="2" stroke-opacity="0.85"/>
        <line x1="147" y1="8" x2="147" y2="280" stroke="#ffffff" stroke-width="2.2" stroke-opacity="0.90"/>
        <line x1="151" y1="8" x2="151" y2="280" stroke="#ffffff" stroke-width="2.5" stroke-opacity="0.95"/>
        
        <!-- Chi tiết thân - đường chia nửa -->
        <line x1="140" y1="140" x2="140" y2="260" stroke="#0f3a47" stroke-width="1" stroke-opacity="0.3" stroke-dasharray="4,4"/>
    </svg>
</div>

        <p class="description">
            Embark on a journey of sound and precision <span class="description-highlight">Instruments crafted for true artistry</span>. 
            Instruments crafted beyond imagination.
        </p>

        <a href="#" class="cta-button" onclick="navigateToIndex(event)">SHOPPING NOW →</a>
    </div>

    <script>
        // Generate random stars
        function generateStars() {
            const starsContainer = document.getElementById('starsContainer');
            const starCount = 50;

            for (let i = 0; i < starCount; i++) {
                const star = document.createElement('div');
                star.className = 'star';
                star.style.left = Math.random() * 100 + '%';
                star.style.top = Math.random() * 100 + '%';
                star.style.animationDelay = Math.random() * 3 + 's';
                starsContainer.appendChild(star);
            }
        }

        // Navigate to index.php with animation
        function navigateToIndex(event) {
            event.preventDefault();
            document.body.classList.add('exit-animation');
            
            setTimeout(() => {
                window.location.href = 'index.php';
            }, 800);
        }

        // Initialize
        generateStars();
    </script>
</body>
</html>
