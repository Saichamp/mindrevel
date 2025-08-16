<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loading...</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 50%, #16213e 100%);
            height: 100vh;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }

        /* Animated background particles */
        .bg-particles {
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
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 6s infinite ease-in-out;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); opacity: 0.3; }
            50% { transform: translateY(-20px) rotate(180deg); opacity: 0.8; }
        }

        /* Main container with reveal effect */
        .splash-container {
            position: relative;
            z-index: 10;
            text-align: center;
            animation: fadeInScale 1s ease-out;
        }

        @keyframes fadeInScale {
            0% {
                opacity: 0;
                transform: scale(0.5) rotateY(180deg);
            }
            50% {
                opacity: 0.7;
                transform: scale(1.1) rotateY(90deg);
            }
            100% {
                opacity: 1;
                transform: scale(1) rotateY(0deg);
            }
        }

        /* Enhanced gearbox styles */
        .gearbox {
            background: linear-gradient(145deg, #0d0d0d, #1a1a1a);
            height: 200px;
            width: 280px;
            position: relative;
            border: none;
            overflow: hidden;
            border-radius: 15px;
            box-shadow: 
                0px 0px 30px rgba(0, 255, 255, 0.3),
                0px 0px 60px rgba(0, 255, 255, 0.1),
                inset 0px 2px 4px rgba(255, 255, 255, 0.1);
            margin: 0 auto 30px;
            animation: pulse 2s infinite ease-in-out;
        }

        @keyframes pulse {
            0%, 100% { 
                box-shadow: 
                    0px 0px 30px rgba(0, 255, 255, 0.3),
                    0px 0px 60px rgba(0, 255, 255, 0.1),
                    inset 0px 2px 4px rgba(255, 255, 255, 0.1);
            }
            50% { 
                box-shadow: 
                    0px 0px 40px rgba(0, 255, 255, 0.5),
                    0px 0px 80px rgba(0, 255, 255, 0.2),
                    inset 0px 2px 4px rgba(255, 255, 255, 0.2);
            }
        }

        .gearbox .overlay {
            border-radius: 15px;
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 10;
            box-shadow: inset 0px 0px 30px rgba(0, 0, 0, 0.8);
            background: transparent;
        }

        /* Gear animations */
        @keyframes clockwise {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @keyframes counter-clockwise {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(-360deg); }
        }

        .gear {
            position: absolute;
            height: 80px;
            width: 80px;
            box-shadow: 
                0px -2px 0px 0px #00ffff,
                0px 2px 0px 0px #004444,
                0px 0px 10px rgba(0, 255, 255, 0.3);
            border-radius: 40px;
        }

        .gear.large {
            height: 140px;
            width: 140px;
            border-radius: 70px;
        }

        .gear.large:after {
            height: 110px;
            width: 110px;
            border-radius: 55px;
            margin-left: -55px;
            margin-top: -55px;
        }

        .gear.one { top: 15px; left: 15px; }
        .gear.two { top: 70px; left: 80px; }
        .gear.three { top: 125px; left: 15px; }
        .gear.four { top: 20px; left: 150px; }

        .gear:after {
            content: "";
            position: absolute;
            height: 50px;
            width: 50px;
            border-radius: 50px;
            background: linear-gradient(145deg, #0a0a0a, #1a1a1a);
            top: 50%;
            left: 50%;
            margin-left: -25px;
            margin-top: -25px;
            z-index: 3;
            box-shadow: 
                0px 0px 10px rgba(0, 255, 255, 0.2),
                inset 0px 0px 10px rgba(0, 0, 0, 0.3),
                inset 0px 2px 2px 0px #111,
                inset 0px -1px 2px 0px #00ffff;
        }

        .gear-inner {
            position: relative;
            height: 100%;
            width: 100%;
            background: linear-gradient(145deg, #333, #666);
            border-radius: 40px;
            border: 2px solid rgba(0, 255, 255, 0.3);
        }

        .large .gear-inner { border-radius: 70px; }

        .gear.one .gear-inner { animation: counter-clockwise 2s infinite linear; }
        .gear.two .gear-inner { animation: clockwise 2s infinite linear; }
        .gear.three .gear-inner { animation: counter-clockwise 2s infinite linear; }
        .gear.four .gear-inner { animation: counter-clockwise 4s infinite linear; }

        .gear-inner .bar {
            background: linear-gradient(90deg, #555, #777);
            height: 20px;
            width: 90px;
            position: absolute;
            left: 50%;
            margin-left: -45px;
            top: 50%;
            margin-top: -10px;
            border-radius: 3px;
            border: 1px solid rgba(0, 255, 255, 0.2);
            box-shadow: 0px 0px 5px rgba(0, 255, 255, 0.1);
        }

        .large .gear-inner .bar {
            margin-left: -75px;
            width: 150px;
        }

        .gear-inner .bar:nth-child(2) { transform: rotate(60deg); }
        .gear-inner .bar:nth-child(3) { transform: rotate(120deg); }
        .gear-inner .bar:nth-child(4) { transform: rotate(90deg); }
        .gear-inner .bar:nth-child(5) { transform: rotate(30deg); }
        .gear-inner .bar:nth-child(6) { transform: rotate(150deg); }

        /* Text styling */
        .loading-text {
            color: #00ffff;
            font-size: 2.5rem;
            font-weight: bold;
            text-shadow: 
                0px 0px 10px rgba(0, 255, 255, 0.8),
                0px 0px 20px rgba(0, 255, 255, 0.4);
            animation: textGlow 1.5s infinite alternate ease-in-out;
            margin-bottom: 20px;
        }

        @keyframes textGlow {
            0% {
                text-shadow: 
                    0px 0px 10px rgba(0, 255, 255, 0.8),
                    0px 0px 20px rgba(0, 255, 255, 0.4);
            }
            100% {
                text-shadow: 
                    0px 0px 20px rgba(0, 255, 255, 1),
                    0px 0px 30px rgba(0, 255, 255, 0.6);
            }
        }

        .subtitle {
            color: #ffffff;
            font-size: 1.2rem;
            opacity: 0.8;
            animation: fadeInUp 2s ease-out 0.5s both;
        }

        @keyframes fadeInUp {
            0% {
                opacity: 0;
                transform: translateY(30px);
            }
            100% {
                opacity: 0.8;
                transform: translateY(0);
            }
        }

        /* Progress bar */
        .progress-container {
            width: 280px;
            height: 4px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 2px;
            overflow: hidden;
            margin: 30px auto 0;
            animation: fadeInUp 2s ease-out 1s both;
        }

        .progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #00ffff, #0099cc);
            border-radius: 2px;
            width: 0%;
            animation: progressFill 5s linear;
            box-shadow: 0px 0px 10px rgba(0, 255, 255, 0.5);
        }

        @keyframes progressFill {
            0% { width: 0%; }
            100% { width: 100%; }
        }

        /* Exit animation */
        .fade-out {
            animation: fadeOutScale 0.8s ease-in forwards;
        }

        @keyframes fadeOutScale {
            0% {
                opacity: 1;
                transform: scale(1);
            }
            100% {
                opacity: 0;
                transform: scale(1.2);
            }
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .gearbox {
                height: 150px;
                width: 220px;
            }
            
            .loading-text {
                font-size: 2rem;
            }
            
            .subtitle {
                font-size: 1rem;
            }
            
            .progress-container {
                width: 220px;
            }
            
            .gear {
                height: 60px;
                width: 60px;
                border-radius: 30px;
            }
            
            .gear.large {
                height: 100px;
                width: 100px;
                border-radius: 50px;
            }
            
            .gear.one { top: 10px; left: 10px; }
            .gear.two { top: 50px; left: 60px; }
            .gear.three { top: 90px; left: 10px; }
            .gear.four { top: 15px; left: 130px; }
        }

        @media (max-width: 480px) {
            .gearbox {
                height: 120px;
                width: 180px;
            }
            
            .loading-text {
                font-size: 1.5rem;
            }
            
            .progress-container {
                width: 180px;
            }
        }
    </style>
</head>
<body>
    <!-- Background particles -->
    <div class="bg-particles" id="particles"></div>
    
    <!-- Main splash container -->
    <div class="splash-container" id="splashContainer">
        <div class="gearbox">
            <div class="overlay"></div>
            <div class="gear one">
                <div class="gear-inner">
                    <div class="bar"></div>
                    <div class="bar"></div>
                    <div class="bar"></div>
                </div>
            </div>
            <div class="gear two">
                <div class="gear-inner">
                    <div class="bar"></div>
                    <div class="bar"></div>
                    <div class="bar"></div>
                </div>
            </div>
            <div class="gear three">
                <div class="gear-inner">
                    <div class="bar"></div>
                    <div class="bar"></div>
                    <div class="bar"></div>
                </div>
            </div>
            <div class="gear four large">
                <div class="gear-inner">
                    <div class="bar"></div>
                    <div class="bar"></div>
                    <div class="bar"></div>
                    <div class="bar"></div>
                    <div class="bar"></div>
                    <div class="bar"></div>
                </div>
            </div>
        </div>
        
        <div class="loading-text">LOADING</div>
        <div class="subtitle">Welcome to dev3 solutions, where creativity meets talent....</div>
        
        <div class="progress-container">
            <div class="progress-bar"></div>
        </div>
    </div>

    <!-- Audio element for splash sound -->
    <audio id="splashAudio" preload="auto">
        <!-- You can replace this with your own audio file -->
        <source src="assets/sound.mp3" type="audio/wav">
    </audio>

    <script>
        // Create floating particles
        function createParticles() {
            const particlesContainer = document.getElementById('particles');
            const particleCount = window.innerWidth < 768 ? 15 : 25;
            
            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';
                
                const size = Math.random() * 4 + 2;
                particle.style.width = size + 'px';
                particle.style.height = size + 'px';
                particle.style.left = Math.random() * 100 + '%';
                particle.style.top = Math.random() * 100 + '%';
                particle.style.animationDelay = Math.random() * 6 + 's';
                particle.style.animationDuration = (Math.random() * 4 + 4) + 's';
                
                particlesContainer.appendChild(particle);
            }
        }

        // Generate a simple beep sound using Web Audio API
        function generateBeepSound() {
            const audioContext = new (window.AudioContext || window.webkitAudioContext)();
            const oscillator = audioContext.createOscillator();
            const gainNode = audioContext.createGain();
            
            oscillator.connect(gainNode);
            gainNode.connect(audioContext.destination);
            
            oscillator.frequency.setValueAtTime(800, audioContext.currentTime);
            oscillator.frequency.exponentialRampToValueAtTime(400, audioContext.currentTime + 0.1);
            
            gainNode.gain.setValueAtTime(0, audioContext.currentTime);
            gainNode.gain.linearRampToValueAtTime(0.3, audioContext.currentTime + 0.01);
            gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.5);
            
            oscillator.start(audioContext.currentTime);
            oscillator.stop(audioContext.currentTime + 0.5);
        }

        // Play startup sound and handle the splash sequence
        function initializeSplash() {
            // Create particles
            createParticles();
            
            // Try to play the actual audio file first
            const audio = document.getElementById('splashAudio');
            
            // Attempt to play the audio file
            const playAudio = () => {
                audio.play().then(() => {
                    console.log('Audio played successfully');
                }).catch((error) => {
                    console.log('Audio play failed, using fallback sounds:', error);
                    // Fallback to generated sounds if audio file fails
                    setTimeout(() => {
                        try {
                            generateBeepSound();
                        } catch (e) {
                            console.log('Audio context not available');
                        }
                    }, 500);
                    
                    setTimeout(() => {
                        try {
                            generateBeepSound();
                        } catch (e) {
                            console.log('Audio context not available');
                        }
                    }, 1000);
                });
            };
            
            // Try to play immediately
            playAudio();
            
            // Start exit animation after 4.5 seconds
            setTimeout(() => {
                const container = document.getElementById('splashContainer');
                container.classList.add('fade-out');
            }, 4500);
            
            // Redirect after 5 seconds
            setTimeout(() => {
                window.location.href = 'index.php';
            }, 5000);
        }

        // Handle user interaction for audio context
        function handleUserInteraction() {
            const audio = document.getElementById('splashAudio');
            
            // Try to play audio on first user interaction
            audio.play().catch((error) => {
                console.log('Audio play failed even with user interaction:', error);
            });
            
            // Remove event listeners after first interaction
            document.removeEventListener('click', handleUserInteraction);
            document.removeEventListener('keydown', handleUserInteraction);
            document.removeEventListener('touchstart', handleUserInteraction);
        }

        // Initialize when page loads
        document.addEventListener('DOMContentLoaded', function() {
            // Add event listeners for user interaction (required for audio)
            document.addEventListener('click', handleUserInteraction);
            document.addEventListener('keydown', handleUserInteraction);
            document.addEventListener('touchstart', handleUserInteraction);
            
            // Start the splash sequence
            initializeSplash();
        });

        // Handle window resize for responsive particles
        window.addEventListener('resize', function() {
            const particlesContainer = document.getElementById('particles');
            particlesContainer.innerHTML = '';
            createParticles();
        });
    </script>
</body>
</html>