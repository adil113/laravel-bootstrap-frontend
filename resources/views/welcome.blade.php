<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tactical Gear Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-yellow: #FFD700;
            --dark-bg: #1a1a1a;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
        }

        /* Top Banner */
        .top-banner {
            background: var(--primary-yellow);
            color: #000;
            padding: 10px 0;
            font-size: 0.9rem;
            font-weight: 600;
            text-align: center;
        }

        /* Navbar */
        .navbar {
            background: var(--dark-bg) !important;
            padding: 15px 0;
        }

        .navbar-brand {
            color: #fff !important;
            font-weight: bold;
            font-size: 1.8rem;
            letter-spacing: 2px;
        }

        .navbar-nav .nav-link {
            color: #fff !important;
            margin: 0 20px;
            font-size: 0.95rem;
            font-weight: 500;
            transition: color 0.3s;
        }

        .navbar-nav .nav-link:hover {
            color: var(--primary-yellow) !important;
        }

        .navbar-icons {
            display: flex;
            gap: 20px;
        }

        .navbar-icons i {
            color: #fff;
            font-size: 1.3rem;
            cursor: pointer;
        }

        .cart-badge {
            position: relative;
        }

        .cart-badge::after {
            content: '2';
            position: absolute;
            top: -8px;
            right: -8px;
            background: var(--primary-yellow);
            color: #000;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1622290147457-8da650c0b70d?w=1600');
            background-size: cover;
            background-position: center;
            color: #fff;
            padding: 100px 0 80px;
            position: relative;
        }

        .hero-content h1 {
            font-size: 4rem;
            font-weight: bold;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .hero-content h1 .yellow-text {
            color: var(--primary-yellow);
        }

        .hero-content > p {
            font-size: 1.1rem;
            margin-bottom: 30px;
            max-width: 500px;
            line-height: 1.6;
        }

        .btn-yellow {
            background: var(--primary-yellow);
            color: #000;
            border: none;
            padding: 15px 40px;
            font-weight: bold;
            font-size: 1rem;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-yellow:hover {
            background: #FFC700;
            transform: translateY(-2px);
        }

        .hero-features {
            margin-top: 40px;
        }

        .hero-features .feature-item {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .hero-features .icon-box {
            width: 50px;
            height: 50px;
            background: var(--primary-yellow);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            flex-shrink: 0;
        }

        .hero-features .icon-box i {
            color: #000;
            font-size: 1.5rem;
        }

        .hero-features .feature-text {
            font-size: 0.95rem;
            font-weight: 500;
        }

        .hero-product {
            position: relative;
            text-align: center;
        }

        .hero-product img {
            max-width: 450px;
            width: 100%;
            height: auto;
        }

        .product-info-box {
            position: absolute;
            bottom: 40px;
            right: 0;
            background: rgba(255, 215, 0, 0.95);
            padding: 20px 30px;
            border-radius: 10px;
            text-align: left;
            max-width: 250px;
        }

        .product-info-box h4 {
            color: #000;
            font-size: 1.1rem;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .product-info-box p {
            color: #000;
            font-size: 0.85rem;
            margin: 0;
        }

        /* Brand Slider */
        .brand-slider {
            background: var(--primary-yellow);
            padding: 30px 0;
            position: relative;
            clip-path: polygon(0 20%, 100% 0, 100% 80%, 0 100%);
            margin-top: -50px;
            padding-top: 70px;
            padding-bottom: 50px;
            z-index: 10;
        }

        .brand-slider .brands {
            display: flex;
            justify-content: space-around;
            align-items: center;
            flex-wrap: wrap;
            gap: 30px;
        }

        .brand-item {
            font-size: 3rem;
            color: #000;
            opacity: 0.8;
            transition: opacity 0.3s;
        }

        .brand-item:hover {
            opacity: 1;
        }

        /* Section Headers */
        .section-header {
            margin: 80px 0 40px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .section-header h2 {
            font-size: 2rem;
            font-weight: bold;
            text-transform: uppercase;
            position: relative;
            display: flex;
            align-items: center;
            white-space: nowrap;
            margin: 0;
        }

        .section-header h2::after {
            content: '';
            flex: 1;
            height: 2px;
            background: repeating-linear-gradient(
                to right,
                #ddd 0px,
                #ddd 10px,
                transparent 10px,
                transparent 20px
            );
            margin-left: 30px;
            min-width: 100px;
        }

        .section-header .yellow {
            color: var(--primary-yellow);
        }

        .view-all {
            color: var(--primary-yellow);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            white-space: nowrap;
        }

        .view-all:hover {
            text-decoration: underline;
        }

        /* Category Grid */
        .category-card {
            position: relative;
            height: 180px;
            border-radius: 8px;
            overflow: hidden;
            cursor: pointer;
            margin-bottom: 20px;
            transition: transform 0.3s;
        }

        .category-card:hover {
            transform: scale(1.05);
        }

        .category-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .category-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(0,0,0,0.9));
            padding: 50px 20px 20px;
            color: #fff;
        }

        .category-overlay h3 {
            font-size: 1rem;
            font-weight: bold;
            margin-bottom: 5px;
            text-transform: uppercase;
        }

        .category-overlay p {
            font-size: 0.85rem;
            margin: 0;
        }

        /* Product Cards */
        .product-card {
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            transition: all 0.3s;
            position: relative;
        }

        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 5px 25px rgba(0,0,0,0.2);
        }

        .discount-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: #FFD700;
            color: #000;
            padding: 8px 15px;
            border-radius: 25px;
            font-size: 0.85rem;
            font-weight: bold;
            z-index: 5;
        }

        .product-image {
            height: 280px;
            background: #f9f9f9;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .product-image img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .product-info {
            padding: 20px;
        }

        .product-stars {
            color: var(--primary-yellow);
            font-size: 0.9rem;
            margin-bottom: 10px;
        }

        .product-title {
            font-size: 0.95rem;
            color: #666;
            margin-bottom: 15px;
            min-height: 40px;
        }

        .product-price {
            font-size: 1.4rem;
            font-weight: bold;
            color: #000;
        }

        /* New Arrivals Slider */
        .arrivals-section {
            
            position: relative;
        }

        .arrivals-slider {
            background: linear-gradient(135deg, #2a2a2a 0%, #1a1a1a 100%);
            border-radius: 20px;
            padding: 60px;
            position: relative;
            overflow: hidden;
        }

        .arrivals-slider::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(255,215,0,0.1) 0%, transparent 70%);
            border-radius: 50%;
        }

        .slider-content {
            position: relative;
            z-index: 2;
        }

        .new-badge {
            background: var(--primary-yellow);
            color: #000;
            padding: 8px 20px;
            border-radius: 25px;
            display: inline-block;
            font-size: 0.9rem;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .slider-content h2 {
            color: #fff;
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 20px;
            line-height: 1.3;
        }

        .slider-content p {
            color: rgba(255,255,255,0.8);
            font-size: 1.1rem;
            margin-bottom: 30px;
            max-width: 500px;
        }

        .slider-image {
            position: absolute;
            right: 60px;
            bottom: -30px;
            z-index: 1;
        }

        .slider-image img {
            max-width: 400px;
            width: 100%;
            height: auto;
        }

        .slider-dots {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }

        .dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255,255,255,0.3);
            cursor: pointer;
            transition: all 0.3s;
        }

        .dot.active {
            background: var(--primary-yellow);
            width: 30px;
            border-radius: 6px;
        }

        /* Blog Cards */
        .blog-card {
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            transition: transform 0.3s;
        }

        .blog-card:hover {
            transform: translateY(-5px);
        }

        .blog-image {
            height: 220px;
            position: relative;
            overflow: hidden;
        }

        .blog-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .blog-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: var(--primary-yellow);
            color: #000;
            padding: 5px 15px;
            border-radius: 5px;
            font-size: 0.75rem;
            font-weight: bold;
        }

        .blog-content {
            padding: 25px;
        }

        .blog-content h5 {
            font-size: 1.1rem;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .blog-meta {
            display: flex;
            gap: 20px;
            color: #999;
            font-size: 0.85rem;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }

        .blog-meta span i {
            margin-right: 5px;
        }

        /* CTA Banner */
        .cta-banner {
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1622290147457-8da650c0b70d?w=1600');
            background-size: cover;
            background-position: center;
            border-radius: 15px;
            padding: 100px 0;
            text-align: center;
            color: #fff;
            
        }

        .cta-banner h2 {
            font-size: 3rem;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .cta-banner h2 .yellow {
            color: var(--primary-yellow);
        }

        .cta-banner p {
            font-size: 1.2rem;
            margin-bottom: 40px;
        }

        /* Newsletter - Curved Section */
        .newsletter-wrapper {
            margin: 100px 0;
            position: relative;
        }

        .newsletter-section {
            background: var(--primary-yellow);
            padding: 80px 0;
            text-align: center;
            position: relative;
            clip-path: ellipse(90% 100% at 50% 50%);
        }

        .newsletter-section h3 {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .newsletter-section h3 .black {
            color: #000;
        }

        .newsletter-section p {
            font-size: 1.1rem;
            margin-bottom: 40px;
            color: #333;
        }

        .newsletter-form {
            max-width: 550px;
            margin: 0 auto;
            position: relative;
        }

        .newsletter-form input {
            width: 100%;
            border: none;
            padding: 18px 140px 18px 25px;
            border-radius: 50px;
            font-size: 1rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .newsletter-form button {
            position: absolute;
            right: 5px;
            top: 5px;
            background: #000;
            color: #fff;
            border: none;
            padding: 13px 35px;
            border-radius: 50px;
            font-weight: bold;
            cursor: pointer;
        }

        /* FAQ Section */
        .faq-wrapper {
            
        }

        .faq-item {
            background: #fff;
            border: 2px solid #e5e5e5;
            border-radius: 8px;
            padding: 25px 30px;
            margin-bottom: 15px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .faq-item:hover {
            border-color: var(--primary-yellow);
            background: #fffef7;
        }

        .faq-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .faq-question {
            display: flex;
            align-items: center;
            gap: 15px;
            font-size: 1rem;
            font-weight: 600;
        }

        .faq-number {
            font-weight: bold;
            color: #666;
        }

        .faq-icon {
            font-size: 1.5rem;
            transition: transform 0.3s;
        }

        .faq-item.active .faq-icon {
            transform: rotate(45deg);
        }

        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
            padding-left: 40px;
        }

        .faq-item.active .faq-answer {
            max-height: 200px;
            margin-top: 15px;
            color: #666;
        }

        .faq-contact {
            background: linear-gradient(135deg, #f9f9f9 0%, #fff 100%);
            border-radius: 15px;
            padding: 60px 40px;
            text-align: center;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .question-mark {
            width: 200px;
            height: 200px;
            margin-bottom: 30px;
            position: relative;
        }

        .question-mark img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .faq-contact h4 {
            font-size: 1.5rem;
            margin-bottom: 15px;
            font-weight: bold;
        }

        .faq-contact p {
            color: #666;
            margin-bottom: 25px;
        }

        .ask-btn {
            background: var(--primary-yellow);
            color: #000;
            border: none;
            padding: 12px 35px;
            border-radius: 25px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
        }

        .ask-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255,215,0,0.3);
        }

        /* Footer */
        .footer {
            background: var(--dark-bg);
            color: #fff;
            padding: 60px 0 30px;
        }

        .footer h5 {
            color: var(--primary-yellow);
            font-size: 1.1rem;
            font-weight: bold;
            margin-bottom: 25px;
            text-transform: uppercase;
        }

        .footer-logo {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .footer p {
            color: rgba(255,255,255,0.7);
            font-size: 0.95rem;
            line-height: 1.8;
        }

        .footer ul {
            list-style: none;
            padding: 0;
        }

        .footer ul li {
            margin-bottom: 15px;
        }

        .footer ul li a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer ul li a:hover {
            color: var(--primary-yellow);
        }

        .social-icons {
            display: flex;
            gap: 15px;
            margin-top: 25px;
        }

        .social-icons a {
            width: 40px;
            height: 40px;
            background: var(--primary-yellow);
            color: #000;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            transition: transform 0.3s;
        }

        .social-icons a:hover {
            transform: translateY(-3px);
        }

        .app-buttons img {
            width: 150px;
            margin-bottom: 15px;
            cursor: pointer;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.1);
            margin-top: 50px;
            padding-top: 30px;
            text-align: center;
            color: rgba(255,255,255,0.5);
            font-size: 0.9rem;
        }

        @media (max-width: 1200px) {
            .hero-content h1 {
                font-size: 3rem;
            }

            .section-header h2::after {
                width: 300px;
            }

            .arrivals-slider {
                padding: 40px;
            }

            .slider-image img {
                max-width: 350px;
            }
        }

        @media (max-width: 992px) {
            .hero-content h1 {
                font-size: 2.5rem;
            }

            .hero-product img {
                max-width: 350px;
            }
            
            .section-header h2::after {
                width: 150px;
            }

            .slider-image {
                position: relative;
                right: 0;
                bottom: 0;
                text-align: center;
                margin-top: 30px;
            }

            .product-info-box {
                position: static;
                max-width: 100%;
                margin-top: 20px;
            }

            .arrivals-slider {
                padding: 30px;
            }

            .brand-item {
                font-size: 2rem;
            }

            .cta-banner h2 {
                font-size: 2rem;
            }

            .faq-contact {
                margin-top: 30px;
            }
        }

        @media (max-width: 768px) {
            .hero-section {
                padding: 60px 0 40px;
            }

            .hero-content h1 {
                font-size: 2rem;
            }

            .hero-content > p {
                font-size: 1rem;
            }

            .hero-features .icon-box {
                width: 40px;
                height: 40px;
            }

            .hero-features .icon-box i {
                font-size: 1.2rem;
            }

            .hero-features .feature-text {
                font-size: 0.85rem;
            }

            .section-header {
                flex-wrap: wrap;
            }

            .section-header h2 {
                font-size: 1.5rem;
            }

            .section-header h2::after {
                min-width: 50px;
            }

            .view-all {
                width: 100%;
                margin-top: 10px;
            }

            .brand-slider {
                padding: 20px 0;
                padding-top: 50px;
                padding-bottom: 40px;
            }

            .brand-item {
                font-size: 1.8rem;
            }

            .category-card {
                height: 160px;
            }

            .product-image {
                height: 220px;
            }

            .arrivals-slider {
                padding: 30px 20px;
            }

            .slider-content h2 {
                font-size: 1.8rem;
            }

            .slider-content p {
                font-size: 1rem;
            }

            .newsletter-section {
                clip-path: none;
                padding: 60px 20px;
            }

            .newsletter-section h3 {
                font-size: 2rem;
            }

            .newsletter-form input {
                padding: 15px 20px;
                padding-right: 15px;
                font-size: 0.9rem;
                margin-bottom: 10px;
            }

            .newsletter-form button {
                position: static;
                width: 100%;
                padding: 15px;
                border-radius: 50px;
            }

            .cta-banner {
                padding: 60px 20px;
            }

            .cta-banner h2 {
                font-size: 1.8rem;
            }

            .cta-banner p {
                font-size: 1rem;
            }

            .faq-question {
                font-size: 0.9rem;
            }

            .faq-item {
                padding: 20px 15px;
            }

            .question-mark {
                width: 150px;
                height: 150px;
            }

            .footer {
                padding: 40px 0 20px;
            }

            .navbar-icons {
                gap: 15px;
                margin-top: 15px;
            }
        }

        @media (max-width: 576px) {
            .hero-content h1 {
                font-size: 1.8rem;
            }

            .btn-yellow {
                padding: 12px 30px;
                font-size: 0.9rem;
            }

            .section-header h2 {
                font-size: 1.3rem;
            }

            .brand-item {
                font-size: 1.5rem;
            }

            .category-card {
                height: 140px;
            }

            .product-card {
                margin-bottom: 20px;
            }

            .slider-content h2 {
                font-size: 1.5rem;
            }

            .newsletter-section h3 {
                font-size: 1.8rem;
            }

            .cta-banner h2 {
                font-size: 1.5rem;
            }

            .faq-question span:last-child {
                font-size: 0.85rem;
            }

            .top-banner {
                font-size: 0.75rem;
                padding: 8px 10px;
            }
        }
    </style>
</head>
<body>
    <!-- Top Banner -->
    <div class="top-banner">
        <i class="bi bi-lightning-fill"></i> ZERO HOUR SALE - Get 50% off on all products with free delivery on all orders
    </div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">LOGO</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="#home">HOME</a></li>
                    <li class="nav-item"><a class="nav-link" href="#shop">SHOP</a></li>
                    <li class="nav-item"><a class="nav-link" href="#products">PRODUCTS</a></li>
                    <li class="nav-item"><a class="nav-link" href="#blog">BLOG</a></li>
                </ul>
                <div class="navbar-icons">
                    <i class="bi bi-search"></i>
                    <i class="bi bi-heart"></i>
                    <div class="cart-badge">
                        <i class="bi bi-cart3"></i>
                    </div>
                    <i class="bi bi-person"></i>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="hero-content">
                        <h1>DARE TO<br><span class="yellow-text">BE TACTICAL</span></h1>
                        <p>High quality outdoor gear for the modern adventurer. Durable, dependable gear that's ready for any mission.</p>
                        <button class="btn-yellow">VIEW MORE</button>
                        <div class="hero-features">
                            <div class="feature-item">
                                <div class="icon-box">
                                    <i class="bi bi-shield-check"></i>
                                </div>
                                <div class="feature-text">100% GUARANTEE ON EVERY PURCHASE ONLINE</div>
                            </div>
                            <div class="feature-item">
                                <div class="icon-box">
                                    <i class="bi bi-arrow-repeat"></i>
                                </div>
                                <div class="feature-text">30 DAYS RETURN POLICY & EASY RETURNS AVAILABLE</div>
                            </div>
                            <div class="feature-item">
                                <div class="icon-box">
                                    <i class="bi bi-star-fill"></i>
                                </div>
                                <div class="feature-text">OVER 10,000+ 5-STAR CUSTOMER REVIEWS</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-product">
                        <img src="https://images.unsplash.com/photo-1622290147457-8da650c0b70d?w=500&h=600&fit=crop" alt="Tactical Backpack">
                        <div class="product-info-box">
                            <h4>Tactical Backpack</h4>
                            <p>Military Grade • Waterproof • 40L Capacity</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Brand Slider -->
    <div class="brand-slider">
        <div class="container">
            <div class="brands">
                <div class="brand-item">⚡</div>
                <div class="brand-item">👕</div>
                <div class="brand-item">✓</div>
                <div class="brand-item">⚙</div>
                <div class="brand-item">✈</div>
            </div>
        </div>
    </div>

    <!-- Categories -->
    <div class="container">
        <div class="section-header">
            <h2><span class="yellow">CATEGORIES</span></h2>
        </div>
        
        <div class="row">
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="category-card">
                    <img src="https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=400&h=300&fit=crop" alt="Clothing">
                    <div class="category-overlay">
                        <h3>CLOTHING</h3>
                        <p>SHOP NOW →</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="category-card">
                    <img src="https://images.unsplash.com/photo-1542219550-37153d387c27?w=400&h=300&fit=crop" alt="Footwear">
                    <div class="category-overlay">
                        <h3>FOOTWEAR</h3>
                        <p>SHOP NOW →</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="category-card">
                    <img src="https://images.unsplash.com/photo-1622290147457-8da650c0b70d?w=400&h=300&fit=crop" alt="Backpacks">
                    <div class="category-overlay">
                        <h3>BACKPACKS</h3>
                        <p>SHOP NOW →</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="category-card">
                    <img src="https://images.unsplash.com/photo-1588850561407-ed78c282e89b?w=400&h=300&fit=crop" alt="Headwear">
                    <div class="category-overlay">
                        <h3>HEADWEAR</h3>
                        <p>SHOP NOW →</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="category-card">
                    <img src="https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?w=400&h=300&fit=crop" alt="Camping">
                    <div class="category-overlay">
                        <h3>CAMPING & HIKING</h3>
                        <p>SHOP NOW →</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="category-card">
                    <img src="https://images.unsplash.com/photo-1545289414-1c3d2611ade8?w=400&h=300&fit=crop" alt="Fishing">
                    <div class="category-overlay">
                        <h3>FISHING TOOLS</h3>
                        <p>SHOP NOW →</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="category-card">
                    <img src="https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=400&h=300&fit=crop" alt="Belts">
                    <div class="category-overlay">
                        <h3>BELCHES & BAGS</h3>
                        <p>SHOP NOW →</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="category-card">
                    <img src="https://images.unsplash.com/photo-1523293182086-7651a899d37f?w=400&h=300&fit=crop" alt="Accessories">
                    <div class="category-overlay">
                        <h3>ACCESSORIES</h3>
                        <p>SHOP NOW →</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="category-card">
                    <img src="https://images.unsplash.com/photo-1524805444758-089113d48a6d?w=400&h=300&fit=crop" alt="Watches">
                    <div class="category-overlay">
                        <h3>WATCHES</h3>
                        <p>SHOP NOW →</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="category-card">
                    <img src="https://images.unsplash.com/photo-1511499767150-a48a237f0083?w=400&h=300&fit=crop" alt="Eyewear">
                    <div class="category-overlay">
                        <h3>EYEWEAR</h3>
                        <p>SHOP NOW →</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="category-card">
                    <img src="https://images.unsplash.com/photo-1603899122634-f086ca5f5ddd?w=400&h=300&fit=crop" alt="Tactical Gear">
                    <div class="category-overlay">
                        <h3>TACTICAL GEAR</h3>
                        <p>SHOP NOW →</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="category-card">
                    <img src="https://images.unsplash.com/photo-1593078165881-000296c82a7e?w=400&h=300&fit=crop" alt="Tactical Knife">
                    <div class="category-overlay">
                        <h3>TACTICAL KNIFE</h3>
                        <p>SHOP NOW →</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Discounted Products -->
        <div class="section-header">
            <h2><span class="yellow">DISCOUNTED</span> PRODUCTS</h2>
            <a href="#" class="view-all">VIEW ALL →</a>
        </div>

        <div class="row">
            <div class="col-lg-3 col-md-6">
                <div class="product-card">
                    <span class="discount-badge">25% OFF</span>
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1622290147457-8da650c0b70d?w=300&h=300&fit=crop" alt="Backpack">
                    </div>
                    <div class="product-info">
                        <div class="product-stars">★★★★★</div>
                        <div class="product-title">Tactical Backpack Military Assault Pack</div>
                        <div class="product-price">14,400 KD</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="product-card">
                    <span class="discount-badge">25% OFF</span>
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1622290147457-8da650c0b70d?w=300&h=300&fit=crop" alt="Backpack">
                    </div>
                    <div class="product-info">
                        <div class="product-stars">★★★★★</div>
                        <div class="product-title">Tactical Backpack Military Assault Pack</div>
                        <div class="product-price">14,400 KD</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="product-card">
                    <span class="discount-badge">25% OFF</span>
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1622290147457-8da650c0b70d?w=300&h=300&fit=crop" alt="Backpack">
                    </div>
                    <div class="product-info">
                        <div class="product-stars">★★★★★</div>
                        <div class="product-title">Tactical Backpack Military Assault Pack</div>
                        <div class="product-price">14,400 KD</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="product-card">
                    <span class="discount-badge">25% OFF</span>
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1622290147457-8da650c0b70d?w=300&h=300&fit=crop" alt="Backpack">
                    </div>
                    <div class="product-info">
                        <div class="product-stars">★★★★★</div>
                        <div class="product-title">Tactical Backpack Military Assault Pack</div>
                        <div class="product-price">14,400 KD</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="product-card">
                    <span class="discount-badge">25% OFF</span>
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1622290147457-8da650c0b70d?w=300&h=300&fit=crop" alt="Backpack">
                    </div>
                    <div class="product-info">
                        <div class="product-stars">★★★★★</div>
                        <div class="product-title">Tactical Backpack Military Assault Pack</div>
                        <div class="product-price">14,400 KD</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- New Arrivals Slider -->
    <div class="container arrivals-section">
        <div class="arrivals-slider">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <div class="slider-content">
                        <span class="new-badge">NEW ARRIVALS</span>
                        <h2>Tactical Backpacks Military Assault Bags</h2>
                        <p>Engineered for harsh conditions. Military-grade materials for maximum durability. Built to last through any adventure.</p>
                        <button class="btn-yellow">VIEW NOW</button>
                        <div class="slider-dots">
                            <div class="dot active"></div>
                            <div class="dot"></div>
                            <div class="dot"></div>
                            <div class="dot"></div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="slider-image">
                        <img src="https://images.unsplash.com/photo-1622290147457-8da650c0b70d?w=400&h=500&fit=crop" alt="Tactical Backpack">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Best Selling -->
        <div class="section-header">
            <h2><span class="yellow">BEST</span> SELLING</h2>
            <a href="#" class="view-all">VIEW ALL →</a>
        </div>

        <div class="row">
            <div class="col-lg-3 col-md-6">
                <div class="product-card">
                    <span class="discount-badge">HOT</span>
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1622290147457-8da650c0b70d?w=300&h=300&fit=crop" alt="Backpack">
                    </div>
                    <div class="product-info">
                        <div class="product-stars">★★★★★</div>
                        <div class="product-title">Tactical Backpack Military Assault</div>
                        <div class="product-price">14,400 KD</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="product-card">
                    <span class="discount-badge">HOT</span>
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1551028719-00167b16eac5?w=300&h=300&fit=crop" alt="Jacket">
                    </div>
                    <div class="product-info">
                        <div class="product-stars">★★★★★</div>
                        <div class="product-title">Men's Solid Full Zip Fleece Jacket</div>
                        <div class="product-price">14,400 KD</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="product-card">
                    <span class="discount-badge">HOT</span>
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1513506003901-1e6a229e2d15?w=300&h=300&fit=crop" alt="Flashlight">
                    </div>
                    <div class="product-info">
                        <div class="product-stars">★★★★★</div>
                        <div class="product-title">Combat Flashlight Lumens</div>
                        <div class="product-price">14,400 KD</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="product-card">
                    <span class="discount-badge">HOT</span>
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1593078165881-000296c82a7e?w=300&h=300&fit=crop" alt="Knife">
                    </div>
                    <div class="product-info">
                        <div class="product-stars">★★★★★</div>
                        <div class="product-title">Tactical Folding Survival Knife</div>
                        <div class="product-price">14,400 KD</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Blog Section -->
        <div class="section-header">
            <h2><span class="yellow">OUR</span> BLOGS</h2>
            <a href="#" class="view-all">VIEW ALL →</a>
        </div>

        <div class="row">
            <div class="col-lg-3 col-md-6">
                <div class="blog-card">
                    <div class="blog-image">
                        <img src="https://images.unsplash.com/photo-1622290147457-8da650c0b70d?w=400&h=300&fit=crop" alt="Blog 1">
                        <span class="blog-badge">GEAR</span>
                    </div>
                    <div class="blog-content">
                        <h5>WHY TACKMAN?</h5>
                        <p>Discover why thousands choose our tactical gear for their adventures and missions.</p>
                        <div class="blog-meta">
                            <span><i class="bi bi-person"></i> Admin</span>
                            <span><i class="bi bi-chat"></i> 23</span>
                            <span><i class="bi bi-heart"></i> 142</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="blog-card">
                    <div class="blog-image">
                        <img src="https://images.unsplash.com/photo-1542219550-37153d387c27?w=400&h=300&fit=crop" alt="Blog 2">
                        <span class="blog-badge">TIPS</span>
                    </div>
                    <div class="blog-content">
                        <h5>READY FOR THE FIELD?</h5>
                        <p>Essential tips for preparing your tactical gear for any mission or adventure.</p>
                        <div class="blog-meta">
                            <span><i class="bi bi-person"></i> Admin</span>
                            <span><i class="bi bi-chat"></i> 45</span>
                            <span><i class="bi bi-heart"></i> 238</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="blog-card">
                    <div class="blog-image">
                        <img src="https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?w=400&h=300&fit=crop" alt="Blog 3">
                        <span class="blog-badge">GUIDE</span>
                    </div>
                    <div class="blog-content">
                        <h5>COMBAT TO STREETWEAR</h5>
                        <p>How military fashion influenced modern street style and everyday wear.</p>
                        <div class="blog-meta">
                            <span><i class="bi bi-person"></i> Admin</span>
                            <span><i class="bi bi-chat"></i> 67</span>
                            <span><i class="bi bi-heart"></i> 456</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="blog-card">
                    <div class="blog-image">
                        <img src="https://images.unsplash.com/photo-1622290147457-8da650c0b70d?w=400&h=300&fit=crop" alt="Blog 4">
                        <span class="blog-badge">GEAR</span>
                    </div>
                    <div class="blog-content">
                        <h5>WHY TACKMAN?</h5>
                        <p>Quality, durability, and performance in every product we offer to our customers.</p>
                        <div class="blog-meta">
                            <span><i class="bi bi-person"></i> Admin</span>
                            <span><i class="bi bi-chat"></i> 89</span>
                            <span><i class="bi bi-heart"></i> 523</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- CTA Banner -->
        <div class="cta-banner">
            <h2>DO YOU DARE<br><span class="yellow">TO BE TACTICAL?</span></h2>
            <p>Join thousands of satisfied customers who trust our gear for their adventures</p>
            <button class="btn-yellow">SHOP NOW</button>
        </div>
    </div>

    <!-- Newsletter - Curved Section -->
    <div class="newsletter-wrapper">
        <div class="newsletter-section">
            <div class="container">
                <h3>Stay In <span class="black">touch</span></h3>
                <p>Enter your email to receive the latest updates and offers</p>
                <div class="newsletter-form">
                    <input type="email" placeholder="Enter your email">
                    <button>SUBSCRIBE</button>
                </div>
            </div>
        </div>
    </div>

    <!-- FAQ Section -->
    <div class="container faq-wrapper">
        <div class="section-header">
            <h2><span class="yellow">FREQUENTLY ASKED</span> QUESTIONS</h2>
            <a href="#" class="view-all">VIEW ALL →</a>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="faq-item" onclick="toggleFAQ(this)">
                    <div class="faq-header">
                        <div class="faq-question">
                            <span class="faq-number">01</span>
                            <span>WHAT IS TRACKHAWK AND WHAT MAKE IT GOT?</span>
                        </div>
                        <i class="bi bi-plus-circle faq-icon"></i>
                    </div>
                    <div class="faq-answer">
                        <p>TrackhawkIs a premium tactical gear brand offering military-grade equipment designed for outdoor enthusiasts, law enforcement, and military personnel. Our products combine durability with functionality.</p>
                    </div>
                </div>
                <div class="faq-item" onclick="toggleFAQ(this)">
                    <div class="faq-header">
                        <div class="faq-question">
                            <span class="faq-number">02</span>
                            <span>WHAT TYPE OF PRODUCTS ARE INCLUDED?</span>
                        </div>
                        <i class="bi bi-plus-circle faq-icon"></i>
                    </div>
                    <div class="faq-answer">
                        <p>We offer a wide range including tactical backpacks, clothing, footwear, camping gear, knives, accessories, and more. All products are tested for extreme conditions.</p>
                    </div>
                </div>
                <div class="faq-item" onclick="toggleFAQ(this)">
                    <div class="faq-header">
                        <div class="faq-question">
                            <span class="faq-number">03</span>
                            <span>HOW LONG IT TAKE FOR ORDER TO GET SHIPPED?</span>
                        </div>
                        <i class="bi bi-plus-circle faq-icon"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Orders are typically processed within 1-2 business days and shipped via standard delivery (3-5 days) or express shipping (1-2 days) depending on your selection.</p>
                    </div>
                </div>
                <div class="faq-item" onclick="toggleFAQ(this)">
                    <div class="faq-header">
                        <div class="faq-question">
                            <span class="faq-number">04</span>
                            <span>IS THERE AN EXCHANGE OFFER?</span>
                        </div>
                        <i class="bi bi-plus-circle faq-icon"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Yes, we offer free exchanges within 30 days of purchase. Products must be unused and in original packaging with all tags attached.</p>
                    </div>
                </div>
                <div class="faq-item" onclick="toggleFAQ(this)">
                    <div class="faq-header">
                        <div class="faq-question">
                            <span class="faq-number">05</span>
                            <span>WHAT IS CRITERIA FOR RETURN A PRODUCT?</span>
                        </div>
                        <i class="bi bi-plus-circle faq-icon"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Products can be returned within 30 days if they are unused, unwashed, and in original condition with tags. Refunds are processed within 5-7 business days.</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="faq-contact">
                    <div class="question-mark">
                        <svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="100" cy="100" r="90" fill="#f0f0f0"/>
                            <circle cx="100" cy="100" r="70" fill="#e0e0e0"/>
                            <text x="100" y="130" font-size="100" font-weight="bold" fill="#FFD700" text-anchor="middle">?</text>
                        </svg>
                    </div>
                    <h4>Any Question?</h4>
                    <p>Feel free to reach us for any inquiries</p>
                    <button class="ask-btn">ASK QUESTION</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="footer-logo">LOGO</div>
                    <p>Tactical gear and outdoor equipment for the modern adventurer. Quality you can trust.</p>
                    <div class="social-icons">
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-twitter"></i></a>
                        <a href="#"><i class="bi bi-instagram"></i></a>
                        <a href="#"><i class="bi bi-youtube"></i></a>
                        <a href="#"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>QUICK LINKS</h5>
                    <ul>
                        <li><a href="#">About Us</a></li>
                        <li><a href="#">Contact Us</a></li>
                        <li><a href="#">Products</a></li>
                        <li><a href="#">Login / Register</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>HELP LINK</h5>
                    <ul>
                        <li><a href="#">Shipping Information</a></li>
                        <li><a href="#">Returns & Exchanges</a></li>
                        <li><a href="#">Terms & Conditions</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">FAQs</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>DOWNLOAD APP</h5>
                    <p>Get 15% discount on your first order</p>
                    <div class="app-buttons">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/3/3c/Download_on_the_App_Store_Badge.svg" alt="App Store">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg" alt="Google Play">
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 Tactical Gear Store. All Rights Reserved. Designed by Yourself</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleFAQ(element) {
            const isActive = element.classList.contains('active');
            
            // Close all FAQs
            document.querySelectorAll('.faq-item').forEach(item => {
                item.classList.remove('active');
            });
            
            // Open clicked FAQ if it wasn't active
            if (!isActive) {
                element.classList.add('active');
            }
        }

        // Slider dots functionality
        document.querySelectorAll('.dot').forEach((dot, index) => {
            dot.addEventListener('click', function() {
                document.querySelectorAll('.dot').forEach(d => d.classList.remove('active'));
                this.classList.add('active');
            });
        });
    </script>
</body>
</html>