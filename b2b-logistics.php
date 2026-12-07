<?php
$pageTitle = 'B2B Logistics Solutions | Careygo';
$metaDescription = 'Careygo B2B logistics solutions for time-critical, commercial, and industrial shipments.';
$pageAdditionalStyles = ['css/b2b-logistics.css?v=' . (@filemtime(__DIR__ . '/css/b2b-logistics.css') ?: time())];
require_once __DIR__ . '/includes/header.php';
?>

<main class="b2b-page">
    <section class="b2b-shell" aria-labelledby="b2b-title">
        <header class="b2b-hero">
            <div class="page-title-row"><h1 id="b2b-title">B2B Logistics Solutions</h1><a href="index.php" class="home-page-action"><i class="bi bi-house-door"></i> Back to Home</a></div>
            <p>CAREYGO - Your Logistics Partner for Time-Critical &amp; Industrial Shipments.</p>
        </header>

        <section class="b2b-intro" aria-labelledby="b2b-intro-title">
            <h2 id="b2b-intro-title">Integrated Logistics for Industrial<span class="mobile-heading-break"><br></span> &amp; Commercial Businesses</h2>
            <p>We provide dependable domestic and international logistics solutions for businesses, supporting critical supply chains through reliable transportation, efficient cargo handling and coordinated delivery services.</p>
        </section>

        <section class="b2b-solution-row" aria-labelledby="air-cargo-title">
            <div class="b2b-copy">
                <h2 id="air-cargo-title">B2B Air Cargo Solutions</h2>
                <p>Comprehensive domestic and international air freight solutions for businesses requiring speed, reliability and efficient cargo coordination.</p>
                <ul class="b2b-bullets">
                    <li>Time-Critical Domestic Air Cargo</li>
                    <li>Airport-to-Airport &amp; Door-to-Door Solutions</li>
                    <li>Engineering Components &amp; Industrial Products</li>
                    <li>Priority Cargo Movement</li>
                    <li>Airport Handling &amp; Last-Mile Coordination</li>
                    <li>International Air Freight Forwarding</li>
                </ul>
            </div>
            <img src="assets/images/b2b-air-cargo.webp" alt="Air cargo being loaded onto a freight aircraft" class="b2b-feature-image">
        </section>

        <section class="industries-card" aria-labelledby="industries-title">
            <div class="industries-card-inner">
                <h2 id="industries-title">Industries We Serve</h2>
                <p>Supporting diverse industries with flexible and dependable logistics solutions tailored to their supply chain requirements.</p>
                <div class="industries-grid">
                    <div class="industry-item"><img src="assets/images/b2b-automotive-icon.webp" alt=""><span>Automotive &amp; Auto Components</span></div>
                    <div class="industry-item"><img src="assets/images/b2b-manufacturing-icon.webp" alt=""><span>Engineering &amp; Manufacturing</span></div>
                    <div class="industry-item"><img src="assets/images/b2b-aerospace-icon.webp" alt=""><span>Defence &amp; Aerospace</span></div>
                    <div class="industry-item"><img src="assets/images/b2b-machinery-icon.webp" alt=""><span>Industrial Equipment &amp; Machinery</span></div>
                    <div class="industry-item"><img src="assets/images/b2b-electronics-icon.webp" alt=""><span>Electronics &amp; Electrical</span></div>
                    <div class="industry-item"><img src="assets/images/b2b-retail-icon.webp" alt=""><span>eCommerce &amp; Retail</span></div>
                </div>
            </div>
        </section>

        <section class="b2b-solution-row b2b-specialised" aria-labelledby="specialised-title">
            <div class="b2b-copy">
                <h2 id="specialised-title">Cargo We Specialise In</h2>
                <p>We handle diverse commercial and industrial cargo, with attention to shipment sensitivity, handling requirements and delivery priorities.</p>
                <ul class="b2b-bullets">
                    <li>Fragile and high-value shipments</li>
                    <li>Urgent production components</li>
                    <li>Commercial and industrial consignments</li>
                    <li>Heavy and multi-piece shipments</li>
                    <li>Specialised Packaging &amp; Cargo Handling</li>
                </ul>
            </div>
            <img src="assets/images/b2b-specialised-cargo.webp" alt="Specialised industrial cargo packing and handling" class="b2b-feature-image">
        </section>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
