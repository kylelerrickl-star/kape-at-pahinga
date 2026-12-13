<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | Kape at Pahinga</title>
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://googleapis.com" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .about-card {
            width: 100%;
            max-width: 660px;
            background: rgba(248, 244, 240, 0.82);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid rgba(255, 255, 255, 0.65);
            border-radius: 22px;
            padding: 2.5rem;
            box-shadow: 0 24px 50px rgba(0, 0, 0, 0.25);
            text-align: center;
        }

        .story-text {
            font-size: 0.92rem;
            line-height: 1.75;
            color: #3D2E25;
            margin-bottom: 1.5rem;
        }

        .pillars {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .pillar-item {
            background: rgba(255, 255, 255, 0.85);
            border-radius: 12px;
            padding: 1rem;
        }

        .pillar-item h4 {
            color: #8B4E24;
            font-size: 0.9rem;
            margin-bottom: 0.3rem;
        }

        .pillar-item p {
            font-size: 0.78rem;
            color: #4A3B32;
            line-height: 1.45;
        }

        .top-nav a.active {
            text-decoration: underline;
            text-underline-offset: 6px;
        }

        @media (max-width: 600px) {
            .pillars { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <nav class="top-nav">
        <a href="index.php">Sign In</a>
        <a href="locations.php">Locations</a>
        <a href="about.php" class="active">About Us</a>
    </nav>

    <main class="center-wrapper">
        <div class="about-card">
            <div class="brand-header">
                <div class="cup-icon">☕</div>
                <h1>Our Story</h1>
                <p>Where good coffee meets unhurried rest.</p>
            </div>

            <p class="story-text">
                <strong>Kape at Pahinga</strong> was born from a simple idea: in the middle of busy days, deadlines, and noisy streets, everyone deserves a warm cup of locally sourced Philippine coffee and a peaceful space to breathe. Every cup is brewed with care—from bold Kapeng Barako to creamy Spanish Lattes—paired with freshly baked pastries.
            </p>

            <div class="pillars">
                <div class="pillar-item">
                    <h4>Local Beans</h4>
                    <p>Ethically sourced from Filipino coffee farmers.</p>
                </div>
                <div class="pillar-item">
                    <h4>Slow & Calm</h4>
                    <p>Designed for quiet study, reading, and rest.</p>
                </div>
                <div class="pillar-item">
                    <h4>Crafted Daily</h4>
                    <p>Fresh espresso pulls and warm pastries every morning.</p>
                </div>
            </div>
        </div>
    </main>

    <footer class="bottom-footer">&copy; 2026 Kape at Pahinga</footer>
</body>
</html>
