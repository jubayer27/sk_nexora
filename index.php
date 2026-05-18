<?php
// 1. Pull in the global header (handles DOCTYPE, Head, Styles, and Nav)
include('includes/header.php');

$currentYear = date('Y');
?>

<!-- Custom Page Styles for Homepage Content only -->
<style>
    /* --- HERO SECTION --- */
    .hero {
        height: 85vh;
        background: linear-gradient(rgba(2, 6, 23, 0.7), rgba(2, 6, 23, 0.8)), url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?q=80&w=2070&auto=format&fit=crop') center/cover;
        display: flex;
        align-items: center;
        padding: 0 5%;
    }

    .hero-content {
        max-width: 800px;
        color: #fff;
    }

    .hero h1 {
        font-size: 3.5rem;
        line-height: 1.2;
        margin-bottom: 1.5rem;
    }

    .hero p {
        font-size: 1.2rem;
        color: #cbd5e1;
        margin-bottom: 2rem;
        max-width: 600px;
    }

    .btn-main {
        background: var(--accent);
        color: #fff;
        padding: 1rem 2.5rem;
        font-size: 1rem;
        border-radius: 4px;
        font-weight: 600;
        transition: background 0.3s;
        display: inline-block;
    }

    .btn-main:hover {
        background: var(--accent-hover);
    }

    /* --- COMPANY STATS --- */
    .stats {
        display: flex;
        justify-content: space-around;
        background: #fff;
        padding: 4rem 5%;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        text-align: center;
    }

    .stat-item h3 {
        font-size: 2.5rem;
        color: var(--accent);
        margin-bottom: 0.5rem;
    }

    .stat-item p {
        color: var(--gray);
        font-weight: 500;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 1px;
    }

    /* --- ABOUT SECTION SHORT --- */
    .about-section {
        padding: 6rem 5%;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 4rem;
        align-items: center;
    }

    .about-text h2 {
        font-size: 2.5rem;
        margin-bottom: 1.5rem;
        color: var(--primary);
    }

    .about-text p {
        color: var(--gray);
        margin-bottom: 1.5rem;
        font-size: 1.05rem;
    }

    .about-image {
        background: url('https://images.unsplash.com/photo-1554469296-4e0839e25d2c?q=80&w=2069&auto=format&fit=crop') center/cover;
        height: 400px;
        border-radius: 8px;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
    }

    /* --- OUR DIVISIONS GRID --- */
    .divisions {
        padding: 6rem 5%;
        background: var(--primary);
        color: #fff;
    }

    .section-header {
        text-align: center;
        margin-bottom: 4rem;
    }

    .section-header h2 {
        font-size: 2.5rem;
        margin-bottom: 1rem;
    }

    .section-header p {
        color: #94a3b8;
    }

    .grid-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 2rem;
    }

    .card {
        background: rgba(255, 255, 255, 0.05);
        padding: 2.5rem;
        border-radius: 8px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        transition: transform 0.3s, background 0.3s;
    }

    .card:hover {
        transform: translateY(-5px);
        background: rgba(255, 255, 255, 0.1);
    }

    .card-icon {
        font-size: 2rem;
        color: var(--accent);
        margin-bottom: 1.5rem;
    }

    .card h3 {
        font-size: 1.3rem;
        margin-bottom: 1rem;
    }

    .card p {
        color: #cbd5e1;
        font-size: 0.95rem;
        margin-bottom: 1.5rem;
    }

    .card a {
        color: var(--accent);
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .card a:hover {
        color: #fff;
    }

    /* --- GLOBAL GALLERY --- */
    .gallery-section {
        padding: 6rem 5%;
        background: #fff;
    }

    .gallery-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1rem;
        margin-top: 3rem;
    }

    .gallery-item {
        position: relative;
        height: 250px;
        border-radius: 8px;
        overflow: hidden;
    }

    .gallery-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s;
    }

    .gallery-item:hover img {
        transform: scale(1.1);
    }

    .gallery-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(0, 0, 0, 0.8), transparent);
        display: flex;
        align-items: flex-end;
        padding: 1.5rem;
        opacity: 0;
        transition: opacity 0.3s;
    }

    .gallery-item:hover .gallery-overlay {
        opacity: 1;
    }

    .gallery-overlay h4 {
        color: #fff;
        font-size: 1.1rem;
    }

    /* RESPONSIVE */
    @media (max-width: 900px) {
        .about-section {
            grid-template-columns: 1fr;
        }

        .gallery-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
</style>

<!-- HERO BANNER -->
<section class="hero">
    <div class="hero-content">
        <h1>Driving Excellence Across Industries.</h1>
        <p>A premier holding group operating seamlessly between Bangladesh and Malaysia, specializing in global trade,
            manufacturing, education, and premium automotive services.</p>
        <a href="#divisions" class="btn-main">Explore Our Sectors</a>
    </div>
</section>

<!-- KEY METRICS -->
<section class="stats">
    <div class="stat-item">
        <h3>4</h3>
        <p>Core Divisions</p>
    </div>
    <div class="stat-item">
        <h3>2</h3>
        <p>International Hubs</p>
    </div>
    <div class="stat-item">
        <h3>100%</h3>
        <p>Commitment to Quality</p>
    </div>
    <div class="stat-item">
        <h3>Global</h3>
        <p>Client Reach</p>
    </div>
</section>

<!-- ABOUT THE HOLDING GROUP -->
<section class="about-section" id="about">
    <div class="about-text">
        <h2>Bridging Markets. <br>Building Futures.</h2>
        <p>SkNexora is a multi-disciplinary corporate group headquartered with operations bridging Bangladesh and
            Malaysia. We manage a diverse portfolio of successful subsidiaries, each leading their respective sectors
            through innovation, integrity, and operational excellence.</p>
        <p>From large-scale garment manufacturing and international import/export logistics to empowering students via
            Voyes Global and operating premium car wash chains in Malaysia, our infrastructure is built for sustainable
            growth and global impact.</p>
    </div>
    <div class="about-image"></div>
</section>

<!-- SUBSIDIARY GRID -->
<section class="divisions" id="divisions">
    <div class="section-header">
        <h2>Our Global Operations</h2>
        <p>Discover the specialized companies driving the SkNexora vision forward.</p>
    </div>
    <div class="grid-container">
        <div class="card">
            <div class="card-icon">🌍</div>
            <h3>Export & Import</h3>
            <p>Facilitating seamless international trade. We source, supply, and deliver raw materials and finished
                goods across global borders with unmatched logistics precision.</p>
            <a href="/export-import/index.php">Visit Division &rarr;</a>
        </div>
        <div class="card">
            <div class="card-icon">🏭</div>
            <h3>Garments Product Supply</h3>
            <p>Direct from Bangladesh to the world. We oversee high-volume apparel manufacturing, ensuring premium
                fabric quality, ethical compliance, and timely global supply.</p>
            <a href="/garments/index.php">Visit Division &rarr;</a>
        </div>
        <div class="card">
            <div class="card-icon">🎓</div>
            <h3>Voyes Global</h3>
            <p>Your trusted bridge to studying in Malaysia. We provide end-to-end educational consultancy, university
                placement, and visa processing for ambitious students.</p>
            <a href="/voyes-global/index.php">Visit Division &rarr;</a>
        </div>
        <div class="card">
            <div class="card-icon">🚗</div>
            <h3>Premium Car Wash</h3>
            <p>Redefining automotive care in Malaysia. Our network of eco-friendly car wash outlets delivers meticulous
                detailing and premium customer service.</p>
            <a href="/car-wash/index.php">View Outlets &rarr;</a>
        </div>
    </div>
</section>

<!-- PROFESSIONAL PHOTO GALLERY -->
<section class="gallery-section" id="gallery">
    <div class="section-header">
        <h2 style="color: var(--primary);">Our Global Footprint</h2>
        <p style="color: var(--gray);">A visual insight into our facilities, operations, and academic partnerships.</p>
    </div>
    <div class="gallery-grid">
        <div class="gallery-item">
            <img src="https://images.unsplash.com/photo-1586528116311-ad8ed7c80a30?q=80&w=2070&auto=format&fit=crop"
                alt="Export Logistics">
            <div class="gallery-overlay">
                <h4>Global Logistics Hub</h4>
            </div>
        </div>
        <div class="gallery-item">
            <img src="https://images.unsplash.com/photo-1606836591695-4d58a73eba1e?q=80&w=2071&auto=format&fit=crop"
                alt="Garments Manufacturing">
            <div class="gallery-overlay">
                <h4>Garments Production</h4>
            </div>
        </div>
        <div class="gallery-item">
            <img src="https://images.unsplash.com/photo-1541339907198-e08756dedf3f?q=80&w=2070&auto=format&fit=crop"
                alt="University Campus Malaysia">
            <div class="gallery-overlay">
                <h4>Voyes Global Partnerships</h4>
            </div>
        </div>
        <div class="gallery-item">
            <img src="https://images.unsplash.com/photo-1601362840469-51e4d8d58785?q=80&w=2070&auto=format&fit=crop"
                alt="Premium Car Wash">
            <div class="gallery-overlay">
                <h4>Automotive Detailing Centers</h4>
            </div>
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
                <li><a href="#gallery">Gallery</a></li>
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