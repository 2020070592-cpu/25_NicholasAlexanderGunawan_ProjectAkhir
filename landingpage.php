<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>39 Music - Landing Page</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: #0d0d0d;
            color: white;
        }

        /* HERO SECTION */
        .hero {
            height: 100vh;
            background: url('jazz.jpg') center/cover no-repeat;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 20px;
            position: relative;
        }

        /* DARK OVERLAY */
        .hero::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.55);
            backdrop-filter: blur(1px);
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 700px;
        }

        h1 {
            font-size: 3.2rem;
            text-shadow: 3px 3px 7px rgba(0,0,0,0.9);
            font-weight: 700;
        }

        p {
            font-size: 1.2rem;
            margin-top: 10px;
            opacity: 0.9;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.8);
        }

        .btn-group {
            margin-top: 30px;
        }

        .btn {
            padding: 14px 28px;
            border-radius: 8px;
            background: #ff0066;
            color: white;
            font-size: 1rem;
            font-weight: 600;
            text-decoration: none;
            margin: 10px;
            display: inline-block;
            transition: 0.2s;
        }

        .btn:hover {
            background: #ff3380;
            transform: scale(1.05);
        }

        /* FEATURES */
        .features {
            padding: 80px 20px;
            text-align: center;
            background: #111;
        }

        .features h2 {
            font-size: 2.4rem;
            margin-bottom: 20px;
        }

        .feature-box {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 25px;
            margin-top: 40px;
        }

        .feature {
            width: 260px;
            padding: 25px;
            background: #1a1a1a;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(255,255,255,0.05);
        }

        .feature h3 {
            margin-bottom: 10px;
            font-size: 1.4rem;
        }

        /* FOOTER */
        footer {
            background: #0a0a0a;
            text-align: center;
            padding: 20px;
            font-size: 0.9rem;
            opacity: 0.7;
        }

    </style>
</head>
<body>

    <!-- HERO -->
    <section class="hero">
        <div class="hero-content">
            <h1>Welcome to 39 Music</h1>
            <p>Stream your favorite tracks, discover artists, and dive into a world crafted for music lovers.</p>

            <div class="btn-group">
                <a href="login.php" class="btn">Login</a>
            </div>
        </div>
    </section>

    <!-- FEATURES -->
    <section id="features" class="features">
        <h2>Why Choose 39 Music?</h2>

        <div class="feature-box">
            <div class="feature">
                <h3>🎧 Unlimited Songs</h3>
                <p>Access a massive library of tracks across all genres and moods.</p>
            </div>

            <div class="feature">
                <h3>⭐ Personalized</h3>
                <p>Get music recommendations based on your listening style.</p>
            </div>

            <div class="feature">
                <h3>📱 Cross-Platform</h3>
                <p>Listen anywhere — mobile, desktop, and web.</p>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>    
        © 2025 39 Music – All Rights Reserved
    </footer>

</body>
</html>
