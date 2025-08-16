<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>dev3 solutions - Our Vision</title>
    
    <style>
        /* Enhanced Variables */
        :root {
            --primary-blue: #4e79ff;
            --primary-blue-light: #6e93ff;
            --primary-cyan: #33c4ff;
            --accent-red: #ff4060;
            --accent-pink: #ff6b8b;
            --accent-purple: #8b5cf6;
            --accent-orange: #ff9e45;
            --dark-bg: #030712;
            --dark-surface: #0f172a;
            --dark-card: #1e293b;
            --text-white: #ffffff;
            --text-light: #e2e8f0;
            --text-gray: #94a3b8;
            --glow-blue: rgba(78, 121, 255, 0.3);
            --glow-cyan: rgba(51, 196, 255, 0.3);
            --glow-red: rgba(255, 64, 96, 0.3);
        }
        
        /* Reset & Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        html {
            scroll-behavior: smooth;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background: linear-gradient(135deg, var(--dark-bg) 0%, #0a0f1c 50%, var(--dark-bg) 100%);
            color: var(--text-light);
            line-height: 1.6;
            overflow-x: hidden;
            position: relative;
        }
        
        /* Enhanced Canvas Background */
        #background-canvas {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -2;
        }
        
        /* Animated gradient overlay */
        .gradient-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background: radial-gradient(
                ellipse at 20% 50%, 
                rgba(78, 121, 255, 0.1) 0%, 
                transparent 50%
            ),
            radial-gradient(
                ellipse at 80% 20%, 
                rgba(255, 64, 96, 0.08) 0%, 
                transparent 50%
            ),
            radial-gradient(
                ellipse at 40% 80%, 
                rgba(51, 196, 255, 0.06) 0%, 
                transparent 50%
            );
            animation: gradientShift 20s ease-in-out infinite;
        }
        
        @keyframes gradientShift {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.8; transform: scale(1.05); }
        }
        
        /* Enhanced Content Styles */
        .vision-container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            position: relative;
            z-index: 1;
        }
        
        .vision-hero {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 80px 0;
            position: relative;
        }
        
        .vision-heading {
            font-size: clamp(2.5rem, 7vw, 5.5rem);
            font-weight: 900;
            line-height: 1.1;
            margin-bottom: 32px;
            opacity: 0;
            animation: fadeInUp 1.2s ease-out 0.3s forwards;
        }
        
        .vision-heading-normal {
            color: var(--text-white);
            text-shadow: 0 0 30px rgba(255, 255, 255, 0.1);
        }
        
        .vision-heading-gradient-blue {
            background: linear-gradient(135deg, var(--primary-blue), var(--primary-cyan), var(--accent-purple));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            position: relative;
            animation: textGlow 3s ease-in-out infinite alternate;
        }
        
        .vision-heading-gradient-red {
            background: linear-gradient(135deg, var(--accent-red), var(--accent-orange), var(--accent-pink));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            position: relative;
            animation: textGlow 3s ease-in-out infinite alternate-reverse;
        }
        
        @keyframes textGlow {
            0% { filter: drop-shadow(0 0 5px rgba(78, 121, 255, 0.3)); }
            100% { filter: drop-shadow(0 0 20px rgba(78, 121, 255, 0.8)); }
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .vision-description {
            font-size: clamp(1.1rem, 2vw, 1.4rem);
            max-width: 800px;
            margin-bottom: 48px;
            color: var(--text-gray);
            opacity: 0;
            animation: fadeInUp 1.2s ease-out 0.6s forwards;
            line-height: 1.8;
        }
        
        .vision-buttons {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            opacity: 0;
            animation: fadeInUp 1.2s ease-out 0.9s forwards;
        }
        
        .vision-button {
            padding: 16px 40px;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            backdrop-filter: blur(10px);
        }
        
        .vision-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.6s;
        }
        
        .vision-button:hover::before {
            left: 100%;
        }
        
        .vision-button-primary {
            background: linear-gradient(135deg, var(--primary-blue), var(--primary-cyan));
            color: white;
            box-shadow: 0 8px 32px var(--glow-blue);
        }
        
        .vision-button-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 48px var(--glow-blue);
        }
        
        .vision-button-outline {
            background: rgba(78, 121, 255, 0.1);
            color: white;
            border: 2px solid var(--primary-blue);
            box-shadow: 0 8px 32px rgba(78, 121, 255, 0.1);
        }
        
        .vision-button-outline:hover {
            background: rgba(78, 121, 255, 0.2);
            transform: translateY(-3px);
            box-shadow: 0 12px 48px rgba(78, 121, 255, 0.3);
        }
        
        .vision-scroll {
            position: absolute;
            bottom: 40px;
            left: 50%;
            transform: translateX(-50%);
            color: var(--text-gray);
            font-size: 0.9rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            text-align: center;
            animation: bounce 2s infinite;
        }
        
        .vision-scroll::after {
            content: '';
            display: block;
            width: 2px;
            height: 20px;
            background: linear-gradient(to bottom, var(--primary-blue), transparent);
            margin: 10px auto;
            animation: scrollLine 2s infinite;
        }
        
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateX(-50%) translateY(0); }
            40% { transform: translateX(-50%) translateY(-10px); }
            60% { transform: translateX(-50%) translateY(-5px); }
        }
        
        @keyframes scrollLine {
            0% { height: 20px; opacity: 1; }
            50% { height: 30px; opacity: 0.7; }
            100% { height: 20px; opacity: 1; }
        }
        
        /* Enhanced Section Styles */
        .vision-section {
            padding: 120px 0;
            position: relative;
        }
        
        .vision-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 1px;
            height: 100%;
            background: linear-gradient(to bottom, transparent, var(--primary-blue), transparent);
            opacity: 0.3;
        }
        
        .vision-section-title {
            font-size: clamp(2.2rem, 5vw, 3.5rem);
            font-weight: 900;
            margin-bottom: 24px;
            text-align: center;
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .vision-section-title.animate {
            opacity: 1;
            transform: translateY(0);
        }
        
        .vision-section-subtitle {
            font-size: 1.3rem;
            color: var(--text-gray);
            text-align: center;
            margin-bottom: 80px;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1) 0.2s;
        }
        
        .vision-section-subtitle.animate {
            opacity: 1;
            transform: translateY(0);
        }
        
        /* Enhanced Goals Grid */
        .vision-goals-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 32px;
        }
        
        .vision-goal-card {
            background: linear-gradient(145deg, var(--dark-surface), var(--dark-card));
            border-radius: 20px;
            padding: 40px;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(78, 121, 255, 0.1);
            opacity: 0;
            transform: translateY(40px);
        }
        
        .vision-goal-card.animate {
            opacity: 1;
            transform: translateY(0);
        }
        
        .vision-goal-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--primary-blue), var(--primary-cyan));
            transform: scaleX(0);
            transition: transform 0.5s ease;
        }
        
        .vision-goal-card:hover::before {
            transform: scaleX(1);
        }
        
        .vision-goal-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 60px rgba(78, 121, 255, 0.15);
            border-color: rgba(78, 121, 255, 0.3);
        }
        
        .vision-goal-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 70px;
            height: 70px;
            border-radius: 16px;
            background: linear-gradient(135deg, rgba(78, 121, 255, 0.2), rgba(78, 121, 255, 0.1));
            color: var(--primary-blue);
            font-size: 28px;
            margin-bottom: 24px;
            transition: all 0.4s ease;
            box-shadow: 0 8px 32px rgba(78, 121, 255, 0.2);
        }
        
        .vision-goal-card:hover .vision-goal-icon {
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 12px 48px rgba(78, 121, 255, 0.4);
        }
        
        .vision-goal-card:nth-child(2) .vision-goal-icon {
            background: linear-gradient(135deg, rgba(255, 64, 96, 0.2), rgba(255, 64, 96, 0.1));
            color: var(--accent-red);
            box-shadow: 0 8px 32px rgba(255, 64, 96, 0.2);
        }
        
        .vision-goal-card:nth-child(3) .vision-goal-icon {
            background: linear-gradient(135deg, rgba(51, 196, 255, 0.2), rgba(51, 196, 255, 0.1));
            color: var(--primary-cyan);
            box-shadow: 0 8px 32px rgba(51, 196, 255, 0.2);
        }
        
        .vision-goal-card:nth-child(4) .vision-goal-icon {
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.2), rgba(139, 92, 246, 0.1));
            color: var(--accent-purple);
            box-shadow: 0 8px 32px rgba(139, 92, 246, 0.2);
        }
        
        .vision-goal-title {
            font-size: 1.6rem;
            font-weight: 700;
            margin-bottom: 16px;
            color: var(--text-white);
        }
        
        .vision-goal-description {
            color: var(--text-gray);
            margin-bottom: 24px;
            line-height: 1.7;
        }
        
        .vision-goal-list {
            list-style: none;
        }
        
        .vision-goal-list li {
            position: relative;
            padding-left: 28px;
            margin-bottom: 12px;
            color: var(--text-gray);
            transition: color 0.3s ease;
        }
        
        .vision-goal-list li:before {
            content: '';
            position: absolute;
            left: 0;
            top: 12px;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--primary-blue);
            box-shadow: 0 0 10px var(--primary-blue);
        }
        
        .vision-goal-card:hover .vision-goal-list li {
            color: var(--text-light);
        }
        
        /* Enhanced Timeline */
        .vision-timeline {
            position: relative;
            max-width: 1000px;
            margin: 80px auto 0;
        }
        
        .vision-timeline:before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 4px;
            height: 100%;
            background: linear-gradient(to bottom, 
                var(--primary-blue), 
                var(--primary-cyan), 
                var(--accent-purple), 
                var(--accent-red)
            );
            border-radius: 2px;
            box-shadow: 0 0 20px rgba(78, 121, 255, 0.5);
        }
        
        .vision-timeline-item {
            position: relative;
            margin-bottom: 80px;
            opacity: 0;
            transform: translateX(-50px);
            transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .vision-timeline-item.animate {
            opacity: 1;
            transform: translateX(0);
        }
        
        .vision-timeline-item:nth-child(even) {
            transform: translateX(50px);
        }
        
        .vision-timeline-item:nth-child(even).animate {
            transform: translateX(0);
        }
        
        .vision-timeline-content {
            width: calc(50% - 60px);
            padding: 32px;
            background: linear-gradient(145deg, var(--dark-surface), var(--dark-card));
            border-radius: 20px;
            position: relative;
            border: 1px solid rgba(78, 121, 255, 0.2);
            backdrop-filter: blur(10px);
            transition: all 0.4s ease;
        }
        
        .vision-timeline-content:hover {
            transform: scale(1.02);
            box-shadow: 0 20px 60px rgba(78, 121, 255, 0.15);
        }
        
        .vision-timeline-item:nth-child(odd) .vision-timeline-content {
            float: left;
        }
        
        .vision-timeline-item:nth-child(even) .vision-timeline-content {
            float: right;
        }
        
        .vision-timeline-dot {
            position: absolute;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: var(--primary-blue);
            top: 40px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 2;
            box-shadow: 0 0 20px var(--primary-blue), 0 0 40px rgba(78, 121, 255, 0.3);
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { transform: translateX(-50%) scale(1); }
            50% { transform: translateX(-50%) scale(1.2); }
            100% { transform: translateX(-50%) scale(1); }
        }
        
        .vision-timeline-phase {
            display: inline-block;
            padding: 8px 16px;
            background: linear-gradient(135deg, var(--primary-blue), var(--primary-cyan));
            color: white;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 16px;
            box-shadow: 0 4px 16px rgba(78, 121, 255, 0.3);
        }
        
        .vision-timeline-title {
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 12px;
            color: var(--text-white);
        }
        
        .vision-timeline-description {
            color: var(--text-gray);
            line-height: 1.7;
        }
        
        /* Enhanced Impact Cards */
        .vision-impact-cards {
            display: flex;
            flex-wrap: wrap;
            gap: 32px;
            justify-content: center;
            margin-top: 80px;
        }
        
        .vision-impact-card {
            flex: 1 1 320px;
            max-width: 380px;
            background: linear-gradient(145deg, var(--dark-surface), var(--dark-card));
            border-radius: 24px;
            padding: 40px;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(78, 121, 255, 0.1);
            opacity: 0;
            transform: translateY(40px);
        }
        
        .vision-impact-card.animate {
            opacity: 1;
            transform: translateY(0);
        }
        
        .vision-impact-card::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: conic-gradient(from 0deg, transparent, rgba(78, 121, 255, 0.1), transparent);
            animation: rotate 10s linear infinite;
            opacity: 0;
            transition: opacity 0.5s ease;
        }
        
        .vision-impact-card:hover::after {
            opacity: 1;
        }
        
        @keyframes rotate {
            100% { transform: rotate(360deg); }
        }
        
        .vision-impact-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 80px rgba(78, 121, 255, 0.2);
        }
        
        /* Enhanced CTA */
        .vision-cta {
            text-align: center;
            padding: 120px 0;
            position: relative;
        }
        
        .vision-cta::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(78, 121, 255, 0.1), transparent);
            border-radius: 50%;
            animation: ctaGlow 6s ease-in-out infinite;
        }
        
        @keyframes ctaGlow {
            0%, 100% { transform: translate(-50%, -50%) scale(1); opacity: 0.5; }
            50% { transform: translate(-50%, -50%) scale(1.2); opacity: 0.8; }
        }
        
        .vision-cta-content {
            max-width: 700px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }
        
        /* Responsive Design */
        @media (max-width: 991px) {
            .vision-timeline:before {
                left: 30px;
            }
            
            .vision-timeline-content {
                width: calc(100% - 80px);
                float: right !important;
            }
            
            .vision-timeline-dot {
                left: 30px;
            }
        }
        
        @media (max-width: 768px) {
            .vision-hero {
                text-align: center;
                padding: 60px 0;
            }
            
            .vision-section {
                padding: 80px 0;
            }
            
            .vision-buttons {
                justify-content: center;
            }
            
            .vision-button {
                padding: 14px 32px;
                font-size: 1rem;
            }
        }
        
        /* Scroll animations */
        .fade-in-up {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .fade-in-up.animate {
            opacity: 1;
            transform: translateY(0);
        }
        
        /* Loading animation */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--dark-bg);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: opacity 0.5s ease;
        }
        
        .loading-overlay.hidden {
            opacity: 0;
            pointer-events: none;
        }
        
        .loader {
            width: 60px;
            height: 60px;
            border: 3px solid rgba(78, 121, 255, 0.1);
            border-top: 3px solid var(--primary-blue);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <?php include 'header.php'?>

    <!-- Loading Screen -->
    <div class="loading-overlay" id="loading">
        <div class="loader"></div>
    </div>
    
    <!-- Background Canvas -->
    <canvas id="background-canvas"></canvas>
    <div class="gradient-overlay"></div>
    
    <!-- Hero Section -->
    <section class="vision-hero">
        <div class="vision-container">
            <h1 class="vision-heading">
                <span class="vision-heading-normal">Our </span>
                <span class="vision-heading-gradient-blue">Vision</span>
                <span class="vision-heading-normal"> & </span>
                <span class="vision-heading-gradient-red">Mission</span>
            </h1>
            
            <p class="vision-description">
                At dev3 solutions, we're driven by a revolutionary vision to transform the digital landscape through cutting-edge technologies and innovative solutions. Our journey is defined by bold short-term goals and ambitious long-term aspirations that push the boundaries of what's possible.
            </p>
            
            <div class="vision-buttons">
                <a href="#short-term" class="vision-button vision-button-primary">Explore Goals</a>
                <a href="#long-term" class="vision-button vision-button-outline">Our Vision</a>
            </div>
        </div>
        
        <div class="vision-scroll">
            Discover More
        </div>
    </section>
    
    <!-- Short Term Goals Section -->
    <section id="short-term" class="vision-section">
        <div class="vision-container">
            <h2 class="vision-section-title fade-in-up">Our <span class="vision-heading-gradient-blue">Short-Term</span> Goals</h2>
            <p class="vision-section-subtitle fade-in-up">The stepping stones towards our vision, these are the immediate objectives that guide our current endeavors and shape our path to excellence.</p>
            
            <div class="vision-goals-grid">
                <div class="vision-goal-card fade-in-up">
                    <div class="vision-goal-icon">
                        <i class="fas fa-bullhorn"></i>
                    </div>
                    <h3 class="vision-goal-title">Building Our Brand</h3>
                    <p class="vision-goal-description">Establishing dev3 solutions as a recognized leader in digital innovation through strategic market positioning:</p>
                    <ul class="vision-goal-list">
                        <li>Comprehensive digital presence across all major platforms</li>
                        <li>Award-winning portfolio development with showcase projects</li>
                        <li>Strategic industry networking and premium partnerships</li>
                        <li>Thought leadership through cutting-edge content creation</li>
                        <li>Brand recognition in top-tier technology publications</li>
                    </ul>
                </div>
                
                <div class="vision-goal-card fade-in-up">
                    <div class="vision-goal-icon">
                        <i class="fas fa-vr-cardboard"></i>
                    </div>
                    <h3 class="vision-goal-title">AR/VR Innovation</h3>
                    <p class="vision-goal-description">Pioneering immersive experiences that redefine user interaction through advanced reality technologies:</p>
                    <ul class="vision-goal-list">
                        <li>Revolutionary AR applications for retail and education sectors</li>
                        <li>Enterprise VR training solutions with measurable ROI</li>
                        <li>Mixed reality experiences for events and entertainment</li>
                        <li>Accessible WebAR implementations for global reach</li>
                        <li>Spatial computing solutions for next-gen interfaces</li>
                    </ul>
                </div>
                
                <div class="vision-goal-card fade-in-up">
                    <div class="vision-goal-icon">
                        <i class="fas fa-robot"></i>
                    </div>
                    <h3 class="vision-goal-title">AI Agents & Automation</h3>
                    <p class="vision-goal-description">Developing intelligent solutions that transform business operations and enhance human capabilities:</p>
                    <ul class="vision-goal-list">
                        <li>Industry-specific AI assistants with deep learning capabilities</li>
                        <li>Advanced process automation systems for maximum efficiency</li>
                        <li>Predictive analytics with real-time data processing</li>
                        <li>Seamless AI integration with legacy business systems</li>
                        <li>Custom machine learning models for unique challenges</li>
                    </ul>
                </div>
                
                <div class="vision-goal-card fade-in-up">
                    <div class="vision-goal-icon">
                        <i class="fas fa-cloud"></i>
                    </div>
                    <h3 class="vision-goal-title">SaaS Product Development</h3>
                    <p class="vision-goal-description">Creating subscription-based software solutions that deliver continuous value and scalable growth:</p>
                    <ul class="vision-goal-list">
                        <li>Vertical-specific SaaS platforms with deep market penetration</li>
                        <li>Highly scalable cloud infrastructure with global reach</li>
                        <li>User-centric interface design with exceptional UX</li>
                        <li>Sustainable recurring revenue business models</li>
                        <li>API-first architecture for maximum extensibility</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Long Term Vision Section -->
    <section id="long-term" class="vision-section">
        <div class="vision-container">
            <h2 class="vision-section-title fade-in-up">Our <span class="vision-heading-gradient-blue">Long-Term</span> Vision</h2>
            <p class="vision-section-subtitle fade-in-up">Beyond the horizon lies our ultimate destination, the ambitious goals that inspire us to push boundaries and redefine what's possible in technology.</p>
            
            <div class="vision-timeline">
                <div class="vision-timeline-item fade-in-up">
                    <div class="vision-timeline-content">
                        <span class="vision-timeline-phase">Phase One</span>
                        <h3 class="vision-timeline-title">Regional Dominance</h3>
                        <p class="vision-timeline-description">Establishing commanding presence across major tech hubs in India, with state-of-the-art offices and a team of 200+ elite professionals delivering world-class solutions to Fortune 500 clients nationwide.</p>
                    </div>
                    <div class="vision-timeline-dot"></div>
                </div>
                
                <div class="vision-timeline-item fade-in-up">
                    <div class="vision-timeline-content">
                        <span class="vision-timeline-phase">Phase Two</span>
                        <h3 class="vision-timeline-title">Product Portfolio Empire</h3>
                        <p class="vision-timeline-description">Launching a comprehensive suite of 10+ proprietary SaaS products generating $50M+ ARR, establishing dev3 as a premier product company with market-leading solutions across multiple verticals.</p>
                    </div>
                    <div class="vision-timeline-dot"></div>
                </div>
                
                <div class="vision-timeline-item fade-in-up">
                    <div class="vision-timeline-content">
                        <span class="vision-timeline-phase">Phase Three</span>
                        <h3 class="vision-timeline-title">Global Technology Leader</h3>
                        <p class="vision-timeline-description">Expanding operations internationally with flagship offices in Silicon Valley, London, Tokyo, and Singapore, serving 1000+ global enterprise clients with cutting-edge technology solutions.</p>
                    </div>
                    <div class="vision-timeline-dot"></div>
                </div>
                
                <div class="vision-timeline-item fade-in-up">
                    <div class="vision-timeline-content">
                        <span class="vision-timeline-phase">Phase Four</span>
                        <h3 class="vision-timeline-title">Innovation Ecosystem</h3>
                        <p class="vision-timeline-description">Establishing world-class R&D facilities and innovation labs, creating 100+ patents, leading breakthrough research in AI, quantum computing, and emerging technologies while nurturing the next generation of tech pioneers.</p>
                    </div>
                    <div class="vision-timeline-dot"></div>
                </div>
                
                <div class="vision-timeline-item fade-in-up">
                    <div class="vision-timeline-content">
                        <span class="vision-timeline-phase">Phase Five</span>
                        <h3 class="vision-timeline-title">Public Technology Giant</h3>
                        <p class="vision-timeline-description">Achieving unicorn status and launching a successful IPO, creating unprecedented value for stakeholders while establishing dev3 as one of the world's most innovative and influential technology companies.</p>
                    </div>
                    <div class="vision-timeline-dot"></div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Impact Section -->
    <section class="vision-section">
        <div class="vision-container">
            <h2 class="vision-section-title fade-in-up">Our <span class="vision-heading-gradient-blue">Global</span> Impact</h2>
            <p class="vision-section-subtitle fade-in-up">Beyond business success, we are committed to creating transformative positive change that resonates across communities, industries, and generations.</p>
            
            <div class="vision-impact-cards">
                <div class="vision-impact-card fade-in-up">
                    <div class="vision-impact-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3 class="vision-impact-title">Employment Revolution</h3>
                    <p class="vision-impact-description">Creating 5,000+ high-quality employment opportunities globally, fostering an inclusive culture of innovation, continuous learning, and professional growth that sets new industry standards for workplace excellence.</p>
                </div>
                
                <div class="vision-impact-card fade-in-up">
                    <div class="vision-impact-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h3 class="vision-impact-title">Educational Transformation</h3>
                    <p class="vision-impact-description">Establishing comprehensive scholarship programs, funding 1000+ students annually, and creating educational partnerships with top universities to nurture the next generation of technology leaders from diverse backgrounds.</p>
                </div>
                
                <div class="vision-impact-card fade-in-up">
                    <div class="vision-impact-icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h3 class="vision-impact-title">Sustainable Future</h3>
                    <p class="vision-impact-description">Achieving carbon-negative operations by 2030, developing breakthrough green technologies, and leading the industry's transition to sustainable practices that protect our planet for future generations.</p>
                </div>
            </div>
        </div>
    </section>
    
    <!-- CTA Section -->
    <section class="vision-cta">
        <div class="vision-container">
            <div class="vision-cta-content">
                <h2 class="vision-cta-title fade-in-up">Join Us On This <span class="vision-heading-gradient-blue">Extraordinary Journey</span></h2>
                <p class="vision-cta-description fade-in-up">Whether as a visionary client, strategic partner, talented team member, or forward-thinking investor, be part of the dev3 revolution as we transform digital possibilities into reality and build a company that reshapes the future of technology.</p>
                <div class="fade-in-up">
                    <a href="#contact" class="vision-button vision-button-primary">Start Your Journey</a>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    
    <script>
        // Enhanced Three.js Background with Floating Geometry and Particles
        class BackgroundScene {
            constructor() {
                this.canvas = document.getElementById('background-canvas');
                this.scene = new THREE.Scene();
                this.camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 0.1, 1000);
                this.renderer = new THREE.WebGLRenderer({ canvas: this.canvas, alpha: true, antialias: true });
                this.mouse = { x: 0, y: 0 };
                this.time = 0;
                
                this.init();
                this.createParticles();
                this.createFloatingGeometry();
                this.setupEventListeners();
                this.animate();
            }
            
            init() {
                this.renderer.setSize(window.innerWidth, window.innerHeight);
                this.renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
                this.camera.position.z = 30;
            }
            
            createParticles() {
                // Main particle system
                const particleCount = 800;
                const geometry = new THREE.BufferGeometry();
                const positions = new Float32Array(particleCount * 3);
                const colors = new Float32Array(particleCount * 3);
                const sizes = new Float32Array(particleCount);
                const velocities = new Float32Array(particleCount * 3);
                
                const colorPalette = [
                    new THREE.Color(0x4e79ff), // Blue
                    new THREE.Color(0x33c4ff), // Cyan
                    new THREE.Color(0xff4060), // Red
                    new THREE.Color(0x8b5cf6), // Purple
                    new THREE.Color(0xffffff)  // White
                ];
                
                for (let i = 0; i < particleCount; i++) {
                    const i3 = i * 3;
                    
                    // Position
                    positions[i3] = (Math.random() - 0.5) * 100;
                    positions[i3 + 1] = (Math.random() - 0.5) * 100;
                    positions[i3 + 2] = (Math.random() - 0.5) * 60;
                    
                    // Velocity
                    velocities[i3] = (Math.random() - 0.5) * 0.02;
                    velocities[i3 + 1] = (Math.random() - 0.5) * 0.02;
                    velocities[i3 + 2] = (Math.random() - 0.5) * 0.02;
                    
                    // Color
                    const color = colorPalette[Math.floor(Math.random() * colorPalette.length)];
                    colors[i3] = color.r;
                    colors[i3 + 1] = color.g;
                    colors[i3 + 2] = color.b;
                    
                    // Size
                    sizes[i] = Math.random() * 2 + 0.5;
                }
                
                geometry.setAttribute('position', new THREE.BufferAttribute(positions, 3));
                geometry.setAttribute('color', new THREE.BufferAttribute(colors, 3));
                geometry.setAttribute('size', new THREE.BufferAttribute(sizes, 1));
                geometry.setAttribute('velocity', new THREE.BufferAttribute(velocities, 3));
                
                const material = new THREE.ShaderMaterial({
                    uniforms: {
                        time: { value: 0 },
                        pixelRatio: { value: window.devicePixelRatio }
                    },
                    vertexShader: `
                        attribute float size;
                        attribute vec3 color;
                        attribute vec3 velocity;
                        varying vec3 vColor;
                        varying float vAlpha;
                        uniform float time;
                        uniform float pixelRatio;
                        
                        void main() {
                            vColor = color;
                            
                            vec3 pos = position;
                            pos += velocity * time * 10.0;
                            
                            // Wrap around effect
                            pos.x = mod(pos.x + 50.0, 100.0) - 50.0;
                            pos.y = mod(pos.y + 50.0, 100.0) - 50.0;
                            pos.z = mod(pos.z + 30.0, 60.0) - 30.0;
                            
                            vec4 mvPosition = modelViewMatrix * vec4(pos, 1.0);
                            gl_Position = projectionMatrix * mvPosition;
                            
                            // Distance-based sizing
                            float distance = length(mvPosition.xyz);
                            gl_PointSize = size * pixelRatio * (300.0 / distance);
                            
                            // Pulsing effect
                            float pulse = sin(time * 2.0 + pos.x * 0.1 + pos.y * 0.1) * 0.5 + 0.5;
                            gl_PointSize *= (0.8 + 0.4 * pulse);
                            
                            // Alpha based on distance
                            vAlpha = 1.0 - (distance / 50.0);
                        }
                    `,
                    fragmentShader: `
                        varying vec3 vColor;
                        varying float vAlpha;
                        
                        void main() {
                            float distance = length(gl_PointCoord - vec2(0.5));
                            if (distance > 0.5) discard;
                            
                            float alpha = (1.0 - distance * 2.0) * vAlpha;
                            gl_FragColor = vec4(vColor, alpha * 0.8);
                        }
                    `,
                    transparent: true,
                    vertexColors: true,
                    blending: THREE.AdditiveBlending
                });
                
                this.particles = new THREE.Points(geometry, material);
                this.scene.add(this.particles);
            }
            
            createFloatingGeometry() {
                this.geometryGroup = new THREE.Group();
                
                // Create various geometric shapes
                const shapes = [
                    { geometry: new THREE.OctahedronGeometry(0.5), count: 8 },
                    { geometry: new THREE.TetrahedronGeometry(0.6), count: 6 },
                    { geometry: new THREE.IcosahedronGeometry(0.4), count: 10 }
                ];
                
                shapes.forEach(shape => {
                    for (let i = 0; i < shape.count; i++) {
                        const material = new THREE.MeshBasicMaterial({
                            color: new THREE.Color().setHSL(Math.random(), 0.7, 0.6),
                            wireframe: true,
                            transparent: true,
                            opacity: 0.3
                        });
                        
                        const mesh = new THREE.Mesh(shape.geometry, material);
                        
                        // Random position
                        mesh.position.set(
                            (Math.random() - 0.5) * 80,
                            (Math.random() - 0.5) * 80,
                            (Math.random() - 0.5) * 40
                        );
                        
                        // Random rotation speed
                        mesh.userData = {
                            rotationSpeed: {
                                x: (Math.random() - 0.5) * 0.02,
                                y: (Math.random() - 0.5) * 0.02,
                                z: (Math.random() - 0.5) * 0.02
                            },
                            floatSpeed: Math.random() * 0.02 + 0.01,
                            floatAmplitude: Math.random() * 2 + 1
                        };
                        
                        this.geometryGroup.add(mesh);
                    }
                });
                
                this.scene.add(this.geometryGroup);
            }
            
            setupEventListeners() {
                window.addEventListener('resize', () => this.onWindowResize());
                window.addEventListener('mousemove', (event) => this.onMouseMove(event));
                
                // Scroll-based camera movement
                window.addEventListener('scroll', () => {
                    const scrollPercent = window.pageYOffset / (document.documentElement.scrollHeight - window.innerHeight);
                    this.camera.position.y = scrollPercent * 10;
                    this.camera.rotation.x = scrollPercent * 0.2;
                });
            }
            
            onMouseMove(event) {
                this.mouse.x = (event.clientX / window.innerWidth) * 2 - 1;
                this.mouse.y = -(event.clientY / window.innerHeight) * 2 + 1;
            }
            
            onWindowResize() {
                this.camera.aspect = window.innerWidth / window.innerHeight;
                this.camera.updateProjectionMatrix();
                this.renderer.setSize(window.innerWidth, window.innerHeight);
            }
            
            animate() {
                this.time += 0.016;
                
                // Update particle system
                if (this.particles) {
                    this.particles.material.uniforms.time.value = this.time;
                    this.particles.rotation.y += 0.0005;
                }
                
                // Update floating geometry
                this.geometryGroup.children.forEach(mesh => {
                    mesh.rotation.x += mesh.userData.rotationSpeed.x;
                    mesh.rotation.y += mesh.userData.rotationSpeed.y;
                    mesh.rotation.z += mesh.userData.rotationSpeed.z;
                    
                    mesh.position.y += Math.sin(this.time * mesh.userData.floatSpeed) * 0.01;
                });
                
                // Mouse interaction
                const targetX = this.mouse.x * 0.001;
                const targetY = this.mouse.y * 0.001;
                
                this.camera.position.x += (targetX - this.camera.position.x) * 0.05;
                this.camera.position.y += (targetY - this.camera.position.y) * 0.05;
                
                this.renderer.render(this.scene, this.camera);
                requestAnimationFrame(() => this.animate());
            }
        }
        
        // Scroll animations
        function initScrollAnimations() {
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animate');
                    }
                });
            }, observerOptions);
            
            // Observe all animatable elements
            document.querySelectorAll('.fade-in-up, .vision-goal-card, .vision-timeline-item, .vision-impact-card, .vision-section-title, .vision-section-subtitle').forEach(el => {
                observer.observe(el);
            });
        }
        
        // Smooth scrolling for anchor links
        function initSmoothScrolling() {
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    const targetId = this.getAttribute('href');
                    if (targetId === '#') return;
                    
                    const targetElement = document.querySelector(targetId);
                    if (targetElement) {
                        window.scrollTo({
                            top: targetElement.offsetTop - 80,
                            behavior: 'smooth'
                        });
                    }
                });
            });
        }
        
        // Initialize everything when DOM is loaded
        document.addEventListener('DOMContentLoaded', function() {
            // Hide loading screen
            setTimeout(() => {
                document.getElementById('loading').classList.add('hidden');
            }, 1000);
            
            // Initialize background scene
            new BackgroundScene();
            
            // Initialize scroll animations
            initScrollAnimations();
            
            // Initialize smooth scrolling
            initSmoothScrolling();
            
            // Add stagger delay to goal cards
            document.querySelectorAll('.vision-goal-card').forEach((card, index) => {
                card.style.transitionDelay = `${index * 0.1}s`;
            });
            
            // Add stagger delay to timeline items
            document.querySelectorAll('.vision-timeline-item').forEach((item, index) => {
                item.style.transitionDelay = `${index * 0.2}s`;
            });
            
            // Add stagger delay to impact cards
            document.querySelectorAll('.vision-impact-card').forEach((card, index) => {
                card.style.transitionDelay = `${index * 0.15}s`;
            });
        });
    </script>
</body>
<?php include 'footer.php'?>
</html>