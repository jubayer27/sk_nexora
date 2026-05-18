<?php
// SkNexora Group - Corporate About Us Page
$currentYear = date('Y');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About SkNexora | Global Holding Group</title>
    <style>
        /* --- GLOBAL VARIABLES & RESET (Matching Homepage) --- */
        :root {
            --primary: #0f172a;
            --accent: #2563eb;
            --accent-hover: #1d4ed8;
            --light: #f8fafc;
            --gray: #64748b;
            --dark: #020617;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', -apple-system, sans-serif;
        }

        body {
            background-color: var(--light);
            color: var(--dark);
            line-height: 1.6;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* --- NAVIGATION --- */
        header {
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(10px);
            position: sticky;
            top: 0;
            z-index: 100;
            padding: 1rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            color: #fff;
            font-size: 1.8rem;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .logo span {
            color: var(--accent);
        }

        .nav-links {
            list-style: none;
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        .nav-links li a {
            color: #e2e8f0;
            font-size: 0.95rem;
            font-weight: 500;
            transition: color 0.3s;
        }

        .nav-links li a:hover {
            color: var(--accent);
        }

        .btn-nav {
            background: var(--accent);
            padding: 0.6rem 1.5rem;
            border-radius: 4px;
            color: #fff !important;
        }

        /* --- PAGE HEADER --- */
        .page-header {
            height: 40vh;
            background: linear-gradient(rgba(2, 6, 23, 0.8), rgba(2, 6, 23, 0.9)), url('https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=2069&auto=format&fit=crop') center/cover;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: #fff;
            padding: 0 5%;
        }

        .page-header h1 {
            font-size: 3rem;
            margin-bottom: 0.5rem;
        }

        .page-header p {
            font-size: 1.1rem;
            color: #cbd5e1;
            max-width: 600px;
        }

        /* --- CORPORATE STORY --- */
        .story-section {
            padding: 5rem 5%;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
            background: #fff;
        }

        .story-text h2 {
            font-size: 2.2rem;
            color: var(--primary);
            margin-bottom: 1.5rem;
        }

        .story-text p {
            color: var(--gray);
            font-size: 1.05rem;
            margin-bottom: 1.5rem;
            text-align: justify;
        }

        .story-image {
            position: relative;
        }

        .story-image img {
            width: 100%;
            border-radius: 8px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }

        .experience-badge {
            position: absolute;
            bottom: -20px;
            right: -20px;
            background: var(--accent);
            color: #fff;
            padding: 2rem;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .experience-badge h3 {
            font-size: 2.5rem;
            line-height: 1;
            margin-bottom: 0.5rem;
        }

        .experience-badge p {
            font-size: 0.9rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* --- MISSION & VISION --- */
        .mission-vision {
            padding: 5rem 5%;
            background: var(--light);
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
        }

        .mv-card {
            background: #fff;
            padding: 3rem;
            border-radius: 8px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            border-top: 4px solid var(--accent);
        }

        .mv-card h3 {
            font-size: 1.8rem;
            color: var(--primary);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .mv-card p {
            color: var(--gray);
            font-size: 1.05rem;
        }

        /* --- CORE VALUES --- */
        .values-section {
            padding: 5rem 5%;
            background: var(--primary);
            color: #fff;
            text-align: center;
        }

        .values-section h2 {
            font-size: 2.5rem;
            margin-bottom: 3rem;
        }

        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .value-item {
            background: rgba(255, 255, 255, 0.05);
            padding: 2.5rem;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .value-icon {
            font-size: 2.5rem;
            color: var(--accent);
            margin-bottom: 1rem;
        }

        .value-item h4 {
            font-size: 1.2rem;
            margin-bottom: 1rem;
        }

        .value-item p {
            color: #cbd5e1;
            font-size: 0.95rem;
        }

        /* --- GLOBAL FOOTPRINT --- */
        .footprint-section {
            padding: 5rem 5%;
            background: #fff;
            text-align: center;
        }

        .footprint-section h2 {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .footprint-section p {
            color: var(--gray);
            max-width: 700px;
            margin: 0 auto 3rem;
        }

        .country-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            max-width: 900px;
            margin: 0 auto;
        }

        .country-card {
            padding: 2rem;
            background: var(--light);
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }

        .country-card h3 {
            font-size: 1.5rem;
            color: var(--primary);
            margin-bottom: 0.5rem;
        }

        .country-card p {
            color: var(--gray);
            font-size: 0.95rem;
        }

        /* --- FOOTER (Matching Homepage) --- */
        footer {
            background: var(--dark);
            color: #94a3b8;
            padding: 4rem 5% 2rem;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 4rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding-bottom: 3rem;
            margin-bottom: 2rem;
        }

        .footer-about h3 {
            color: #fff;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .footer-links h4 {
            color: #fff;
            margin-bottom: 1.5rem;
        }

        .footer-links ul {
            list-style: none;
        }

        .footer-links ul li {
            margin-bottom: 0.8rem;
        }

        .footer-links ul li a:hover {
            color: var(--accent);
        }

        .footer-bottom {
            text-align: center;
            font-size: 0.9rem;
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {

            .story-section,
            .mission-vision,
            .country-grid {
                grid-template-columns: 1fr;
            }

            .experience-badge {
                bottom: 10px;
                right: 10px;
                padding: 1.5rem;
            }

            .footer-grid {
                grid-template-columns: 1fr;
            }

            .nav-links {
                display: none;
            }

            /* Mobile menu placeholder */
        }
    </style>
</head>

<body>

    <!-- HEADER NAVIGATION -->
    <header>
        <div class="logo"><a href="/index.php">Sk<span>Nexora</span></a></div>
        <ul class="nav-links">
            <li><a href="/index.php">Home</a></li>
            <li><a href="/about.php" style="color: var(--accent);">About Group</a></li>
            <li><a href="/index.php#divisions">Our Businesses</a></li>
            <li><a href="/contact.php" class="btn-nav">Contact Us</a></li>
        </ul>
    </header>

    <!-- PAGE BANNER -->
    <section class="page-header">
        <h1>About SkNexora</h1>
        <p>A multi-disciplinary conglomerate connecting Bangladesh to the world, driving innovation across four distinct
            industries.</p>
    </section>

    <!-- CORPORATE STORY -->
    <section class="story-section">
        <div class="story-text">
            <h2>Synergy Across Borders</h2>
            <p>SkNexora Group was founded on a singular vision: to build bridges between dynamic markets. Originating
                with strong roots in Bangladesh, we have expanded our operational footprint into Malaysia, creating a
                highly synergized portfolio of companies.</p>
            <p>Rather than limiting ourselves to one industry, we leverage our global network to excel in four distinct
                pillars: International Export & Import, Large-scale Garments Supply, Higher Education Consultancy (Voyes
                Global), and Premium Automotive Detailing.</p>
            <p>Our strength lies in our diversity. By operating across these varied sectors, SkNexora maintains economic
                resilience while consistently delivering exceptional value to our international B2B partners, retail
                consumers, and ambitious students.</p>
        </div>
        <div class="story-image">
            <img src="https://images.unsplash.com/photo-1556761175-5973dc0f32d7?q=80&w=1932&auto=format&fit=crop"
                alt="Corporate Boardroom">
            <div class="experience-badge">
                <h3>4</h3>
                <p>Global<br>Divisions</p>
            </div>
        </div>
    </section>

    <!-- MISSION & VISION -->
    <section class="mission-vision">
        <div class="mv-card">
            <h3>🎯 Our Mission</h3>
            <p>To seamlessly connect global markets by providing top-tier manufacturing, reliable trade logistics,
                accessible international education pathways, and premium service experiences. We aim to empower our
                clients, partners, and employees through unwavering integrity and operational excellence.</p>
        </div>
        <div class="mv-card">
            <h3>👁️ Our Vision</h3>
            <p>To be recognized as a leading, diversified holding group in South and Southeast Asia, known for driving
                sustainable growth, fostering cross-border relationships between Bangladesh and Malaysia, and setting
                the gold standard in every industry we operate in.</p>
        </div>
    </section>

    <!-- CORE VALUES -->
    <section class="values-section">
        <h2>Our Core Values</h2>
        <div class="values-grid">
            <div class="value-item">
                <div class="value-icon">🤝</div>
                <h4>Integrity</h4>
                <p>We conduct every business transaction, whether in trade, education, or retail, with absolute
                    transparency and honesty.</p>
            </div>
            <div class="value-item">
                <div class="value-icon">⭐</div>
                <h4>Excellence</h4>
                <p>From the garments we supply to the cars we detail, we refuse to compromise on quality and precision.
                </p>
            </div>
            <div class="value-item">
                <div class="value-icon">🌍</div>
                <h4>Global Mindset</h4>
                <p>We think beyond borders, constantly seeking international partnerships that bring value to our local
                    markets.</p>
            </div>
            <div class="value-item">
                <div class="value-icon">💡</div>
                <h4>Innovation</h4>
                <p>We continuously adapt our operational strategies to stay ahead of industry trends and consumer needs.
                </p>
            </div>
        </div>
    </section>

    <!-- GLOBAL FOOTPRINT -->
    <section class="footprint-section">
        <h2>Our Operational Hubs</h2>
        <p>Strategic locations that allow us to manage manufacturing in South Asia and service delivery in Southeast
            Asia with peak efficiency.</p>
        <div class="country-grid">
            <div class="country-card">
                <h3>🇧🇩 Bangladesh</h3>
                <p><strong>The Manufacturing & Sourcing Hub</strong></p>
                <p style="margin-top: 10px;">Our roots and the powerhouse behind our Garments Supply and primary Export
                    operations. Bangladesh serves as our strategic base for high-volume sourcing and student talent
                    cultivation for Voyes Global.</p>
            </div>
            <div class="country-card">
                <h3>🇲🇾 Malaysia</h3>
                <p><strong>The Service & Education Hub</strong></p>
                <p style="margin-top: 10px;">Our dynamic Southeast Asian base. Malaysia is home to our premium Car Wash
                    chain, our extensive Import network, and the prestigious university partners collaborating with
                    Voyes Global.</p>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <div class="footer-grid">
            <div class="footer-about">
                <h3>SkNexora Group</h3>
                <p>Empowering industries across Bangladesh and Malaysia. A conglomerate built on trust, efficiency, and
                    visionary leadership.</p>
            </div>
            <div class="footer-links">
                <h4>Subsidiaries</h4>
                <ul>
                    <li><a href="/export-import/index.php">Export & Import</a></li>
                    <li><a href="/garments/index.php">Garments Supply</a></li>
                    <li><a href="/voyes-global/index.php">Voyes Global</a></li>
                    <li><a href="/car-wash/index.php">Car Wash Outlets</a></li>
                </ul>
            </div>
            <div class="footer-links">
                <h4>Corporate</h4>
                <ul>
                    <li><a href="/about.php">About Us</a></li>
                    <li><a href="/index.php#gallery">Gallery</a></li>
                    <li><a href="/contact.php">Contact</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?php echo $currentYear; ?> SkNexora Group of Companies. All Rights Reserved.</p>
        </div>
    </footer>

</body>

</html>