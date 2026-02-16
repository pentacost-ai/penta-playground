<?php

//echo phpinfo();

//require_once __DIR__ . '/../vendor/autoload';

// Front controller - captures the request, boots the container, loads routes, sends the response


?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Home</title>
    <link rel="apple-touch-icon" sizes="180x180" href="assets/images/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="assets/images/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/images/favicon/favicon-16x16.png">
    <link rel="manifest" href="assets/images/favicon/site.webmanifest">
    <link rel="stylesheet" href="assets/css/styles.css">
    <style>
        /* Pentecost AI Color Scheme */
        /* Base Colors */
        :root {
            --color-bg: #000000;
            --color-text: #ffffff;
            --color-text-muted: #6B7280; /* Gray for subtle emphasis */
            --color-nav-active-bg: #374151; /* Dark gray for active nav background */

            /* Gradient colors for buttons */
            --color-gradient-start: #3B3CE6; /* Bright blue */
            --color-gradient-end: #1E40AF; /* Dark blue / purple */
        }

        /* Body and background */
        body {
            background-color: var(--color-bg);
            color: var(--color-text);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            line-height: 1.6;
            font-size: 16px;
        }

        /* Responsive typography */
        @media (min-width: 640px) {
            body {
                font-size: 18px;
            }
        }

        @media (min-width: 1024px) {
            body {
                font-size: 20px;
            }
        }

        /* Headings */
        h1, h2, h3, h4, h5, h6 {
            color: var(--color-text);
            margin-top: 0;
            margin-bottom: 0.5rem;
            line-height: 1.2;
        }

        h1 {
            font-size: 2rem;
        }

        @media (min-width: 640px) {
            h1 {
                font-size: 2.5rem;
            }
        }

        @media (min-width: 1024px) {
            h1 {
                font-size: 3rem;
            }
        }

        /* Accent text (like "Ethics") */
        .text-accent {
            color: var(--color-text-muted);
        }

        /* Navigation */
        nav {
            background-color: var(--color-bg);
            padding: 1rem 2rem;
            display: flex;
            justify-content: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        nav a {
            color: var(--color-text);
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            transition: background-color 0.3s ease;
            font-weight: 600;
        }

        nav a.active,
        nav a:hover {
            background-color: var(--color-nav-active-bg);
        }

        /* Button with gradient */
        .btn-gradient {
            background: linear-gradient(90deg, var(--color-gradient-start), var(--color-gradient-end));
            color: var(--color-text);
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 9999px; /* pill shape */
            cursor: pointer;
            font-weight: 600;
            transition: filter 0.3s ease;
            display: inline-block;
            text-align: center;
            font-size: 1rem;
        }

        .btn-gradient:hover {
            filter: brightness(110%);
        }

        /* Utility classes */
        .text-center {
            text-align: center;
        }

        .mb-4 {
            margin-bottom: 1rem;
        }

        .mb-6 {
            margin-bottom: 1.5rem;
        }

        .mt-6 {
            margin-top: 1.5rem;
        }

        /* Responsive layout with flexbox */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        .hero {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 60vh;
            text-align: center;
            padding: 2rem 1rem;
        }

        /* Responsive image */
        .hero img {
            max-width: 100%;
            height: auto;
            border-radius: 12px;
            margin-top: 2rem;
            box-shadow: 0 4px 15px rgba(59, 60, 230, 0.4);
        }

        /* Content grid */
        .content-grid {
            display: flex;
            flex-direction: column;
            gap: 2rem;
            padding: 2rem 1rem;
        }

        @media (min-width: 768px) {
            .content-grid {
                flex-direction: row;
            }
        }

        .content-box {
            background-color: #111827; /* dark gray */
            padding: 1.5rem;
            border-radius: 8px;
            flex: 1;
        }

    </style>
</head>
<body>
<nav>
    <a href="#" class="active">Home</a>
    <a href="#" class="active">About</a>
    <a href="#" class="active">Services</a>
    <a href="#" class="active">Resources</a>
    <a href="#" class="active">Blog</a>
    <a href="#" class="active">Contact</a>
</nav>
<header class="hero container">
    <h1 class="mb-4">Welcome to Pentecost AI</h1>
    <p class="text-accent mb-6">Empowering ethical AI with cutting-edge technology.</p>
    <button class="btn-gradient">Get Started</button>
    <img src="https://via.placeholder.com/600x300/3B3CE6/ffffff?text=AI+Visual" alt="AI Visual"/>
</header>

<!--Section-->
<section class="content-grid container">
    <div class="content-box">
        <h2>Our Mission</h2>
        <p>To create AI solutions that respect human values and promote transparency.</p>
    </div>
    <div class="content-box">
        <h2>Features</h2>
        <ul>
            <li>Ethical AI frameworks</li>
            <li>Advanced machine learning</li>
            <li>Robust data privacy</li>
        </ul>
    </div>
    <div class="content-box">
        <h2>Contact Us</h2>
        <p>Reach out to learn more about our projects and collaborations.</p>
    </div>
</section>
<footer>

</footer>
<script src="assets/js/script.js"></script>
</body>
</html>
