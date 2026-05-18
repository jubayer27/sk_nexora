<?php
/**
 * SkNexora Group - Shared Global Footer Component
 * This file handles layout closure, global footer blocks, and primary JS hooks.
 */
?>

<!-- Close the main tag opened in any page content templates -->
</main>

<style>
    :root {
        --ft-bg: #090d16;
        /* Ultra dark navy background */
        --ft-text: #94a3b8;
        /* Slate gray text */
        --ft-heading: #ffffff;
        /* White headings */
        --ft-accent: #2563eb;
        /* Corporate Blue matching header */
        --ft-border: rgba(255, 255, 255, 0.08);
    }

    .site-footer {
        background-color: var(--ft-bg);
        color: var(--ft-text);
        padding: 5rem 5% 2rem;
        font-family: 'Inter', -apple-system, sans-serif;
        border-top: 3px solid var(--ft-accent);
    }

    .footer-container {
        max-width: 1400px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 2fr 1.2fr 1fr 1.5fr;
        gap: 3rem;
    }

    /* Column 1: Brand Info */
    .footer-brand h3 {
        color: var(--ft-heading);
        font-size: 1.6rem;
        font-weight: 800;
        margin-bottom: 1.2rem;
        letter-spacing: 0.5px;
    }

    .footer-brand h3 span {
        color: var(--ft-accent);
    }

    .footer-brand p {
        font-size: 0.95rem;
        line-height: 1.6;
        margin-bottom: 1.5rem;
        max-width: 320px;
    }

    /* Generic Column Styling */
    .footer-column h4 {
        color: var(--ft-heading);
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 1.5rem;
        position: relative;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .footer-column ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-column ul li {
        margin-bottom: 0.8rem;
    }

    .footer-column ul li a {
        color: var(--ft-text);
        text-decoration: none;
        font-size: 0.95rem;
        transition: color 0.3s ease, padding-left 0.3s ease;
        display: inline-block;
    }

    .footer-column ul li a:hover {
        color: var(--ft-accent);
        padding-left: 4px;
    }

    /* Column 4: Contact details & hubs */
    .hub-info {
        font-size: 0.9rem;
        margin-bottom: 1rem;
        line-height: 1.5;
    }

    .hub-info strong {
        color: var(--ft-heading);
        display: block;
        margin-bottom: 0.2rem;
    }

    /* Bottom Copyright Bar */
    .footer-bottom {
        max-width: 1400px;
        margin: 4rem auto 0;
        padding-top: 2rem;
        border-top: 1px solid var(--ft-border);
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 0.85rem;
    }

    .footer-bottom-links a {
        color: var(--ft-text);
        text-decoration: none;
        margin-left: 1.5rem;
        transition: color 0.2s;
    }

    .footer-bottom-links a:hover {
        color: var(--ft-accent);
    }

    /* Responsive Adjustments */
    @media (max-width: 1024px) {
        .footer-container {
            grid-template-columns: 1fr 1fr;
            gap: 2.5rem;
        }
    }

    @media (max-width: 600px) {
        .site-footer {
            padding: 4rem 6% 2rem;
        }

        .footer-container {
            grid-template-columns: 1fr;
            gap: 2rem;
        }

        .footer-bottom {
            flex-direction: column;
            text-align: center;
            gap: 1rem;
        }

        .footer-bottom-links a {
            margin: 0 0.75rem;
        }
    }
</style>

<footer class="site-footer">
    <div class="footer-container">

        <!-- COLUMN 1: CORPORATE PROFILE -->
        <div class="footer-column footer-brand">
            <h3>Sk<span>Nexora</span></h3>
            <p>A multi-disciplinary global conglomerate steering excellence across logistics, clothing production,
                international education pathways, and retail automotive solutions.</p>
        </div>

        <!-- COLUMN 2: SUBSIDIARIES -->
        <div class="footer-column">
            <h4>Our Businesses</h4>
            <ul>
                <li><a href="/export-import/index.php">Export & Import Logistics</a></li>
                <li><a href="/garments/index.php">Garments Product Supply</a></li>
                <li><a href="/voyes-global/index.php">Voyes Global (Study Malaysia)</a></li>
                <li><a href="/car-wash/index.php">Car Wash Outlets</a></li>
            </ul>
        </div>

        <!-- COLUMN 3: CORPORATE NAVIGATION -->
        <div class="footer-column">
            <h4>Quick Links</h4>
            <ul>
                <li><a href="/index.php">Home Dashboard</a></li>
                <li><a href="/about.php">About Group</a></li>
                <li><a href="/contact.php">Contact Us</a></li>
            </ul>
        </div>

        <!-- COLUMN 4: GLOBAL INTERNATION HUBS -->
        <div class="footer-column">
            <h4>Corporate Hubs</h4>
            <div class="hub-info">
                <strong>🇧🇩 Dhaka, Bangladesh</strong>
                Sourcing, Garments Manufacturing & Supply Operations
            </div>
            <div class="hub-info">
                <strong>🇲🇾 Kuala Lumpur, Malaysia</strong>
                International Trade, Student Admissions & Service Outlets
            </div>
        </div>

    </div>

    <!-- BOTTOM LEGAL & COPYRIGHT SECTION -->
    <div class="footer-bottom">
        <div class="copyright-text">
            <p>&copy; <?php echo date('Y'); ?> <strong>SkNexora Group</strong>. All rights reserved.</p>
        </div>
        <div class="footer-bottom-links">
            <a href="#">Privacy Policy</a>
            <a href="#">Terms of Service</a>
        </div>
    </div>
</footer>

<!-- Global JavaScript Assets Hook -->
<script src="/assets/js/main.js"></script>
</body>

</html>