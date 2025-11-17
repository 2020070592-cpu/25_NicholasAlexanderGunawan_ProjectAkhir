<?php
// index.php - Homepage
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>39 Music</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f4f4;
        }
        header {
            background: #333;
            color: #fff;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo {
            font-size: 22px;
            font-weight: bold;
        }
        .nav-buttons a {
            color: #fff;
            text-decoration: none;
            margin-left: 15px;
            padding: 8px 15px;
            background: #555;
            border-radius: 4px;
            transition: 0.2s;
        }
        .nav-buttons a:hover {
            background: #777;
        }
        .hero {
            text-align: center;
            padding: 100px 20px;
            background: #fff;
        }
        .hero h1 {
            font-size: 42px;
            margin-bottom: 10px;
        }
        .hero p {
            font-size: 18px;
            color: #555;
            max-width: 600px;
            margin: auto;
        }
        .content-section {
            padding: 40px 20px;
            max-width: 900px;
            margin: auto;
        }
        .carousel-caption {
            top: 50%;
            transform: translateY(-50%);
            bottom: auto;
            text-align: center;
            text-shadow:
            2px 2px 4px rgba(0,0,0,0.9),
            -2px 2px 4px rgba(0,0,0,0.9),
            2px -2px 4px rgba(0,0,0,0.9),
            -2px -2px 4px rgba(0,0,0,0.9);
        }
        .playlist-btn {
            display: inline-block;
            padding: 12px 25px;
            background: #ff0066;
            color: white;
            font-weight: bold;
            text-decoration: none;
            border-radius: 8px;
            transition: 0.2s;
            display: block;
            width: fit-content;
            margin: 0 auto;
        }

        .playlist-btn:hover {
            background: #ff3380;
        }
        footer {
            background: #0a0a0a;
            text-align: center;
            padding: 20px;
            font-size: 0.9rem;
            opacity: 1.0;
        }

        .about-us {
            background: #111;              /* dark music theme */
            color: #eee;
            padding: 60px 20px;
            margin-top: 60px;
        }

        .about-container {
            max-width: 900px;
            margin: auto;
            text-align: center;
        }

        .about-us h2 {
            font-size: 34px;
            margin-bottom: 20px;
            font-weight: 700;
            color: #ffffffff; /* accent color */
        }

        .about-us p {
            font-size: 18px;
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .about-us .credit {
            margin-top: 30px;
            font-style: italic;
            opacity: 0.7;
        }

        .about-us {
            animation: fadeIn 1.2s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

    </style>
</head>
<body>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <header>
        <div class="logo">39 Music</div>
        <div class="nav-buttons">
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        </div>
    </header>
    <section class="hero">
        <h1>Welcome to 39 Music</h1>
        <p>Your hub for discovering tracks, artists, playlists, and everything about music. Dive into the world of sound.</p>
    </section>

    
        

    <div id="carouselExampleCaptions" class="carousel slide">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
    </div>
    <div class="carousel-inner">
        <div class="carousel-item active">
        <img src="jazz.jpg" class="d-block w-100" alt="...">
        <div class="carousel-caption d-none d-md-block">
            <h1>Welcome to 39 Music</h1>
            <p>Your hub for discovering tracks, artists, playlists, and everything about music. Dive into the world of sound.</p>
        </div>
        </div>
        <div class="carousel-item">
        <img src="rave.jpg" class="d-block w-100" alt="...">
        <div class="carousel-caption d-none d-md-block">
            <h1>Explore Diffrerent Genres</h1>
            <p>Know your own taste of music</p>
        </div>
        </div>
        <div class="carousel-item">
        <img src="guitar.jpg" class="d-block w-100" alt="...">
        <div class="carousel-caption d-none d-md-block">
            <h1>Listen to Unique Sounds</h1>
        </div>
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
    </div>





    <section class="content-section">
        <h2>Featured Playlists</h2>
        <p>Enjoy curated playlists from various genres. Whether you're into pop, jazz, EDM, or indie—39 Music has something for you.</p>

        <h2>Latest Releases</h2>
        <p>Stay up to date with the newest music drops from your favorite artists worldwide.</p>

        <h2>About 39</h2>
        <p>39 Music is a simple but stylish platform built for music lovers. Expand it with audio players, artist pages, and more dynamic features.</p>
    </section>

    <a href="playlist.php" class="playlist-btn">Go to Playlist</a>


    <!-- ABOUT US SECTION -->
    <section class="about-us" id="about">
        <div class="about-container">
            <h2>About 39 Music</h2>
            <p>
                39 Music is a next-generation music platform built for listeners, creators, 
                and dreamers. Our mission is to make discovering music easier, faster, 
                and more personal than ever before. Whether you're into jazz, EDM, indie, 
                or timeless classics, 39 Music connects you to tracks that match your vibe.
            </p>

            <p>
                This website is an ongoing project designed to explore full-stack development,  
                user-driven playlists, and a personalized music experience. 
                We hope you enjoy exploring, creating playlists, and discovering new artists.
            </p>
        </div>
    </section>


    <footer>    
        © 2025 39 Music – All Rights Reserved
    </footer>
</body>
</html>
