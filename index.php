<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>StyleCraft - Custom Fashion Studio</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">

    <style>
        /* ===== GENERAL STYLING ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --navy: #17243A;
            --gold: #C5A15B;
            --white: #FFFFFF;
            --cream: #FAF9F6;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: var(--cream);
            color: var(--navy);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ===== NAVBAR ===== */
        .navbar {
            background: var(--navy);
            padding: 18px 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
            min-height: 90px;
        }

        /* LOGO */
        .logo {
            color: var(--white);
            font-family: Georgia, serif;
            font-size: 32px;
            font-weight: bold;
            text-decoration: none;
            white-space: nowrap;
            line-height: 1.1;
        }

        .logo span {
            color: var(--gold);
        }

        .logo small {
            display: block;
            font-family: Arial, sans-serif;
            font-size: 10px;
            font-weight: normal;
            letter-spacing: 4px;
            margin-top: 5px;
        }

        /* NAVIGATION LINKS */
        .nav-links {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .nav-links a {
            color: var(--white);
            text-decoration: none;
            font-size: 14px;
            white-space: nowrap;
            transition: 0.3s;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: var(--gold);
        }

        /* LOGIN AND SIGNUP BUTTONS */
        .nav-links a.nav-btn {
            background: var(--gold);
            color: var(--white);
            padding: 13px 20px;
            border-radius: 4px;
            font-size: 14px;
            font-weight: bold;
            display: inline-block;
        }

        .nav-links a.nav-btn:hover {
            background: #D5B675;
            color: var(--navy);
        }

        /* SMALL GAP BETWEEN LOGIN AND SIGNUP */
        .nav-links a.nav-btn + a.nav-btn {
            margin-left: -20px;
        }
        
        /* ===== HERO SECTION ===== */
        .hero {
            min-height: 540px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 55px 7%;
            gap: 40px;
            background: var(--light);
        }

        .hero-content {
            flex: 1;
            max-width: 590px;
        }

        .subtitle {
            color: #A88743;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 3px;
            margin-bottom: 18px;
        }

        .hero h1 {
            font-family: Georgia, serif;
            color: var(--navy);
            font-size: clamp(38px, 4.5vw, 62px);
            line-height: 1.2;
            margin-bottom: 22px;
        }

        .hero h1 span {
            color: var(--gold);
        }

        .hero p {
            color: var(--text);
            font-size: 15px;
            line-height: 1.9;
            margin-bottom: 30px;
        }

        .main-btn {
            display: inline-block;
            background: var(--gold);
            color: var(--white);
            padding: 15px 28px;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 500;
            transition: 0.3s;
        }

        .main-btn:hover {
            background: var(--navy);
            transform: translateY(-2px);
        }

        .hero-image {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .hero-image img {
            width: 100%;
            max-width: 490px;
            height: 440px;
            object-fit: cover;
            object-position: center top;
            border-radius: 4px;
        }

        /* ===== FEATURES ===== */
        .features {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            padding: 28px 7%;
            gap: 20px;
            border-bottom: 1px solid #eeeeee;
        }

        .feature {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 8px;
        }

        .feature-icon {
            font-size: 30px;
            color: var(--gold);
        }

        .feature h3 {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .feature p {
            color: #777777;
            font-size: 11px;
        }

        /* ===== SECTION HEADING ===== */
        .section {
            padding: 70px 7%;
            text-align: center;
        }

        .section-subtitle {
            color: #A88743;
            font-size: 12px;
            letter-spacing: 3px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .section h2 {
            font-family: Georgia, serif;
            font-size: 38px;
            color: var(--navy);
            margin-bottom: 15px;
        }

        .section-description {
            color: var(--text);
            font-size: 14px;
            margin-bottom: 38px;
        }

        /* ===== CATEGORY CARDS ===== */
        .categories {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            text-align: left;
        }

        .category-card {
            background: var(--white);
            border: 1px solid #eeeeee;
            border-radius: 6px;
            overflow: hidden;
            transition: 0.3s;
        }

        .category-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 25px #17243A15;
        }

        .category-card img {
            width: 100%;
            height: 70%;
            object-fit: cover;
            display: block;
        }

        .category-info {
            padding: 20px;
        }

        .category-info h3 {
            font-family: Georgia, serif;
            font-size: 22px;
            margin-bottom: 8px;
        }

        .category-info p {
            color: var(--text);
            font-size: 13px;
            margin-bottom: 15px;
        }

        .category-info a {
            color: #A88743;
            font-size: 13px;
            font-weight: 600;
        }

        /* ===== CUSTOMIZATION BANNER ===== */
        .custom-banner {
            margin: 0 7% 70px;
            padding: 55px 30px;
            background: var(--navy);
            color: var(--white);
            text-align: center;
            border-radius: 6px;
        }

        .custom-banner h2 {
            font-family: Georgia, serif;
            font-size: 35px;
            margin-bottom: 15px;
        }

        .custom-banner p {
            color: #e0e0e0;
            font-size: 14px;
            line-height: 1.8;
            margin-bottom: 25px;
        }

        /* ===== FOOTER ===== */
        .footer {
            background: var(--navy);
            color: var(--white);
            padding: 45px 7% 20px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 40px;
            margin-bottom: 35px;
        }

        .footer h3 {
            color: var(--gold);
            margin-bottom: 15px;
            font-size: 17px;
        }

        .footer p,
        .footer a {
            color: #dddddd;
            font-size: 13px;
            line-height: 2;
        }

        .footer-links {
            display: flex;
            flex-direction: column;
        }

        .footer a:hover {
            color: var(--gold);
        }

        .copyright {
            border-top: 1px solid #ffffff25;
            padding-top: 18px;
            text-align: center;
            color: #cccccc;
            font-size: 12px;
        }

        /* ===== RESPONSIVE DESIGN ===== */
        @media (max-width: 900px) {
            .navbar {
                padding: 18px 5%;
                flex-wrap: wrap;
            }

            .nav-links {
                gap: 16px;
            }

            .hero {
                padding: 45px 5%;
                gap: 25px;
            }

            .hero-image img {
                height: 380px;
            }

            .features {
                grid-template-columns: repeat(2, 1fr);
                padding: 25px 5%;
            }

            .section {
                padding: 55px 5%;
            }

            .categories {
                gap: 15px;
            }

            .category-card img {
                height: 220px;
            }
        }

        @media (max-width: 600px) {
            .navbar {
                justify-content: center;
                text-align: center;
            }

            .logo {
                width: 100%;
                font-size: 29px;
            }

            .nav-links {
                width: 100%;
                justify-content: center;
                flex-wrap: wrap;
                gap: 12px 18px;
            }

            .nav-links a {
                font-size: 12px;
            }

            .nav-btn {
                padding: 9px 13px;
                font-size: 12px;
            }

            .hero {
                flex-direction: column;
                text-align: center;
                padding: 45px 6%;
            }

            .hero h1 {
                font-size: 39px;
            }

            .hero p {
                font-size: 14px;
            }

            .hero-image img {
                height: 350px;
                max-width: 100%;
            }

            .features {
                grid-template-columns: 1fr 1fr;
                gap: 12px;
                padding: 22px 4%;
            }

            .feature {
                gap: 8px;
                padding: 5px;
            }

            .feature-icon {
                font-size: 23px;
            }

            .feature h3 {
                font-size: 12px;
            }

            .feature p {
                font-size: 10px;
            }

            .section {
                padding: 50px 6%;
            }

            .section h2 {
                font-size: 30px;
            }

            .categories {
                grid-template-columns: 1fr;
            }

            .category-card img {
                height: 300px;
            }

            .custom-banner {
                margin: 0 5% 50px;
                padding: 40px 18px;
            }

            .custom-banner h2 {
                font-size: 28px;
            }

            .footer-content {
                grid-template-columns: 1fr;
                gap: 25px;
            }
        }

        .category-card { overflow: hidden; }
        .category-card img { height: 280px; object-fit: cover; }
        .database-note {
            grid-column: 1 / -1;
            padding: 20px;
            border: 1px solid #eadfca;
            border-radius: 8px;
            background: #fff;
            color: #17243A;
        }
    </style>
</head>

<body>
<?php
require_once __DIR__ . '/includes/db.php';
$categories = [];
$dbError = '';
try {
    $stmt = $pdo->query("SELECT id, name, description, image, page_link FROM categories WHERE is_active = 1 ORDER BY sort_order, id");
    $categories = $stmt->fetchAll();
} catch (Throwable $e) {
    $dbError = 'Collections are temporarily unavailable. Please check the database setup.';
}
?>
    <!-- ===== NAVBAR ===== -->
    <header class="navbar">

        <a href="Dashboard.html" class="logo">
            Style<span>Craft</span>
            <small>CUSTOM FASHION STUDIO</small>
        </a>

        <nav class="nav-links">
            <a href="index.html" class="active">Home</a>
            <a href="shop.html">Shop</a>
            <a href="customize.html">Customize</a>
            <a href="about.html">About</a>
            <a href="contact.html">Contact</a>

            <a href="login.html" class="nav-btn">Login</a>
            <a href="signup.html" class="nav-btn signup-btn">Signup</a>
        </nav>


    </header>


    <!-- ===== HERO SECTION ===== -->
    <section class="hero">

        <div class="hero-content">

            <div class="subtitle">
                YOUR STYLE • YOUR CHOICE
            </div>

            <h1>
                Custom Fashion<br>
                <span>Made Just for You</span>
            </h1>

            <p>
                Design your dream outfit with our easy customization
                options. Choose your favorite fabric, color and design
                to create a fashion piece that is uniquely yours.
            </p>

            <a href="customize.html" class="main-btn">
                Start Customizing →
            </a>

        </div>

        <div class="hero-image">
            <img
                src="center-removebg-preview.png"
                alt="Elegant fashion model">
        </div>

    </section>


    <!-- ===== FEATURES ===== -->
    <section class="features">

        <div class="feature">
            <div class="feature-icon">✂</div>
            <div>
                <h3>Custom Designs</h3>
                <p>Your design, your way</p>
            </div>
        </div>

        <div class="feature">
            <div class="feature-icon">♧</div>
            <div>
                <h3>Quality Fabric</h3>
                <p>Carefully selected</p>
            </div>
        </div>

        <div class="feature">
            <div class="feature-icon">◇</div>
            <div>
                <h3>Premium Quality</h3>
                <p>Made with care</p>
            </div>
        </div>

        <div class="feature">
            <div class="feature-icon">♡</div>
            <div>
                <h3>Customer Support</h3>
                <p>We are here to help</p>
            </div>
        </div>

    </section>


    <!-- ===== CATEGORIES ===== -->
    <section class="section" id="collections">

        <div class="section-subtitle">
            POPULAR CATEGORIES
        </div>

        <h2>Explore Our Collections</h2>

        <p class="section-description">
            Discover your favorite styles and make them your own.
        </p>

        <div class="categories">
            <?php if (!empty($categories)): ?>
                <?php foreach ($categories as $category): ?>
                    <article class="category-card">
                        <img src="<?= htmlspecialchars($category['image'], ENT_QUOTES, 'UTF-8') ?>"
                             alt="<?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?>"
                             loading="lazy">
                        <div class="category-info">
                            <h3><?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?></h3>
                            <p><?= htmlspecialchars($category['description'], ENT_QUOTES, 'UTF-8') ?></p>
                            <a href="<?= htmlspecialchars($category['page_link'], ENT_QUOTES, 'UTF-8') ?>">
                                Explore Collection &rarr;
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="database-note">
                    <?= htmlspecialchars($dbError ?: 'No collections have been added yet.', ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php endif; ?>
        </div>

    </section>


    <!-- ===== CUSTOMIZATION BANNER ===== -->
    <section class="custom-banner">

        <h2>Create Your Own Style</h2>

        <p>
            Select your fabric, choose your color, upload your
            favorite design and enter your measurements.
            Your fashion, your rules!
        </p>

        <a href="customize.html" class="main-btn">
            Customize Your Outfit →
        </a>

    </section>


    <!-- ===== FOOTER ===== -->
    <footer class="footer">

        <div class="footer-content">

            <div>
                <h3>StyleCraft</h3>
                <p>
                    Your personal fashion studio.
                    Design your dream outfit with your
                    favorite colors, fabrics and styles.
                </p>
            </div>

            <div>
                <h3>Quick Links</h3>
                <div class="footer-links">
                    <a href="index.html">Home</a>
                    <a href="shop.html">Shop</a>
                    <a href="customize.html">Customize</a>
                    <a href="about.html">About Us</a>
                </div>
            </div>

            <div>
                <h3>Contact Us</h3>
                <p>Email: info@stylecraft.com</p>
                <p>Phone: +92 300 0000000</p>
                <p>Pakistan</p>
            </div>

        </div>

        <div class="copyright">
            © 2026 StyleCraft - Custom Fashion Studio.
            All Rights Reserved.
        </div>

    </footer>

</body>
</html>