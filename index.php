<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/lib/helpers.php';
require_once __DIR__ . '/lib/banner.php';
require_once __DIR__ . '/config/jwt.php';

$pageTitle = 'Careygo Logistics - Courier, Cargo and Delivery Services';
$metaDescription = 'Careygo provides domestic courier, express delivery, ecommerce shipping, B2B logistics, cargo, packing, tracking, and courier rate estimates across India.';
$metaKeywords = 'Careygo, courier service, logistics, cargo delivery, domestic courier, ecommerce shipping, express delivery, shipment tracking, courier rate calculator';
$canonicalUrl = SITE_URL . '/';

$homeBanners = banner_published($pdo);
$homeBannerCount = count($homeBanners);

require_once 'includes/header.php';
?>

    <!-- ===== HERO SECTION ===== -->
    <section class="hero-section hero-carousel position-relative d-flex align-items-center" id="home" data-hero-carousel data-slide-count="<?= (int) $homeBannerCount ?>">
        <?php foreach ($homeBanners as $index => $homeBanner): ?>
        <?php
            $buttonUrl = (string) ($homeBanner['button_url'] ?: '#enquiryModal');
            $isModalButton = banner_is_modal_url($buttonUrl);
        ?>
        <?php $bannerImageUrl = banner_image_url($homeBanner['image_path'] ?? null); ?>
        <?php
            $hasBannerContent = trim((string) ($homeBanner['eyebrow'] ?? '')) !== ''
                || trim((string) ($homeBanner['title'] ?? '')) !== ''
                || trim((string) ($homeBanner['button_text'] ?? '')) !== '';
            $hideMobileContent = !empty($homeBanner['hide_mobile_content']);
            $slideClasses = [
                'hero-slide',
                $index === 0 ? 'is-active' : '',
                $hasBannerContent ? 'hero-slide-has-content' : '',
                ($hasBannerContent && !$hideMobileContent) ? 'hero-slide-has-mobile-content' : '',
                $hideMobileContent ? 'hero-slide-hide-mobile-content' : '',
            ];
        ?>
        <div class="<?= h(trim(implode(' ', array_filter($slideClasses)))) ?>" data-hero-slide="<?= (int) $index ?>" data-bg="<?= h($bannerImageUrl) ?>"<?= $index === 0 ? ' style="background-image: url(\'' . h($bannerImageUrl) . '\');"' : '' ?>>
            <?php if ($hasBannerContent): ?>
            <div class="container position-relative z-1 text-white">
                <div class="row">
                    <div class="col-lg-9 col-xl-8 hero-content">
                        <?php if (!empty($homeBanner['eyebrow'])): ?>
                        <div class="hero-label rounded-pill">
                            <?= h($homeBanner['eyebrow']) ?>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($homeBanner['title'])): ?>
                        <h1 class="hero-title fw-bold text-white">
                            <?= h($homeBanner['title']) ?>
                        </h1>
                        <?php endif; ?>
                        <?php if (!empty($homeBanner['button_text'])): ?>
                        <div class="hero-btn-container">
                            <a href="<?= h($buttonUrl) ?>" class="btn btn-primary-custom" <?= $isModalButton ? 'data-bs-toggle="modal" data-bs-target="' . h($buttonUrl) . '"' : '' ?>>
                                <?= h($homeBanner['button_text']) ?>
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>

        <?php if ($homeBannerCount > 1): ?>
        <div class="hero-carousel-controls">
            <button type="button" class="hero-carousel-arrow" data-hero-prev aria-label="Previous banner">
                <i class="bi bi-chevron-left"></i>
            </button>
            <button type="button" class="hero-carousel-arrow" data-hero-next aria-label="Next banner">
                <i class="bi bi-chevron-right"></i>
            </button>
        </div>
        <div class="hero-carousel-dots" aria-label="Banner slides">
            <?php foreach ($homeBanners as $index => $_homeBanner): ?>
            <button type="button"
                class="hero-carousel-dot <?= $index === 0 ? 'is-active' : '' ?>"
                data-hero-dot="<?= (int) $index ?>"
                aria-label="Go to banner <?= (int) $index + 1 ?>"
                aria-current="<?= $index === 0 ? 'true' : 'false' ?>"></button>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </section>

    <style>
    .hero-carousel {
        background-image: none !important;
        overflow: hidden;
    }
    .hero-carousel::before {
        display: none;
    }
    .hero-slide {
        align-items: center;
        background-position: right center;
        background-repeat: no-repeat;
        background-size: cover;
        display: flex;
        inset: 0;
        opacity: 0;
        pointer-events: none;
        position: absolute;
        transform: scale(1);
        transition: opacity 1200ms ease-in-out, transform 6500ms linear;
        will-change: opacity, transform;
        z-index: 1;
    }
    .hero-slide::before {
        content: none;
    }
    .hero-slide-has-content::before {
        background: linear-gradient(90deg, rgba(5, 16, 45, 0.48) 0%, rgba(5, 16, 45, 0.22) 46%, rgba(5, 16, 45, 0.04) 100%);
        content: '';
        height: 100%;
        left: 0;
        pointer-events: none;
        position: absolute;
        top: 0;
        width: 100%;
        z-index: 1;
    }
    .hero-slide.is-active {
        opacity: 1;
        pointer-events: auto;
        transform: scale(1.035);
        z-index: 3;
    }
    .hero-slide .container {
        position: relative;
        width: 100%;
        z-index: 2;
    }
    @media (min-width: 768px) {
        .hero-carousel .hero-content {
            padding-left: 74px !important;
            flex: 0 0 min(900px, 68vw) !important;
            max-width: min(900px, 68vw) !important;
            width: min(900px, 68vw) !important;
        }
        .hero-carousel .hero-title {
            font-size: 2.75rem !important;
            line-height: 1.1 !important;
            max-width: 900px;
        }
    }
    .hero-slide .hero-label,
    .hero-slide .hero-title,
    .hero-slide .hero-btn-container {
        opacity: 1;
        transform: none;
        transition: none;
    }
    .hero-slide .hero-label,
    .hero-slide .hero-title {
        text-shadow: 0 3px 12px rgba(0, 0, 0, 0.55);
    }
    .hero-slide .hero-title {
        filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.35));
    }
    .hero-slide.is-active .hero-label {
        opacity: 1;
        transform: none;
    }
    .hero-slide.is-active .hero-title {
        opacity: 1;
        transform: none;
    }
    .hero-slide.is-active .hero-btn-container {
        opacity: 1;
        transform: none;
    }
    .hero-carousel-controls {
        align-items: center;
        inset: 50% 18px auto 18px;
        display: flex;
        justify-content: space-between;
        opacity: 1;
        position: absolute;
        transform: translateY(-50%);
        transition: opacity 0.2s ease, transform 0.2s ease;
        z-index: 6;
        pointer-events: none;
    }
    .hero-carousel-arrow {
        align-items: center;
        background: #fff;
        border: 1px solid #dbe2ee;
        border-radius: 50%;
        color: #001A93;
        display: inline-flex;
        height: 30px;
        justify-content: center;
        transition: all 0.2s ease;
        width: 30px;
        pointer-events: auto;
    }
    .hero-carousel-arrow i {
        font-size: 14px;
        line-height: 1;
    }
    .hero-carousel-arrow:hover {
        background: #001A93;
        color: #fff;
    }
    .hero-carousel-dots {
        align-items: center;
        bottom: 18px;
        display: flex;
        gap: 8px;
        justify-content: center;
        left: 50%;
        position: absolute;
        transform: translateX(-50%);
        z-index: 7;
    }
    .hero-carousel-dot {
        width: 8px;
        height: 8px;
        border: 1px solid rgba(255, 255, 255, 0.9);
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.45);
        padding: 0;
        transition: width 0.2s ease, background-color 0.2s ease, border-color 0.2s ease;
    }
    .hero-carousel-dot.is-active {
        width: 22px;
        border-radius: 999px;
        background: #ffffff;
        border-color: #ffffff;
    }
    @media (max-width: 767.98px) {
        .hero-carousel::before {
            display: none;
        }
        .hero-slide {
            background-position: center center;
        }
        .hero-carousel .hero-content {
            padding: 12px 20px !important;
        }
        .hero-slide-has-content::before {
            content: none;
        }
        .hero-slide-has-mobile-content::before {
            background: linear-gradient(180deg, rgba(5, 16, 45, 0.4) 0%, rgba(5, 16, 45, 0.24) 55%, rgba(5, 16, 45, 0.12) 100%);
            content: '';
        }
        .hero-carousel-controls {
            display: none;
        }
        .hero-slide-hide-mobile-content .hero-content {
            display: none !important;
        }
        .hero-carousel-arrow {
            height: 34px;
            width: 34px;
        }
        .hero-carousel-dots {
            bottom: 8px;
            gap: 6px;
        }
        .hero-carousel-dot {
            width: 7px;
            height: 7px;
        }
        .hero-carousel-dot.is-active {
            width: 18px;
        }
    }
    </style>

    <script>
    (function () {
        const carousel = document.querySelector('[data-hero-carousel]');
        if (!carousel) return;

        const slides = Array.from(carousel.querySelectorAll('[data-hero-slide]'));
        const prev = carousel.querySelector('[data-hero-prev]');
        const next = carousel.querySelector('[data-hero-next]');
        const dots = Array.from(carousel.querySelectorAll('[data-hero-dot]'));
        if (slides.length <= 1) return;

        let current = 0;
        let timer = null;
        const intervalMs = 5000;

        function loadSlide(slide) {
            if (!slide || slide.dataset.loaded === '1') return;
            slide.style.backgroundImage = 'url("' + slide.dataset.bg.replace(/"/g, '\\"') + '")';
            slide.dataset.loaded = '1';
        }

        function showSlide(index) {
            current = (index + slides.length) % slides.length;
            loadSlide(slides[current]);
            loadSlide(slides[(current + 1) % slides.length]);
            slides.forEach((slide, slideIndex) => {
                slide.classList.toggle('is-active', slideIndex === current);
            });
            dots.forEach((dot, dotIndex) => {
                const isActive = dotIndex === current;
                dot.classList.toggle('is-active', isActive);
                dot.setAttribute('aria-current', isActive ? 'true' : 'false');
            });
        }

        function stopAuto() {
            if (timer) {
                clearInterval(timer);
                timer = null;
            }
        }

        function startAuto() {
            stopAuto();
            timer = setInterval(() => showSlide(current + 1), intervalMs);
        }

        prev?.addEventListener('click', () => {
            showSlide(current - 1);
            startAuto();
        });

        next?.addEventListener('click', () => {
            showSlide(current + 1);
            startAuto();
        });

        dots.forEach((dot) => {
            dot.addEventListener('click', () => {
                showSlide(Number(dot.dataset.heroDot || 0));
                startAuto();
            });
        });

        carousel.addEventListener('mouseenter', stopAuto);
        carousel.addEventListener('mouseleave', startAuto);
        carousel.addEventListener('focusin', stopAuto);
        carousel.addEventListener('focusout', startAuto);

        showSlide(0);
        startAuto();
    })();
    </script>

    <?php
    $homeServices = [
        [
            'title' => 'Domestic Courier',
            'description' => 'Fast and reliable courier delivery across India with secure handling and tracking support.',
            'image' => 'assets/images/Courier Services.jpg',
        ],
        [
            'title' => 'International Courier',
            'description' => 'Worldwide shipping solutions with customs support, safe transit, and timely delivery.',
            'image' => 'assets/images/International Courier.jpg',
        ],
        [
            'title' => 'Premium Express Service',
            'description' => 'Priority express delivery service for urgent, valuable, and time-sensitive shipments.',
            'image' => 'assets/images/Premium Express Services.jpg',
        ],
        [
            'title' => 'eCommerce Courier',
            'description' => 'Reliable eCommerce shipping with fast delivery and smooth last-mile logistics support.',
            'image' => 'assets/images/E-Commerce.jpg',
        ],
        [
            'title' => 'Pay on Delivery For Online Sellers',
            'description' => 'Secure COD services with timely remittance and hassle-free payment collection support.',
            'image' => 'assets/images/Cash on Delivery - COD.jpeg',
        ],
        [
            'title' => 'Online Sellers',
            'description' => 'Dedicated courier solutions for online sellers with COD and nationwide delivery services.',
            'image' => 'assets/images/Online Sellers - D2C.jpg',
        ],
        [
            'title' => 'Economic Domestic Express Service',
            'description' => 'Quick and affordable express courier service for regular time-bound deliveries.',
            'image' => 'assets/images/Express Services.jpeg',
        ],
        [
            'title' => 'B2B Express – Delivery Date Guarantee',
            'description' => 'Efficient logistics solutions for corporate, industrial, and commercial shipment requirements.',
            'image' => 'assets/images/Business to Business - B2B.jpeg',
        ],
        [
            'title' => 'Reverse Pickup All Over India',
            'description' => 'Easy reverse pickup service for returns, exchanges, and product collection from customers.',
            'image' => 'assets/images/Reverse Pickup.jpg',
        ],
        [
            'title' => 'International Airport-to-Airport Cargo',
            'description' => 'Fast airport-to-airport cargo solutions for urgent international commercial shipments.',
            'image' => 'assets/images/International - Airport to Airport.jpg',
        ],
        [
            'title' => 'Last Mile Delivery',
            'description' => 'Reliable and efficient last-mile delivery solutions, ensuring shipments reach customers safely and on time. We provide seamless doorstep delivery with real-time tracking and professional handling, creating a smooth and satisfying delivery experience.',
            'image' => 'assets/images/last-mile-delivery.webp',
        ],
        [
            'title' => 'Complete Packaging Solutions',
            'description' => 'Professional packing solutions ensuring safe, secure, and damage-free transportation.',
            'image' => 'assets/images/Packaging Solutions.jpg',
        ],
    ];
    ?>

    <!-- ===== ABOUT / DELIVERY SECTION ===== -->
    <section class="about-section position-relative" id="about-us">
        <div class="container position-relative z-1 mb-lg-5 pt-0">
            <div class="row align-items-stretch g-4">
                <!-- Left Side: Image -->
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <img src="assets/images/about-careygo.webp" alt="Careygo air and road logistics"
                        class="img-fluid w-100 shadow-sm h-100" style="object-fit: cover; border-radius: 30px;" loading="lazy" decoding="async">
                </div>

                <!-- Right Side: Content -->
                <div class="col-lg-6 position-relative">
                    <div class="position-relative z-2 bg-white h-100 d-flex flex-column justify-content-center shadow-sm p-4 p-lg-5"
                        style="border-radius: 30px;">
                        <div>
                            <h6 class="text-primary-custom fw-bold text-uppercase mb-3"
                                style="font-size: 13px; letter-spacing: 1px;">ABOUT CAREYGO</h6>
                            <h2 class="fw-bold mb-4 text-dark about-heading">
                                CAREYGO – Your Logistics Partner for Time-Critical &amp; Industrial Shipments.
                            </h2>
                            <p class="text-muted mb-3 about-desc" style="max-width: 95%;">
                                CAREYGO is an integrated logistics solutions provider offering reliable domestic and international courier, cargo and freight forwarding services. We specialize in B2B logistics and time-critical shipments, serving industries such as automotive, engineering, manufacturing, defence, aerospace, electronics and e-commerce.
                            </p>
                            <p class="text-muted mb-3 about-desc" style="max-width: 95%;">
                                Backed by a pan-India network of logistics partners and warehousing facilities in Gujarat and Maharashtra, we are committed to timely deliveries, competitive rates, safe handling of valuable cargo and responsive customer support. Our delivery-date commitment, supported by a proportionate freight refund for eligible delayed shipments, reflects our focus on accountability and reliability.
                            </p>
                            <p class="text-muted mb-5 about-desc" style="max-width: 95%;">
                                Led by a founder with 27 years of industry and leadership experience, CAREYGO combines domain expertise with a customer-first approach to deliver dependable logistics solutions.
                            </p>
                            <div class="about-capabilities">
                                <div class="about-capability">
                                    <img src="assets/images/ab-1.webp" alt="" loading="lazy">
                                    <div><h3>Domestic &amp; International</h3><p>Courier and cargo solutions</p></div>
                                </div>
                                <div class="about-capability">
                                    <img src="assets/images/ab-2.webp" alt="" loading="lazy">
                                    <div><h3>B2B Air Cargo</h3><p>Time-sensitive shipments</p></div>
                                </div>
                                <div class="about-capability">
                                    <img src="assets/images/ab-3.webp" alt="" loading="lazy">
                                    <div><h3>Freight Forwarding</h3><p>Air and sea freight</p></div>
                                </div>
                                <div class="about-capability">
                                    <img src="assets/images/ab-4.webp" alt="" loading="lazy">
                                    <div><h3>Warehousing</h3><p>Gujarat and Maharashtra</p></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== SERVICES SECTION ===== -->
    <section class="services-section" id="services">
        <div class="container">
                <div class="services-intro text-center pt-2 mb-4">
                    <h6 class="text-primary-custom text-uppercase mb-3"
                        style="font-family: 'Montserrat', sans-serif; font-weight: 700; font-size: 13px; letter-spacing: 0.5px;">
                        OUR SERVICES</h6>
                    <h2 class="fw-bold mb-4"
                        style="font-family: 'Montserrat', sans-serif; font-size: 42px; color: #1a1a1a; line-height: 1.15; letter-spacing: -1px;">
                        Business Verticals
                    </h2>
                </div>

            <div class="row g-4">
                <?php foreach ($homeServices as $service): ?>
                <div class="col-lg-3 col-md-6 col-12">
                    <div class="service-card h-100 text-center">
                        <div class="service-img-wrapper mb-3">
                            <img src="<?= h($service['image']) ?>" alt="<?= h($service['title']) ?>"
                                class="img-fluid rounded-3" loading="lazy" decoding="async">
                        </div>
                        <h4 class="service-title h6 fw-bold mb-3 text-primary-custom"><?= h($service['title']) ?></h4>
                        <p class="service-desc text-muted mb-0">
                            <?= h($service['description']) ?>
                        </p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ===== WHY CHOOSE US SECTION ===== -->
    <section class="why-choose-section position-relative" id="our-network">
        <div class="container position-relative z-1">
            <!-- Section Header (Left Aligned) -->
            <div class="row mb-3">
                <div class="col-lg-8">
                    <h6 class="text-primary-custom text-uppercase mb-3"
                        style="font-family: 'Montserrat', sans-serif; font-weight: 700; font-size: 13px; letter-spacing: 1px;">
                        VALUE PROPOSITION</h6>
                    <h2 class="fw-bold mb-2 section-heading"
                        style="color: #2D3748; font-family: 'Montserrat', sans-serif; font-size: 40px; line-height: 1.25; letter-spacing: -0.5px;">
                        Why Choose <span class="text-primary-custom" style="color: #001A93 !important;">CAREYGO<sup
                                class="trademark-sup" style="font-size: 0.35em;">&trade;</sup></span><br>as Your
                        Logistics Partner
                    </h2>
                </div>
            </div>

            <div class="why-capabilities">
                <article class="why-capability"><img src="assets/images/WC-1.webp" alt="" loading="lazy"><div><h3>Startup Founder's Qualification, Leadership Experience, and Global Exposure</h3><p>The founder is a Mechanical Engineer and an IIM Calcutta alumnus, bringing 27 years of professional experience in the automotive industry, engineering leadership and business management.</p></div></article>
                <article class="why-capability"><img src="assets/images/WC-2.webp" alt="" loading="lazy"><div><h3>On-Time Delivery Commitment with Money-Back Guarantee for Premium Shipments</h3><p>Freight charges will be refunded in proportion to the delivery delay. Fast and reliable logistics you can trust.</p></div></article>
                <article class="why-capability"><img src="assets/images/WC-4.webp" alt="" loading="lazy"><div><h3>Specialised Handling for Fragile &amp; Valuable Cargo</h3><p>We provide careful handling, appropriate packaging and additional protection to minimise the risk of transit damage.</p></div></article>
                <article class="why-capability"><img src="assets/images/WC-3.webp" alt="" loading="lazy"><div><h3>Our Commitment for the Delivery Date, We Pay for the Delay</h3><p>We commit to a definite delivery date for every eligible shipment. If we miss the committed date, we refund a proportionate amount of the freight charges based on the delay.</p></div></article>
                <article class="why-capability"><img src="assets/images/WC-5.webp" alt="" loading="lazy"><div><h3>Competitive Domestic &amp; International Freight Rates</h3><p>Our established network of domestic and international freight forwarding partners enables us to offer competitive rates while maintaining reliable service standards.</p></div></article>
                <article class="why-capability"><img src="assets/images/WC-6.webp" alt="" loading="lazy"><div><h3>Daily Tracking Dashboard &amp; Dedicated Customer Support</h3><p>Stay updated on your shipment status through our easy-to-use tracking dashboard. Our dedicated support team is always available to assist you.</p></div></article>
            </div>
        </div>
    </section>

    <!-- ===== CONTACT US SECTION ===== -->
    <section class="contact-section position-relative" id="contact-us">
        <div class="container position-relative z-1">
            <div class="row align-items-stretch g-4">
                <div class="col-lg-7">
                    <div class="contact-form-panel h-100">
                        <h6 class="text-primary-custom fw-bold text-uppercase mb-3 contact-eyebrow">CONTACT US</h6>
                        <h2 class="fw-bold mb-3 text-dark contact-heading">
                            Let us handle your next shipment
                        </h2>
                        <p class="contact-desc mb-4">
                            Share your shipment details and our team will help you choose the right logistics solution.
                        </p>

                        <form class="contact-form" id="contactForm" novalidate>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="contactName" class="form-label">Full Name</label>
                                    <input type="text" class="form-control" id="contactName" name="name"
                                        placeholder="Your name" minlength="2" maxlength="60"
                                        pattern="^[A-Za-z][A-Za-z\s.'-]{1,59}$" required>
                                    <div class="invalid-feedback">Please enter a valid name without numbers.</div>
                                </div>
                                <div class="col-md-6">
                                    <label for="contactPhone" class="form-label">Phone Number</label>
                                    <input type="tel" class="form-control" id="contactPhone" name="phone"
                                        placeholder="Enter 10 digit contact number" inputmode="numeric" maxlength="14"
                                        pattern="^(?:\+91[\s-]?)?[6-9][0-9]{9}$" required>
                                    <div class="invalid-feedback">Please enter a valid 10 digit phone number.</div>
                                </div>
                                <div class="col-md-6">
                                    <label for="contactEmail" class="form-label">Email Address</label>
                                    <input type="email" class="form-control" id="contactEmail" name="email"
                                        placeholder="you@example.com" required>
                                    <div class="invalid-feedback">Please enter a valid email address.</div>
                                </div>
                                <div class="col-md-6">
                                    <label for="contactService" class="form-label">Service Type</label>
                                    <select class="form-select" id="contactService" name="service" required>
                                        <?php foreach ($homeServices as $serviceIndex => $service): ?>
                                        <option <?= $serviceIndex === 0 ? 'selected' : '' ?>><?= h($service['title']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <div class="invalid-feedback">Please select a service type.</div>
                                </div>
                                <div class="col-12">
                                    <label for="contactMessage" class="form-label">Message</label>
                                    <textarea class="form-control" id="contactMessage" name="message" rows="4"
                                        placeholder="Pickup city, delivery city, weight, and any special instructions"
                                        minlength="10" required></textarea>
                                    <div class="invalid-feedback">Please add at least 10 characters.</div>
                                </div>
                                <div class="col-12">
                                    <div class="contact-form-status" id="contactFormStatus" role="status" aria-live="polite"></div>
                                </div>
                                <div class="col-12">
                                    <button type="submit"
                                        class="btn btn-primary-custom cta-arrow-pill rounded-pill text-white fw-bold d-inline-flex align-items-center contact-submit">
                                        Send Message
                                        <span class="ms-2 d-inline-flex align-items-center justify-content-center bg-white rounded-circle">
                                            <i class="bi bi-arrow-up-right"></i>
                                        </span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="contact-visual h-100">
                        <img src="assets/images/Packaging Solutions.jpg" alt="Careygo customer support"
                            class="img-fluid w-100 h-100" loading="lazy" decoding="async">
                        <div class="contact-quick-card">
                            <span class="contact-quick-icon"><i class="bi bi-headset"></i></span>
                            <div>
                                <span class="contact-quick-label">Need help?</span>
                                <a href="tel:6355837347">63558 37347</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php require_once 'includes/footer.php'; ?>
