<?php
$pageTitle = 'Pan-India Logistics Network | Careygo';
$metaDescription = "Careygo's pan-India logistics network and corporate offices.";
$pageAdditionalStyles = ['css/network.css?v=' . time()];
require_once __DIR__ . '/includes/header.php';
?>
<main class="network-page">
        <section class="network-directory" aria-labelledby="network-title">
            <header class="network-intro">
                <h1 id="network-title">Pan-India Logistics Network</h1>
                <p>Supported by our network of logistics partners and franchise associates<br class="desktop-break"> across major business destinations in India</p>
            </header>
            <div class="home-page-actions"><a href="index.php" class="home-page-action"><i class="bi bi-house-door"></i> Back to Home</a></div>

            <div class="network-layout">
                <img class="india-map" src="assets/images/india-network-map.webp" alt="Outline map of India">

                <section class="region region-west" aria-labelledby="west-title">
                    <h2 id="west-title">West Region</h2>
                    <div class="city-list two-columns">
                        <ul><li>Ahmedabad</li><li>Vadodara</li><li>Surat</li><li>Vapi</li><li>Ankleshwar</li><li>Rajkot</li><li>Bhavnagar</li><li>Bharuch</li><li>Dahej</li><li>Sanand</li><li>Vallabh Vidyanagar</li></ul>
                        <ul><li>Mumbai</li><li>Panjim</li><li>Pune</li><li>Sambhajinagar</li><li>Nagpur</li><li>Raipur</li><li>Jabalpur</li><li>Bhopal</li><li>Indore</li></ul>
                    </div>
                </section>

                <section class="region region-north" aria-labelledby="north-title">
                    <h2 id="north-title">North Region</h2>
                    <div class="city-list four-columns">
                        <ul><li>Delhi</li><li>Jaipur</li><li>Jodhpur</li><li>Bhilwara</li><li>Ajmer</li><li>Ambala</li></ul>
                        <ul><li>Ludhiana</li><li>Jalandhar</li><li>Phagwara</li><li>Amritsar</li><li>Chandigarh</li><li>Baddi</li></ul>
                        <ul><li>Srinagar</li><li>Lucknow</li><li>Gorakhpur</li><li>Kanpur</li><li>Ghaziabad</li><li>Prayagraj</li></ul>
                        <ul><li>Varanasi</li><li>Moradabad</li><li>Agra</li><li>Mathura</li></ul>
                    </div>
                </section>

                <section class="region region-south" aria-labelledby="south-title">
                    <h2 id="south-title">South Region</h2>
                    <div class="city-list two-columns">
                        <ul><li>Chennai</li><li>Salem</li><li>Erode</li><li>Karur</li><li>Tirupur</li><li>Coimbatore</li><li>Madurai</li><li>Secunderabad</li></ul>
                        <ul><li>Rudrapur</li><li>Bengaluru</li><li>Mysuru</li><li>Cochin</li><li>Kannur</li><li>Calicut</li><li>Thiruvananthapuram</li><li>Trichy</li></ul>
                    </div>
                </section>

                <section class="region region-east" aria-labelledby="east-title">
                    <h2 id="east-title">East Region</h2>
                    <div class="city-list two-columns">
                        <ul><li>Kolkata</li><li>Siliguri</li><li>Guwahati</li><li>Imphal</li><li>Agartala</li></ul>
                        <ul><li>Bhubaneswar</li><li>Ranchi</li><li>Patna</li><li>Cuttack</li></ul>
                    </div>
                </section>
            </div>

            <section class="corporate-offices" aria-labelledby="corporate-title">
                <h2 id="corporate-title">Corporate Offices</h2>
                <p><strong>Gujarat:</strong> CAREYGO - A/98, Shree Lal Duplex, Saiyad Vasna Road, Diwalipura, Vadodara - 390007.</p>
                <p><strong>Maharashtra:</strong> CAREYGO - 11D, Media Park Society, B.T. Kawade Road, Ghorpadigaon, Pune - 411001.</p>
            </section>
        </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
