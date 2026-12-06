
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'SOUNDSPACE') | SOUNDSPACE</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --dark: #111111;
            --dark-light: #1b1b1b;
            --gold: #c6a45d;
            --cream: #f7f6f3;
            --muted: #999999;
            --white: #ffffff;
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
            background: var(--cream);
            color: var(--dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* TOP ANNOUNCEMENT BAR */

        .topbar {
            background: var(--dark);
            color: var(--gold);
            text-align: center;
            padding: 11px 15px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2px;
        }

        /* NAVIGATION */

        .navbar {
            background: var(--dark);
            color: white;
            padding: 22px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            border-top: 1px solid #292929;
        }

        .logo {
            font-size: 27px;
            font-weight: 800;
            letter-spacing: 2px;
            color: white;
        }

        .logo span {
            color: var(--gold);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 30px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .nav-links a {
            transition: color .3s;
        }

        .nav-links a:hover {
            color: var(--gold);
        }

        .nav-button {
            background: var(--gold);
            color: #111 !important;
            padding: 13px 21px;
            border-radius: 2px;
            font-weight: 800;
        }

        .nav-button:hover {
            background: white;
        }

        /* MAIN CONTENT */

        .container {
            width: 86%;
            max-width: 1400px;
            margin: auto;
            padding: 50px 0;
            flex: 1;
        }

        .page-heading {
            margin-bottom: 30px;
        }

        .page-heading h1 {
            font-family: 'Playfair Display', serif;
            font-size: 42px;
            margin-bottom: 12px;
        }

        .page-heading p {
            color: #777;
            line-height: 1.7;
        }

        /* BUTTONS */

        .btn {
            display: inline-block;
            border: none;
            cursor: pointer;
            padding: 12px 20px;
            border-radius: 2px;
            font-family: inherit;
            font-weight: 700;
            font-size: 12px;
            letter-spacing: .5px;
            transition: .3s;
        }

        .btn-gold {
            background: var(--gold);
            color: #111;
        }

        .btn-dark {
            background: var(--dark);
            color: white;
        }

        .btn-danger {
            background: #a83232;
            color: white;
        }

        .btn:hover {
            opacity: .85;
            transform: translateY(-1px);
        }

        /* ALERTS */

        .alert {
            padding: 15px 18px;
            border-radius: 3px;
            margin-bottom: 22px;
        }

        .alert-success {
            background: #d9f2df;
            color: #17652c;
        }

        .alert-error {
            background: #ffe0e0;
            color: #8a2020;
        }

        /* PAGINATION ARROW FIX */

        nav[role="navigation"] svg {
            width: 16px !important;
            height: 16px !important;
            max-width: 16px !important;
            max-height: 16px !important;
            display: inline-block !important;
        }

        nav[role="navigation"] a,
        nav[role="navigation"] span {
            vertical-align: middle;
        }

        nav[role="navigation"] {
            overflow: hidden;
        }

        /* FOOTER */

        .footer {
            background: var(--dark);
            color: white;
            padding: 42px 7% 25px;
            text-align: center;
            margin-top: auto;
        }

        .footer-logo {
            font-size: 24px;
            font-weight: 800;
            letter-spacing: 2px;
            margin-bottom: 12px;
        }

        .footer-logo span {
            color: var(--gold);
        }

        .footer-tagline {
            color: #bbbbbb;
            font-size: 12px;
            margin-bottom: 25px;
        }

        .footer-divider {
            border: none;
            border-top: 1px solid #333;
            max-width: 1100px;
            margin: 0 auto 20px;
        }

        .copyright {
            color: #888;
            font-size: 11px;
            letter-spacing: .5px;
        }

        /* RESPONSIVE */

        @media(max-width: 700px) {
            .navbar {
                padding: 20px 5%;
                flex-direction: column;
            }

            .logo {
                font-size: 23px;
            }

            .nav-links {
                gap: 17px;
                flex-wrap: wrap;
                justify-content: center;
            }

            .nav-links a {
                font-size: 10px;
            }

            .container {
                width: 92%;
                padding: 35px 0;
            }

            .page-heading h1 {
                font-size: 32px;
            }

            .footer {
                padding: 35px 5% 22px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <!-- ANNOUNCEMENT -->
    <div class="topbar">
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

            <a href="{{ route('products.create') }}" class="nav-button">
                + ADD PRODUCT
            </a>

        </div>

    </nav>

    <!-- MAIN CONTENT -->
    <main class="container">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <strong>Please check the following:</strong>

                <ul style="margin: 8px 0 0 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')

    </main>

    <!-- FOOTER -->
    <footer class="footer">

        <div class="footer-logo">
            SOUND<span>SPACE</span>
        </div>

        <p class="footer-tagline">
            Feel the Music. Find Your Sound.
        </p>

        <hr class="footer-divider">

        <div class="copyright">
            © {{ date('Y') }} SOUNDSPACE. All Rights Reserved.
        </div>

    </footer>

    @stack('scripts')

</body>
</html>
