<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Locations | Kape at Pahinga</title>
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://googleapis.com" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .wide-card {
            width: 100%;
            max-width: 780px;
            background: rgba(248, 244, 240, 0.82);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid rgba(255, 255, 255, 0.65);
            border-radius: 22px;
            padding: 2.5rem;
            box-shadow: 0 24px 50px rgba(0, 0, 0, 0.25);
        }

        .branch-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.25rem;
            margin-top: 1.5rem;
        }

        .branch-box {
            background: rgba(255, 255, 255, 0.85);
            border: 1px solid rgba(255, 255, 255, 0.95);
            border-radius: 14px;
            padding: 1.4rem;
        }

        .branch-badge {
            display: inline-block;
            background: #8B4E24;
            color: #fff;
            font-size: 0.72rem;
            font-weight: 600;
            padding: 0.2rem 0.6rem;
            border-radius: 50px;
            margin-bottom: 0.6rem;
        }

        .branch-box h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.25rem;
            color: #2A1B12;
            margin-bottom: 0.45rem;
        }

        .branch-box p {
            font-size: 0.85rem;
            color: #4A3B32;
            line-height: 1.55;
            margin-bottom: 0.35rem;
        }

        .top-nav a.active {
            text-decoration: underline;
            text-underline-offset: 6px;
        }
    </style>
</head>
<body>
    <nav class="top-nav">
        <a href="index.php">Sign In</a>
        <a href="locations.php" class="active">Locations</a>
        <a href="about.php">About Us</a>
    </nav>

    <main class="center-wrapper">
        <div class="wide-card">
            <div class="brand-header">
                <div class="cup-icon">📍</div>
                <h1>Visit Kape at Pahinga</h1>
                <p>Find your quiet corner for slow sips and peaceful breaks.</p>
            </div>

            <div class="branch-grid">
                <div class="branch-box">
                    <span class="branch-badge">Main Branch</span>
                    <h3>Cabanatuan City</h3>
                    <p><strong>Address:</strong> Maharlika Highway, Cabanatuan City, Nueva Ecija</p>
                    <p><strong>Hours:</strong> Mon – Sun, 7:00 AM – 10:00 PM</p>
                    <p><strong>Vibe:</strong> Cozy indoor seating, free Wi-Fi, and power outlets for studying or remote work.</p>
                </div>

                <div class="branch-box">
                    <span class="branch-badge">Garden Spot</span>
                    <h3>Kapitan Pepe Corner</h3>
                    <p><strong>Address:</strong> Kapitan Pepe Subdivision, Cabanatuan City</p>
                    <p><strong>Hours:</strong> Tue – Sun, 8:00 AM – 9:00 PM</p>
                    <p><strong>Vibe:</strong> Quiet neighborhood nook with outdoor greenery and slow-bar pour-overs.</p>
                </div>
            </div>
        </div>
    </main>

    <footer class="bottom-footer">&copy; 2026 Kape at Pahinga</footer>
</body>
</html>
