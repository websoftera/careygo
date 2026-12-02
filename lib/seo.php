<?php
/** Editable SEO settings for the main public pages. */
function seo_pages(): array
{
    return [
        'index.php' => ['Home', 'Careygo Logistics - Courier, Cargo and Delivery Services', 'Careygo provides domestic courier, express delivery, ecommerce shipping, B2B logistics, cargo, packing, tracking, and courier rate estimates across India.'],
        'b2b-logistics.php' => ['B2B Logistics', 'B2B Logistics Solutions | Careygo', 'Careygo B2B logistics solutions for time-critical, commercial, and industrial shipments.'],
        'network.php' => ['Our Network', 'Pan-India Logistics Network | Careygo', "Careygo's pan-India logistics network and corporate offices."],
        'public-tracking.php' => ['Track Shipment', 'Track Shipment - Careygo', 'Track your Careygo shipment using your tracking number.'],
        'rate-calculator.php' => ['Rate Calculator', 'Rate Calculator - Careygo', 'Calculate Careygo courier rate estimates by pickup pincode, delivery pincode, and shipment weight.'],
        'blog.php' => ['Blog', 'Blog - Careygo Logistics', 'Read Careygo logistics insights, courier tips, ecommerce delivery guidance, and shipping updates.'],
    ];
}

function seo_ensure_table(PDO $pdo): void
{
    $pdo->exec("CREATE TABLE IF NOT EXISTS page_seo (
        page_key VARCHAR(100) NOT NULL PRIMARY KEY,
        meta_title VARCHAR(180) NOT NULL,
        meta_description VARCHAR(255) NOT NULL,
        updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
}
