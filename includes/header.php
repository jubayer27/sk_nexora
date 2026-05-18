<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkNexora | Global Holding Group</title>
    <!-- Link to your global CSS -->
    <link rel="stylesheet" href="/assets/css/main.css">

    <!-- Embedded Core Navigation Styles to ensure cross-folder consistency -->
    <style>
        :root {
            --nav-bg: rgba(15, 23, 42, 0.95);
            /* Deep Navy matching home/about */
            --nav-accent: #2563eb;
            /* Corporate Blue */
            --nav-text: #e2e8f0;
            --nav-dropdown-bg: #1e293b;
            /* Slate Gray for dropdown items */
        }

        header {
            background: var(--nav-bg);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            position: sticky;
            top: 0;
            z-index: 9999;
            /* Keeps nav above all page content */
            padding: 1rem 5%;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1400px;
            margin: 0 auto;
        }

        .logo a {
            color: #fff;
            font-size: 1.8rem;
            font-weight: 800;
            letter-spacing: 1px;
            text-decoration: none;
        }

        .logo a span {
            color: var(--nav-accent);
        }

        .nav-links {
            list-style: none;
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        .nav-links li {
            position: relative;
            /* Crucial for positioning the dropdown */
        }

        .nav-links li a {
            color: var(--nav-text);
            font-size: 0.95rem;
            font-weight: 500;
            text-decoration: none;
            transition: color 0.3s ease;
            display: block;
            padding: 0.5rem 0;
        }

        .nav-links li a:hover {
            color: var(--nav-accent);
        }

        /* --- PURE CSS DROPDOWN SYSTEM --- */
        .dropdown-menu {
            position: absolute;
            top: 100%;
            left: 50%;
            transform: translateX(-50%) translateY(10px);
            background-color: var(--nav-dropdown-bg);
            min-width: 260px;
            list-style: none;
            border-radius: 6px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.3), 0 4px 6px -2px rgba(0, 0, 0, 0.2);
            padding: 0.5rem 0;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, transform 0.3s ease, visibility 0.3s;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        /* Show Dropdown on Hover */
        .dropdown:hover .dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateX(-50%) translateY(0);
        }

        .dropdown-menu li {
            width: 100%;
        }

        .dropdown-menu li a {
            padding: 0.75rem 1.5rem;
            color: #cbd5e1;
            font-size: 0.9rem;
            transition: background 0.2s ease, color 0.2s ease;
        }

        .dropdown-menu li a:hover {
            background-color: var(--nav-accent);
            color: #fff;
        }

        /* Special Treatment for Call to Action button */
        .btn-nav {
            background: var(--nav-accent);
            padding: 0.6rem 1.5rem !important;
            border-radius: 4px;
            color: #fff !important;
        }

        .btn-nav:hover {
            background: #1d4ed8 !important;
        }

        /* Responsive Breakpoint */
        @media (max-width: 900px) {
            .dropdown-menu {
                position: static;
                transform: none;
                opacity: 1;
                visibility: visible;
                background: rgba(0, 0, 0, 0.2);
                box-shadow: none;
                padding-left: 1rem;
            }

            .dropdown:hover .dropdown-menu {
                transform: none;
            }
        }
    </style>
</head>

<body>

    <header>
        <nav class="navbar">
            <div class="logo">
                <a href="/index.php">Sk<span>Nexora</span></a>
            </div>
            <ul class="nav-links">
                <li><a href="/index.php">Home</a></li>
                <li><a href="/about.php">About Group</a></li>

                <!-- Subsidiaries Dropdown -->
                <li class="dropdown">
                    <a href="#">Our Businesses ▾</a>
                    <ul class="dropdown-menu">
                        <li><a href="/export-import/index.php">Export & Import</a></li>
                        <li><a href="/garments/index.php">Garments Supply</a></li>
                        <li><a href="/voyes-global/index.php">Voyes Global (Study Malaysia)</a></li>
                        <li><a href="/car-wash/index.php">Car Wash Outlets</a></li>
                    </ul>
                </li>

                <li><a href="/contact.php" class="btn-nav">Contact Us</a></li>
            </ul>
        </nav>
    </header>