
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SOUNDSPACE | Feel the Music. Find Your Sound.</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --cream: #FFF9E9;
            --honey: #E9C85B;
            --charcoal: #292820;
            --pale-yellow: #F8E7A1;
            --white: #FFFFFF;
            --taupe: #77736B;
            --deep-honey: #B18A26;
            --border: #E9DFC8;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            color: var(--charcoal);
            background: var(--cream);
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* ANNOUNCEMENT */

        .announcement {
            background: var(--charcoal);
            color: var(--honey);
            text-align: center;
            padding: 12px 15px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        /* NAVIGATION */

        .navbar {
            min-height: 82px;
            padding: 0 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: var(--cream);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo {
            font-size: 27px;
            font-weight: 800;
            letter-spacing: 2px;
            color: var(--charcoal);
        }

        .logo span {
            color: var(--deep-honey);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 35px;
        }

        .nav-links a {
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1px;
            transition: 0.3s;
        }

        .nav-links a:hover {
            color: var(--deep-honey);
        }

        .nav-button {
            background: var(--charcoal);
            color: var(--cream) !important;
            padding: 14px 23px;
            transition: 0.3s;
        }

        .nav-button:hover {
            background: var(--honey);
            color: var(--charcoal) !important;
        }

        /* HERO */

        .hero {
            min-height: 650px;
            display: flex;
            align-items: center;
            padding: 90px 9%;
            color: var(--white);
            background:
                linear-gradient(90deg, rgba(25, 24, 19, .88), rgba(25, 24, 19, .30)),
                url('https://images.unsplash.com/photo-1510915361894-db8b60106cb1?auto=format&fit=crop&w=2000&q=90');
            background-position: center;
            background-size: cover;
        }

        .hero-content {
            max-width: 680px;
        }

        .eyebrow {
            color: var(--honey);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 4px;
            margin-bottom: 25px;
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(45px, 6vw, 78px);
            line-height: 1.08;
            margin-bottom: 25px;
        }

        .hero h1 span {
            color: var(--honey);
        }

        .hero p {
            color: #F0EBDD;
            font-size: 15px;
            line-height: 1.9;
            max-width: 550px;
            margin-bottom: 35px;
        }

        .hero-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }

        .btn {
            display: inline-block;
            padding: 16px 27px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.5px;
            transition: 0.3s;
        }

        .btn-gold {
            background: var(--honey);
            color: var(--charcoal);
        }

        .btn-gold:hover {
            background: var(--cream);
            transform: translateY(-3px);
        }

        .btn-outline {
            border: 1px solid var(--cream);
            color: var(--cream);
        }

        .btn-outline:hover {
            background: var(--cream);
            color: var(--charcoal);
        }

        /* GENERAL SECTION */

        .section {
            padding: 95px 8%;
        }

        .section-heading {
            text-align: center;
            margin-bottom: 55px;
        }

        .section-heading small {
            color: var(--deep-honey);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 3px;
        }

        .section-heading h2 {
            font-family: 'Playfair Display', serif;
            font-size: 43px;
            margin: 14px 0;
            color: var(--charcoal);
        }

        .section-heading p {
            color: var(--taupe);
            font-size: 14px;
        }

        /* CATEGORY CARDS */

        .categories {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .category-card {
            position: relative;
            height: 420px;
            overflow: hidden;
            background: var(--pale-yellow);
            border-radius: 5px;
        }

        .category-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.5s;
        }

        .category-card:hover img {
            transform: scale(1.08);
        }

        .category-overlay {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 30px;
            color: var(--white);
            background: linear-gradient(transparent, rgba(25, 24, 19, .88));
        }

        .category-overlay h3 {
            font-family: 'Playfair Display', serif;
            font-size: 31px;
            margin-bottom: 12px;
        }

        .category-overlay a {
            color: var(--honey);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .category-overlay a:hover {
            color: var(--white);
        }

        /* COLLECTION */

        .collection {
            background: var(--pale-yellow);
        }

        .collection-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .collection-card {
            background: var(--white);
            padding-bottom: 28px;
            border: 1px solid var(--border);
            border-radius: 5px;
            overflow: hidden;
            transition: 0.3s;
        }

        .collection-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 12px 30px rgba(41, 40, 32, .10);
        }

        .collection-card img {
            width: 100%;
            height: 240px;
            object-fit: cover;
        }

        .collection-card-content {
            padding: 25px;
        }

        .collection-card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 23px;
            margin-bottom: 12px;
            color: var(--charcoal);
        }

        .collection-card p {
            color: var(--taupe);
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 20px;
        }

        .collection-card a {
            color: var(--deep-honey);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
        }

        .collection-card a:hover {
            color: var(--charcoal);
        }

        /* ABOUT SECTION */

        .about {
            background: var(--charcoal);
            color: var(--cream);
            text-align: center;
            padding: 105px 10%;
        }

        .about small {
            color: var(--honey);
            font-weight: 800;
            font-size: 11px;
            letter-spacing: 3px;
        }

        .about h2 {
            font-family: 'Playfair Display', serif;
            font-size: 48px;
            margin: 20px 0;
            color: var(--cream);
        }

        .about .creator-intro {
            color: #D6D0C1;
            font-size: 14px;
            margin: 0 auto 8px;
            line-height: 1.8;
        }

        .about .creator-name {
            display: block;
            color: var(--honey);
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-weight: 600;
            letter-spacing: 1px;
            margin: 5px auto 25px;
        }

        .about .description {
            color: #D6D0C1;
            max-width: 720px;
            margin: 0 auto 32px;
            line-height: 1.9;
            font-size: 14px;
        }

        /* FOOTER */

        footer {
            background: #211F19;
            color: var(--cream);
            padding: 55px 8% 25px;
            text-align: center;
        }

        .footer-logo {
            font-size: 26px;
            font-weight: 800;
            letter-spacing: 2px;
            margin-bottom: 12px;
        }

        .footer-logo span {
            color: var(--honey);
        }

        footer p {
            color: #D6D0C1;
            font-size: 12px;
            margin-bottom: 22px;
        }

        .copyright {
            border-top: 1px solid #484438;
            padding-top: 22px;
            margin-top: 25px;
            color: #B7B0A1;
            font-size: 11px;
        }

        /* MOBILE RESPONSIVE */

        @media (max-width: 900px) {
            .navbar {
                padding: 20px 5%;
                height: auto;
                flex-direction: column;
                gap: 20px;
            }

            .nav-links {
                gap: 17px;
                flex-wrap: wrap;
                justify-content: center;
            }

            .categories,
            .collection-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .announcement {
                font-size: 9px;
                letter-spacing: 1px;
            }

            .logo {
                font-size: 24px;
            }

            .nav-links {
                gap: 13px;
            }

            .nav-links a {
                font-size: 9px;
            }

            .nav-button {
                padding: 11px 14px;
            }

            .hero {
                min-height: 570px;
                padding: 70px 7%;
            }

            .hero h1 {
                font-size: 45px;
            }

            .hero p {
                font-size: 13px;
            }

            .section {
                padding: 70px 6%;
            }

            .section-heading h2 {
                font-size: 34px;
            }

            .categories,
            .collection-grid {
                grid-template-columns: 1fr;
            }

            .category-card {
                height: 350px;
            }

            .about {
                padding: 80px 7%;
            }

            .about h2 {
                font-size: 37px;
            }

            .about .creator-name {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

    <!-- ANNOUNCEMENT -->
    <div class="announcement">
        FIND YOUR SOUND — EXPLORE THE WORLD OF MUSIC
    </div>

    <!-- NAVIGATION -->
    <nav class="navbar">

        <a href="{{ route('home') }}" class="logo">
            SOUND<span>SPACE</span>
        </a>

        <div class="nav-links">
            <a href="{{ route('home') }}">HOME</a>
            <a href="{{ route('products.index') }}">SHOP</a>
            <a href="#categories">CATEGORIES</a>
            <a href="#about">ABOUT</a>
            <a href="{{ route('products.index') }}" class="nav-button">
                EXPLORE STORE
            </a>
        </div>

    </nav>

    <!-- HERO SECTION -->
    <section class="hero">

        <div class="hero-content">

            <div class="eyebrow">WELCOME TO SOUNDSPACE</div>

            <h1>
                YOUR MUSIC.<br>
                YOUR SOUND.<br>
                <span>YOUR SPACE.</span>
            </h1>

            <p>
                Discover quality musical instruments made for every musician.
                Whether you're just starting your journey or performing on stage,
                find the perfect instrument to express your sound.
            </p>

            <div class="hero-buttons">
                <a href="{{ route('products.index') }}" class="btn btn-gold">
                    SHOP INSTRUMENTS →
                </a>

                <a href="#categories" class="btn btn-outline">
                    EXPLORE CATEGORIES
                </a>
            </div>

        </div>

    </section>

    <!-- CATEGORIES -->
    <section class="section" id="categories">

        <div class="section-heading">
            <small>EXPLORE OUR COLLECTION</small>
            <h2>Find Your Instrument</h2>
            <p>Everything you need to create the music you love.</p>
        </div>

        <div class="categories">

            <div class="category-card">
                <img src="https://images.unsplash.com/photo-1510915361894-db8b60106cb1?auto=format&fit=crop&w=900&q=85" alt="Guitar">

                <div class="category-overlay">
                    <h3>Guitars</h3>
                    <a href="{{ route('products.index') }}">DISCOVER COLLECTION →</a>
                </div>
            </div>

            <div class="category-card">
                <img src="https://images.unsplash.com/photo-1520523839897-bd0b52f945a0?auto=format&fit=crop&w=900&q=85" alt="Piano">

                <div class="category-overlay">
                    <h3>Keyboards</h3>
                    <a href="{{ route('products.index') }}">DISCOVER COLLECTION →</a>
                </div>
            </div>

            <div class="category-card">
                <img src="https://images.unsplash.com/photo-1519892300165-cb5542fb47c7?auto=format&fit=crop&w=900&q=85" alt="Drums">

                <div class="category-overlay">
                    <h3>Drums</h3>
                    <a href="{{ route('products.index') }}">DISCOVER COLLECTION →</a>
                </div>
            </div>

        </div>

    </section>

    <!-- FEATURED COLLECTION -->
    <section class="section collection">

        <div class="section-heading">
            <small>MADE FOR MUSIC LOVERS</small>
            <h2>Explore the Sound</h2>
            <p>Find the right instrument for your next great performance.</p>
        </div>

        <div class="collection-grid">

            <div class="collection-card">
                <img src="https://images.unsplash.com/photo-1550291652-6ea9114a47b1?auto=format&fit=crop&w=900&q=85" alt="Electric guitar">

                <div class="collection-card-content">
                    <h3>Guitar Collection</h3>
                    <p>
                        Discover instruments for powerful riffs, melodies,
                        and unforgettable performances.
                    </p>
                    <a href="{{ route('products.index') }}">SHOP GUITARS →</a>
                </div>
            </div>

            <div class="collection-card">
                <img src="https://images.unsplash.com/photo-1524368535928-5b5e00ddc76b?auto=format&fit=crop&w=900&q=85" alt="Music performance">

                <div class="collection-card-content">
                    <h3>Stage Essentials</h3>
                    <p>
                        Explore musical equipment and accessories
                        for your creative setup.
                    </p>
                    <a href="{{ route('products.index') }}">EXPLORE ITEMS →</a>
                </div>
            </div>

            <div class="collection-card">
                <img src="https://images.unsplash.com/photo-1461360228754-6e81c478b882?auto=format&fit=crop&w=900&q=85" alt="Music equipment">

                <div class="collection-card-content">
                    <h3>Music Equipment</h3>
                    <p>
                        Build your music space with instruments
                        and essential gear.
                    </p>
                    <a href="{{ route('products.index') }}">VIEW COLLECTION →</a>
                </div>
            </div>

        </div>

    </section>

    <!-- ABOUT SECTION -->
    <section class="about" id="about">

        <small>THE SOUNDSPACE EXPERIENCE</small>

        <h2>Let Your Music Speak.</h2>

        <p class="creator-intro">
            Created with passion by
        </p>

        <span class="creator-name">
            Samantha Shane Isagon
        </span>

        <p class="description">
            Music is more than just sound. It's passion, creativity,
            and self-expression. At SOUNDSPACE, we help you discover
            the instruments that bring your musical ideas to life.
        </p>

        <a href="{{ route('products.index') }}" class="btn btn-gold">
            START EXPLORING →
        </a>

    </section>

    <!-- FOOTER -->
    <footer>

        <div class="footer-logo">
            SOUND<span>SPACE</span>
        </div>

        <p>Feel the Music. Find Your Sound.</p>

        <div class="copyright">
            © 2026 SOUNDSPACE. All Rights Reserved.
        </div>

    </footer>

</body>
</html>
