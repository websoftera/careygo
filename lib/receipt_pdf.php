<?php
require_once __DIR__ . '/../config/database.php';
define('FPDF_FONTPATH', __DIR__ . '/fpdf/font/');
require_once __DIR__ . '/fpdf/fpdf.php';

class ReceiptPDF extends FPDF
{
    function Header()
    {
        $logoPath = __DIR__ . '/../assets/images/Main-Careygo-logo-blue.png';
        if (is_file($logoPath)) {
            $this->Image($logoPath, 10, 5, 55);
        } else {
            $this->SetTextColor(0, 26, 147);
            $this->SetFont('Arial', 'B', 24);
            $this->SetXY(10, 7);
            $this->Cell(43, 10, 'CAREYGO', 0, 0, 'L');
            $this->SetFont('Arial', 'B', 6);
            $this->SetXY(51, 6);
            $this->Cell(8, 4, 'TM', 0, 0, 'L');
        }
        $this->SetTextColor(0, 0, 0);

        // Date Box
        $this->SetDrawColor(0, 0, 0);
        $this->SetLineWidth(0.3);
        $this->Rect(152, 15, 48, 6);
        $this->Line(167, 15, 167, 21); // separator

        $this->SetFont('Arial', 'B', 9);
        $this->SetTextColor(0, 0, 0);
        $this->SetXY(152, 15);
        $this->Cell(15, 6, 'DATE', 0, 0, 'C');
    }
    
    function checkbox($x, $y, $checked=false, $label='', $size=4)
    {
        $this->SetDrawColor(130, 130, 130);
        $this->SetLineWidth(0.2);
        $this->Rect($x, $y, $size, $size);
        if ($checked) {
            $this->SetDrawColor(0, 26, 147);
            $this->SetLineWidth(0.45);
            $this->Line($x + 0.8, $y + ($size * 0.55), $x + ($size * 0.38), $y + $size - 0.8);
            $this->Line($x + ($size * 0.38), $y + $size - 0.8, $x + $size - 0.6, $y + 0.8);
            $this->SetDrawColor(130, 130, 130);
            $this->SetLineWidth(0.2);
        }
        if ($label) {
            $this->SetFont('Arial', '', 7.5);
            $this->SetXY($x + $size + 2, $y);
            $this->Cell(35, $size, $label, 0, 0, 'L');
        }
    }

    function valueCell($w, $h, $text, $border = 'B', $align = 'L')
    {
        $oldMargin = $this->cMargin;
        $this->cMargin = 0;
        $this->Cell($w, $h, $text, $border, 0, $align);
        $this->cMargin = $oldMargin;
    }

    function fittedValueCell($w, $h, $text)
    {
        $width = $this->GetStringWidth($text);
        $scale = $width > $w && $width > 0 ? 100 * $w / $width : 100;
        $this->_out(sprintf('BT %.2F Tz ET', $scale));
        $this->valueCell($w, $h, $text);
        $this->_out('BT 100 Tz ET');
    }

    function currencyCell($w, $h, $amount, $border = 0, $align = 'L', $decimals = 0)
    {
        $x = $this->GetX();
        $y = $this->GetY();
        if ($border) {
            $this->Cell($w, $h, '', $border, 0, 'L');
            $this->SetXY($x, $y);
        }

        $symbolPath = __DIR__ . '/../assets/images/rupee-symbol.png';
        $text = number_format((float)$amount, (int)$decimals);
        if (!is_file($symbolPath)) {
            $this->Cell($w, $h, 'INR ' . $text, 0, 0, $align);
            return;
        }

        $symbolHeight = min(3.8, max(2.4, $h * 0.72));
        $symbolWidth = $symbolHeight * 0.52;
        $gap = 0.25;
        $contentWidth = $symbolWidth + $gap + $this->GetStringWidth($text);
        if ($align === 'C') {
            $startX = $x + max(0, ($w - $contentWidth) / 2);
        } elseif ($align === 'R') {
            $startX = $x + max(0, $w - $contentWidth);
        } else {
            $startX = $x;
        }

        $this->Image($symbolPath, $startX, $y + max(0, ($h - $symbolHeight) / 2), $symbolWidth, $symbolHeight);
        $this->SetXY($startX + $symbolWidth + $gap, $y);
        $oldMargin = $this->cMargin;
        $this->cMargin = 0;
        $this->Cell(max(0, $w - ($startX - $x) - $symbolWidth - $gap), $h, $text, 0, 0, 'L');
        $this->cMargin = $oldMargin;
        $this->SetXY($x + $w, $y);
    }

    function code39($x, $y, $code, $barWidth = 0.22, $barHeight = 6, $maxWidth = null)
    {
        $patterns = [
            '0' => 'nnnwwnwnn', '1' => 'wnnwnnnnw', '2' => 'nnwwnnnnw', '3' => 'wnwwnnnnn',
            '4' => 'nnnwwnnnw', '5' => 'wnnwwnnnn', '6' => 'nnwwwnnnn', '7' => 'nnnwnnwnw',
            '8' => 'wnnwnnwnn', '9' => 'nnwwnnwnn', 'A' => 'wnnnnwnnw', 'B' => 'nnwnnwnnw',
            'C' => 'wnwnnwnnn', 'D' => 'nnnnwwnnw', 'E' => 'wnnnwwnnn', 'F' => 'nnwnwwnnn',
            'G' => 'nnnnnwwnw', 'H' => 'wnnnnwwnn', 'I' => 'nnwnnwwnn', 'J' => 'nnnnwwwnn',
            'K' => 'wnnnnnnww', 'L' => 'nnwnnnnww', 'M' => 'wnwnnnnwn', 'N' => 'nnnnwnnww',
            'O' => 'wnnnwnnwn', 'P' => 'nnwnwnnwn', 'Q' => 'nnnnnnwww', 'R' => 'wnnnnnwwn',
            'S' => 'nnwnnnwwn', 'T' => 'nnnnwnwwn', 'U' => 'wwnnnnnnw', 'V' => 'nwwnnnnnw',
            'W' => 'wwwnnnnnn', 'X' => 'nwnnwnnnw', 'Y' => 'wwnnwnnnn', 'Z' => 'nwwnwnnnn',
            '-' => 'nwnnnnwnw', '.' => 'wwnnnnwnn', ' ' => 'nwwnnnwnn', '$' => 'nwnwnwnnn',
            '/' => 'nwnwnnnwn', '+' => 'nwnnnwnwn', '%' => 'nnnwnwnwn', '*' => 'nwnnwnwnn',
        ];

        $code = '*' . strtoupper((string)$code) . '*';
        if ($maxWidth !== null) {
            $totalWidth = 0;
            for ($i = 0, $len = strlen($code); $i < $len; $i++) {
                $char = $code[$i];
                if (!isset($patterns[$char])) {
                    continue;
                }
                $pattern = $patterns[$char];
                for ($j = 0; $j < 9; $j++) {
                    $totalWidth += ($pattern[$j] === 'w') ? $barWidth * 2.4 : $barWidth;
                }
                $totalWidth += $barWidth;
            }
            if ($totalWidth > 0 && $totalWidth > $maxWidth) {
                $barWidth *= $maxWidth / $totalWidth;
            }
        }
        $cursor = $x;
        $this->SetFillColor(0, 0, 0);

        for ($i = 0, $len = strlen($code); $i < $len; $i++) {
            $char = $code[$i];
            if (!isset($patterns[$char])) {
                continue;
            }
            $pattern = $patterns[$char];
            for ($j = 0; $j < 9; $j++) {
                $width = ($pattern[$j] === 'w') ? $barWidth * 2.4 : $barWidth;
                if ($j % 2 === 0) {
                    $this->Rect($cursor, $y, $width, $barHeight, 'F');
                }
                $cursor += $width;
            }
            $cursor += $barWidth;
        }
    }
}

function receipt_upper(?string $value): string
{
    return strtoupper(trim((string)$value));
}

function receipt_words_under_1000(int $n): string
{
    $ones = ['', 'ONE', 'TWO', 'THREE', 'FOUR', 'FIVE', 'SIX', 'SEVEN', 'EIGHT', 'NINE', 'TEN', 'ELEVEN', 'TWELVE', 'THIRTEEN', 'FOURTEEN', 'FIFTEEN', 'SIXTEEN', 'SEVENTEEN', 'EIGHTEEN', 'NINETEEN'];
    $tens = ['', '', 'TWENTY', 'THIRTY', 'FORTY', 'FIFTY', 'SIXTY', 'SEVENTY', 'EIGHTY', 'NINETY'];
    $words = [];
    if ($n >= 100) {
        $words[] = $ones[intdiv($n, 100)] . ' HUNDRED';
        $n %= 100;
    }
    if ($n >= 20) {
        $words[] = $tens[intdiv($n, 10)];
        $n %= 10;
    }
    if ($n > 0) $words[] = $ones[$n];
    return implode(' ', $words);
}

function receipt_amount_words(float $amount): string
{
    $n = (int)round($amount);
    if ($n <= 0) return 'RUPEES ZERO ONLY';
    $parts = [];
    foreach ([10000000 => 'CRORE', 100000 => 'LAKH', 1000 => 'THOUSAND', 1 => ''] as $div => $label) {
        $chunk = intdiv($n, $div);
        if ($chunk > 0) {
            $parts[] = receipt_words_under_1000($chunk) . ($label ? ' ' . $label : '');
            $n %= $div;
        }
    }
    return 'RUPEES ' . trim(implode(' ', $parts)) . ' ONLY';
}

function receipt_service_label(string $serviceType): string
{
    return [
        'standard' => 'STANDARD EXPRESS',
        'premium' => 'PREMIUM EXPRESS',
        'air_cargo' => 'AIR CARGO',
        'surface' => 'SURFACE CARGO',
    ][$serviceType] ?? strtoupper(str_replace('_', ' ', $serviceType));
}

function receipt_ist_timestamp(?string $createdAt): DateTimeImmutable
{
    $tz = new DateTimeZone('Asia/Kolkata');
    return new DateTimeImmutable($createdAt ?: 'now', $tz);
}

function receipt_weight_display($weight): string
{
    $w = (float)$weight;
    if ($w > 0 && $w < 1) return number_format($w * 1000, 0) . ' g';
    if (abs($w - round($w)) < 0.0001) return number_format($w, 0) . ' kg';
    return rtrim(rtrim(number_format($w, 3, '.', ''), '0'), '.') . ' kg';
}

function receipt_value_cell(ReceiptPDF $pdf, float $w, float $h, string $text, string $border = 'B', string $align = 'L'): void
{
    $pdf->valueCell($w, $h, $text, $border, $align);
}

function receipt_slab_chargeable_weight(float $weight, array $slabs): float
{
    $best = null;
    foreach ($slabs as $slab) {
        $from = (float)($slab['weight_from'] ?? 0);
        $to = $slab['weight_to'] ?? null;
        if ($to !== null) {
            $candidate = (float)$to;
            if ($weight <= $candidate && ($weight >= $from || $best === null)) {
                $best = $best === null ? $candidate : min($best, $candidate);
            }
            continue;
        }

        $incPer = (float)($slab['increment_per_kg'] ?? 0);
        if ($weight <= $from) {
            $candidate = $from;
        } elseif ($incPer > 0) {
            $extra = max(0, $weight - $from);
            $candidate = $from + ((int)ceil($extra / $incPer) * $incPer);
        } else {
            $candidate = max($weight, $from);
        }
        if ($candidate >= $weight) {
            $best = $best === null ? $candidate : min($best, $candidate);
        }
    }
    return round($best ?? $weight, 3);
}

function receipt_configured_chargeable_weight(array $shipment): float
{
    global $pdo;
    if (!($pdo instanceof PDO) || empty($shipment['service_type'])) {
        return 0.0;
    }

    $actual = (float)($shipment['weight'] ?? 0);
    $volumetric = (float)($shipment['volumetric_weight'] ?? 0);
    $billingWeight = max($actual, $volumetric);
    if ($billingWeight <= 0) {
        return 0.0;
    }

    try {
        $zone = 'rest_of_india';
        $deliveryPincode = trim((string)($shipment['delivery_pincode'] ?? ''));
        if ($deliveryPincode !== '') {
            $zoneStmt = $pdo->prepare("SELECT zone FROM pincode_tat WHERE pincode = ? LIMIT 1");
            $zoneStmt->execute([$deliveryPincode]);
            $configuredZone = trim((string)$zoneStmt->fetchColumn());
            if ($configuredZone !== '') {
                $zone = $configuredZone;
            }
        }

        $order = "ORDER BY CASE WHEN weight_to IS NULL THEN 1 ELSE 0 END ASC, weight_to ASC, weight_from ASC";
        $stmt = $pdo->prepare("SELECT weight_from, weight_to, increment_per_kg FROM pricing_slabs WHERE service_type = ? AND zone = ? $order");
        $stmt->execute([$shipment['service_type'], $zone]);
        $slabs = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if (empty($slabs) && $zone !== 'rest_of_india') {
            $stmt = $pdo->prepare("SELECT weight_from, weight_to, increment_per_kg FROM pricing_slabs WHERE service_type = ? AND zone = 'rest_of_india' $order");
            $stmt->execute([$shipment['service_type']]);
            $slabs = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        if (empty($slabs)) {
            $stmt = $pdo->prepare("SELECT weight_from, weight_to, increment_per_kg FROM pricing_slabs WHERE service_type = ? AND zone IS NULL $order");
            $stmt->execute([$shipment['service_type']]);
            $slabs = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return $slabs ? receipt_slab_chargeable_weight($billingWeight, $slabs) : 0.0;
    } catch (Exception $e) {
        return 0.0;
    }
}

function receipt_barcode_payload(array $shipment): string
{
    $tracking = strtoupper(trim((string)($shipment['tracking_no'] ?? '')));
    // Legacy tracking numbers are pure digits (Unix timestamp); prefix with CGO
    // so the barcode decodes to something identifiable, not a raw number.
    if ($tracking !== '' && ctype_digit($tracking)) {
        $tracking = 'CGO' . $tracking;
    }
    $tracking = preg_replace('/\s+/', '', $tracking);
    return preg_replace('/[^A-Z0-9.\-\/+$%]/', '', $tracking);
}

function receipt_has_gst_details(array $shipment): bool
{
    return !empty($shipment['gst_invoice'])
        || !empty($shipment['gstin'])
        || !empty($shipment['pickup_gstin'])
        || !empty($shipment['delivery_gstin']);
}

function receipt_payment_label(?string $method): string
{
    return ['prepaid' => 'Prepaid', 'cod' => 'POD', 'credit' => 'Credit'][$method ?: 'prepaid'] ?? ucfirst((string)$method);
}

function receipt_gst_summary(array $shipment): array
{
    $total = (float)($shipment['final_price'] ?? 0);
    $gstRate = 0.18;
    $taxable = round($total / (1 + $gstRate), 2);
    $gst = round($total - $taxable, 2);
    $sameState = strtolower(trim($shipment['pickup_state'] ?? '')) === strtolower(trim($shipment['delivery_state'] ?? ''));

    return [
        'taxable' => $taxable,
        'gst' => $gst,
        'cgst' => $sameState ? round($gst / 2, 2) : 0,
        'sgst' => $sameState ? round($gst / 2, 2) : 0,
        'igst' => $sameState ? 0 : $gst,
        'same_state' => $sameState,
    ];
}

function generateReceiptPDF($shipment)
{
    $pdf = new ReceiptPDF('P', 'mm', 'A4');
    $pdf->AddFont('ArialRupee', '',  'arialrupee.php');
    $pdf->AddFont('ArialRupee', 'B', 'arialrupeeb.php');
    $pdf->AddPage();
    $pdf->SetAutoPageBreak(false);
    $hasGstDetails = receipt_has_gst_details($shipment);
    $gstSummary = $hasGstDetails ? receipt_gst_summary($shipment) : null;

    // Header Date
    $pdf->SetFont('Arial', 'B', 9);
    $pdf->SetXY(167, 15);
    $createdIst = receipt_ist_timestamp($shipment['created_at'] ?? null);
    $pdf->Cell(33, 6, strtoupper($createdIst->format('d M Y')), 0, 0, 'C');

    // Outer Border (Adjusted to end at Footer Band y=230)
    $pdf->SetDrawColor(0, 0, 0);
    $pdf->SetLineWidth(0.4);
    $pdf->Rect(10, 30, 190, 200); // Height 200 starts at 30, ends at 230
    
    // Middle vertical split
    $pdf->Line(105, 38, 105, 220); // x=105

    // Row 1: Disclaimers (y: 30 to 38)
    $pdf->Line(10, 38, 200, 38);
    $pdf->SetXY(11, 31);
    $pdf->SetFont('Arial', 'B', 8);
    $pdf->Cell(94, 6, 'Non Negotiable Consignment Note / Subject to Vadodara Jurisdiction Only.', 0, 0, 'L');
    
    $pdf->SetDrawColor(155, 155, 155);
    $pdf->SetLineWidth(0.2);

    // Row 2: Addresses (y: 38 to 103) -> Height 65
    $pdf->Line(10, 103, 200, 103);
    
    // ----------- BOX 1 (Pickup) -----------
    $y = 42;
    $x = 12;
    $lineH = 5;
    $labelFont = 7.5;
    $valueFont = 7.5;
    $smallFont = 7.5;
    
    // Sender Name
    $pdf->SetXY($x, $y);
    $pdf->SetFont('Arial', '', $labelFont);
    $pdf->Cell(42, 5, "Sender's [Consigner] Name:");
    $pdf->SetFont('Arial', 'B', $valueFont);
    $pdf->fittedValueCell(50, 5, receipt_upper($shipment['pickup_name']));

    // Company Name
    $pdf->SetXY($x, $y+=$lineH);
    $pdf->SetFont('Arial', '', $labelFont);
    $pdf->Cell(25, 5, "Company Name:");
    $pdf->SetFont('Arial', 'B', $valueFont);
    $pdf->fittedValueCell(67, 5, receipt_upper($shipment['pickup_company_name'] ?? ''));

    // Phone
    $pdf->SetXY($x, $y+=$lineH);
    $pdf->SetFont('Arial', '', $labelFont);
    $pdf->Cell(12, 5, "Phone:");
    $pdf->SetFont('Arial', 'B', $valueFont);
    receipt_value_cell($pdf, 35, 5, htmlspecialchars($shipment['pickup_phone']));

    $pdf->SetXY($x, $y += $lineH);
    $pdf->SetFont('Arial', '', $labelFont);
    $pdf->Cell(12, 5, "Email:");
    $pdf->SetFont('Arial', '', $smallFont);
    $pdf->fittedValueCell(80, 5, $shipment['pickup_email'] ?? $shipment['customer_email'] ?? '');

    // Address
    $pdf->SetXY($x, $y+=$lineH);
    $pdf->SetFont('Arial', '', $labelFont);
    $pdf->Cell(15, 5, "Address:");
    $pdf->SetFont('Arial', 'B', $valueFont);
    $addr1 = htmlspecialchars(receipt_upper($shipment['pickup_address']));
    receipt_value_cell($pdf, 77, 5, substr($addr1, 0, 42));
    
    $addr1_line2 = strlen($addr1)>42 ? substr($addr1, 42, 42) : '';
    $addr1_line3 = strlen($addr1)>84 ? substr($addr1, 84, 42) : '';
    if ($addr1_line2 !== '') {
        $pdf->SetXY($x, $y+=$lineH);
        $pdf->Cell(15, 5, "");
        receipt_value_cell($pdf, 77, 5, $addr1_line2);
    }

    if ($addr1_line3 !== '') {
        $pdf->SetXY($x, $y+=$lineH);
        $pdf->Cell(15, 5, "");
        receipt_value_cell($pdf, 77, 5, $addr1_line3);
    }

    // City/State/PIN
    $pdf->SetXY($x, $y+=$lineH);
    $pdf->SetFont('Arial', '', $labelFont);
    $pdf->Cell(8, 5, "City:");
    $pdf->SetFont('Arial', 'B', $valueFont);
    receipt_value_cell($pdf, 28, 5, htmlspecialchars(receipt_upper($shipment['pickup_city'])));
    $pdf->SetFont('Arial', '', $labelFont);
    $pdf->Cell(10, 5, "State:");
    $pdf->SetFont('Arial', 'B', $valueFont);
    receipt_value_cell($pdf, 31, 5, htmlspecialchars(receipt_upper($shipment['pickup_state'])));
    $pdf->SetFont('Arial', '', $labelFont);
    $pdf->SetXY($x, $y+=$lineH);
    $pdf->SetFont('Arial', '', $labelFont);
    $pdf->Cell(18, 5, "PIN Code:");
    $pdf->SetFont('Arial', 'B', $valueFont);
    $pdf->SetTextColor(0, 26, 147);
    receipt_value_cell($pdf, 30, 5, htmlspecialchars($shipment['pickup_pincode']));
    $pdf->SetTextColor(0, 0, 0);

    // GSTIN
    $pdf->SetXY($x, $y+=$lineH);
    $pdf->SetFont('Arial', '', $labelFont);
    $pdf->Cell(25, 5, "Sender's GSTIN*:");
    $pdf->SetFont('Arial', 'B', $valueFont);
    $senderGstin = !empty($shipment['pickup_gstin']) ? $shipment['pickup_gstin'] : ($shipment['gstin'] ?? '');
    receipt_value_cell($pdf, 35, 5, htmlspecialchars($senderGstin));
    $pdf->SetFont('Arial', '', $smallFont);
    $pdf->Cell(32, 5, "*Where Applicable", 0, 0, 'R');

    // ----------- BOX 2 (Delivery) -----------
    $y = 42;
    $x = 107;
    
    // Recipient Name
    $pdf->SetXY($x, $y);
    $pdf->SetFont('Arial', '', $labelFont);
    $pdf->Cell(45, 5, "Recipient's [Consignee] Name:");
    $pdf->SetFont('Arial', 'B', $valueFont);
    $pdf->fittedValueCell(46, 5, receipt_upper($shipment['delivery_name']));

    // Company Name
    $pdf->SetXY($x, $y+=$lineH);
    $pdf->SetFont('Arial', '', $labelFont);
    $pdf->Cell(25, 5, "Company Name:");
    $pdf->SetFont('Arial', 'B', $valueFont);
    $pdf->fittedValueCell(66, 5, receipt_upper($shipment['delivery_company_name'] ?? ''));

    // Phone
    $pdf->SetXY($x, $y+=$lineH);
    $pdf->SetFont('Arial', '', $labelFont);
    $pdf->Cell(12, 5, "Phone:");
    $pdf->SetFont('Arial', 'B', $valueFont);
    receipt_value_cell($pdf, 35, 5, htmlspecialchars($shipment['delivery_phone']));

    $pdf->SetXY($x, $y += $lineH);
    $pdf->SetFont('Arial', '', $labelFont);
    $pdf->Cell(12, 5, "Email:");
    $pdf->SetFont('Arial', '', $smallFont);
    $pdf->fittedValueCell(79, 5, $shipment['delivery_email'] ?? '');

    // Address
    $pdf->SetXY($x, $y+=$lineH);
    $pdf->SetFont('Arial', '', $labelFont);
    $pdf->Cell(15, 5, "Address:");
    $pdf->SetFont('Arial', 'B', $valueFont);
    $addr2 = htmlspecialchars(receipt_upper($shipment['delivery_address']));
    receipt_value_cell($pdf, 76, 5, substr($addr2, 0, 42));
    
    $addr2_line2 = strlen($addr2)>42 ? substr($addr2, 42, 42) : '';
    $addr2_line3 = strlen($addr2)>84 ? substr($addr2, 84, 42) : '';
    if ($addr2_line2 !== '') {
        $pdf->SetXY($x, $y+=$lineH);
        $pdf->Cell(15, 5, "");
        receipt_value_cell($pdf, 76, 5, $addr2_line2);
    }

    if ($addr2_line3 !== '') {
        $pdf->SetXY($x, $y+=$lineH);
        $pdf->Cell(15, 5, "");
        receipt_value_cell($pdf, 76, 5, $addr2_line3);
    }

    // City/State/PIN
    $pdf->SetXY($x, $y+=$lineH);
    $pdf->SetFont('Arial', '', $labelFont);
    $pdf->Cell(8, 5, "City:");
    $pdf->SetFont('Arial', 'B', $valueFont);
    receipt_value_cell($pdf, 28, 5, htmlspecialchars(receipt_upper($shipment['delivery_city'])));
    $pdf->SetFont('Arial', '', $labelFont);
    $pdf->Cell(10, 5, "State:");
    $pdf->SetFont('Arial', 'B', $valueFont);
    receipt_value_cell($pdf, 31, 5, htmlspecialchars(receipt_upper($shipment['delivery_state'])));
    $pdf->SetFont('Arial', '', $labelFont);
    $pdf->SetXY($x, $y+=$lineH);
    $pdf->SetFont('Arial', '', $labelFont);
    $pdf->Cell(18, 5, "PIN Code:");
    $pdf->SetFont('Arial', 'B', $valueFont);
    $pdf->SetTextColor(0, 26, 147);
    receipt_value_cell($pdf, 30, 5, htmlspecialchars($shipment['delivery_pincode']));
    $pdf->SetTextColor(0, 0, 0);

    // GSTIN
    $pdf->SetXY($x, $y+=$lineH);
    $pdf->SetFont('Arial', '', $labelFont);
    $pdf->Cell(28, 5, "Recipient's GSTIN*:");
    $pdf->SetFont('Arial', 'B', $valueFont);
    $recipientGstin = $shipment['delivery_gstin'] ?? '';
    receipt_value_cell($pdf, 32, 5, htmlspecialchars($recipientGstin));
    $pdf->SetFont('Arial', '', $smallFont);
    $pdf->Cell(31, 5, "*Where Applicable", 0, 0, 'R');

    // Row 3: Pcs/Wt (Left) & Desc (Right) - y: 98 to 113
    $pdf->Line(10, 113, 200, 113);
    
    // ----------- BOX 3 -----------
    $configuredReceiptWeight = receipt_configured_chargeable_weight($shipment);
    $receiptWeight = $configuredReceiptWeight > 0
        ? $configuredReceiptWeight
        : ((float)($shipment['chargeable_weight'] ?? 0) > 0 ? (float)$shipment['chargeable_weight'] : (float)$shipment['weight']);
    $box3Top = 103;
    $box3Height = 10;
    $box3CellHeight = 5;
    $pdf->SetXY(12, $box3Top + (($box3Height - $box3CellHeight) / 2));
    $pdf->SetFont('Arial', '', $labelFont);
    $pdf->Cell(6, 5, 'Pcs:');
    $pdf->Cell(1.5, 5, '');
    $pdf->SetFont('Arial', 'B', $valueFont);
    receipt_value_cell($pdf, 8, 5, (string)$shipment['pieces']);
    $pdf->SetFont('Arial', '', $labelFont);
    $pdf->Cell(4, 5, '|', 0, 0, 'C');
    $pdf->Cell(18.5, 5, 'Actual Weight:');
    $pdf->Cell(1.5, 5, '');
    $pdf->SetFont('Arial', 'B', $valueFont);
    receipt_value_cell($pdf, 15, 5, receipt_weight_display($shipment['weight']));
    $pdf->SetFont('Arial', '', $labelFont);
    $pdf->Cell(4, 5, '|', 0, 0, 'C');
$pdf->Cell(23.5, 5, 'Chargeable Weight:');
$pdf->SetFont('Arial', 'B', $valueFont);
$pdf->Cell(1.5, 5, '');
receipt_value_cell($pdf, 9.5, 5, receipt_weight_display($receiptWeight));

    // ----------- BOX 4 Top -----------
    $pdf->SetFont('Arial', '', $labelFont);
    $pdf->SetXY(107, 105);
    $pdf->Cell(32, 5, 'Description of Content:');
    $pdf->SetFont('Arial', 'B', $valueFont);
    receipt_value_cell($pdf, 58, 5, htmlspecialchars(substr(receipt_upper($shipment['description']?:'NO DESCRIPTION'), 0, 35)));

    // Row 4: Enclosures (Left) & Total Value (Right) - y: 113 to 128
    $pdf->Line(10, 128, 200, 128);
    
    // ----------- BOX 5 -----------
    $pdf->SetFont('Arial', 'B', $valueFont);
    $pdf->SetXY(15, 115);
    $pdf->Cell(40, 5, 'Paper Work Enclosures');
    
    $hasInvoice = !empty($shipment['gst_invoice']);
    $hasEway = !empty($shipment['ewaybill_no']);
    $hasDeliveryNote = !empty($shipment['customer_ref']);
    $isNA = (!$hasInvoice && !$hasEway);
    
    $pdf->checkbox(12, 122, $isNA, 'NA');
    $pdf->checkbox(27, 122, $hasInvoice, 'Invoice');
    $pdf->checkbox(50, 122, $hasEway, 'E-Way bill');
    $pdf->checkbox(77, 122, $hasDeliveryNote, 'Delivery Note');

    // ----------- BOX 4 Bottom -----------
    // Value text
    $pdf->SetFont('Arial', '', $labelFont);
    $pdf->SetXY(107, 118);
    $pdf->MultiCell(62, 4, 'Total Value of Consignment for carriage / E-Way bill:', 0, 'L');
    
    // Amount box separator
    $pdf->Line(172, 113, 172, 128); 
$pdf->SetFont('Arial', 'B', $valueFont);
$pdf->SetXY(172, 117);
$pdf->currencyCell(26, 8, (float)$shipment['declared_value'], 0, 'C');

    // Row 5: Total/Mode (Left) & Mode (Right) - y: 128 to 164
    $pdf->Line(10, 164, 200, 164);
    $pdf->Line(10, 143, 105, 143); // Split Left Box 7
    
    // ----------- BOX 7 -----------
    // Box y=128 to y=143 (15mm). Center content vertically.
    $pdf->SetFont('Arial', '', $labelFont);
$pdf->SetXY(15, 130);
$pdf->Cell(22, 5, 'Total Amount:');
$pdf->SetFont('Arial', 'B', $valueFont);
$pdf->currencyCell(50, 5, (float)$shipment['final_price']);
    $pdf->SetFont('Arial', '', $labelFont);
    $pdf->SetXY(15, 136);
    $pdf->Cell(85, 4, receipt_amount_words((float)$shipment['final_price']), 0, 0, 'L');
    if (!empty($shipment['tempo_charge']) && (float)$shipment['tempo_charge'] > 0) {
        $pdf->SetFont('Arial', '', $labelFont);
        $pdf->SetXY(15, 139.2);
        $pdf->Cell(25, 4, 'Tempo Charges:', 0, 0, 'L');
        $pdf->currencyCell(30, 4, (float)$shipment['tempo_charge']);
    }
    // Box 7 (Payment Mode)
    $pdf->SetFont('Arial', 'B', $valueFont);
    $pdf->SetXY(15, 145);
    $pdf->Cell(40, 5, 'Mode of Payment');

    $isCash = ($shipment['payment_method'] === 'cod');
    $isUpi  = ($shipment['payment_method'] === 'prepaid');
    $isCredit = ($shipment['payment_method'] === 'credit');
    $pdf->checkbox(18, 152, $isCash, 'POD');
    $pdf->checkbox(40, 152, $isUpi, 'Prepaid');
    $pdf->checkbox(70, 152, $isCredit, 'Credit');

    // Credit account details
    if ($isCredit && !empty($shipment['credit_client_name'])) {
        $pdf->SetFont('Arial', '', $labelFont);
        $pdf->SetXY(15, 158);
        $pdf->Cell(85, 2.5, 'Client: ' . substr($shipment['credit_client_name'], 0, 32), 0, 0, 'L');
        $pdf->SetXY(15, 160.7);
        $pdf->Cell(85, 2.5, 'Requestor: ' . substr($shipment['credit_requestor_name'] ?? '', 0, 28), 0, 0, 'L');
    }

    // ----------- BOX 6 -----------
    $pdf->SetFont('Arial', '', $labelFont);
    $pdf->SetXY(110, 131);
    $pdf->Cell(18, 5, 'Mode:');
    
    $isSurf = strpos($shipment['service_type'], 'surface') !== false;
    $isAir = strpos($shipment['service_type'], 'air') !== false;
    $isStd = strpos($shipment['service_type'], 'standard') !== false;
    $isPrem = strpos($shipment['service_type'], 'premium') !== false;
    
    $pdf->checkbox(126, 132, $isStd, 'Standard Express', 3.5);
    $pdf->checkbox(126, 138, $isPrem, 'Premium Express', 3.5);
    $pdf->checkbox(164, 132, $isAir, 'Air Cargo', 3.5);
    $pdf->checkbox(164, 138, $isSurf, 'Surface Cargo', 3.5);

    // Barcode + AWB Number
    $pdf->code39(125, 147.5, receipt_barcode_payload($shipment), 0.17, 6, 70);
    $pdf->SetFont('Arial', '', 8);
    $pdf->SetXY(110, 155.2);
    $pdf->Cell(15, 5, 'AWB No:');
    $pdf->SetFont('Arial', 'B', 10.5);
    $pdf->Cell(75, 5, $shipment['tracking_no'] ?? '', 0, 0, 'L');

    // Row 6: Risk (Left) & Sign (Right) - y: 164 to 220
    
    // ----------- BOX 8 -----------
    
    // Column grid: keep a compact Accepted area and give Owner Risk more text width.
    $pdf->Line(90, 164, 90, 209);
    $pdf->Line(90, 195, 105, 195);

    // Left label
    $pdf->SetFont('Arial', 'B', 9);
    $pdf->SetXY(10, 168);
    $pdf->Cell(50, 5, 'Owner Risk', 0, 0, 'C');
    $pdf->SetFont('Arial', '', 6.2);
    $pdf->SetXY(13, 174);
    $ownerRiskNote = "All consignments are accepted for carriage at the owner's risk. The Company shall not be liable for any loss, damage, deterioration, leakage, or breakage, howsoever caused, whether in transit or otherwise. Carriage is subject to the terms, conditions, and limitations of the respective freight forwarder, carrier, or airline, as applicable. The Company's liability, if any, is limited to Rupees 100 per kg or the actual value of the consignment, whichever is lower, unless the shipment is declared and insured at the time of booking and expressly accepted by the Company in writing.";
    $pdf->MultiCell(72, 3.6, $ownerRiskNote, 0, 'L');
    $pdf->SetFont('Arial', '', 6.5);
    $pdf->SetXY(91, 180);
    $pdf->Cell(13, 4, 'Accepted', 0, 0, 'C');
    $pdf->checkbox(95, 187, true, '', 6);

    // ----------- BOX 9 -----------
    $pdf->SetFont('Arial', 'B', 9);
    $pdf->SetXY(145, 168);
    $pdf->Cell(50, 5, "Sender's Signature & Seal:", 0, 0, 'C');
    
    // Signature Border
    $pdf->SetDrawColor(0,0,0);
    $pdf->SetLineWidth(0.3);
    $pdf->Rect(145, 174, 50, 19, 'D');

    // OTP
    $pdf->SetFont('Arial', 'B', 9);
    $pdf->SetXY(110, 186);
    $pdf->Cell(10, 5, 'OTP: ');
    $pdf->Cell(20, 5, '', 'B', 0, 'L'); // Pure clean line
    
    // Date & Time
    $dateCreated = $createdIst;
    $pdf->SetFont('Arial', 'B', 9);
    $pdf->SetXY(110, 195);
    $pdf->Cell(10, 5, 'Date:');
    $pdf->SetFont('Arial', '', 9);
    receipt_value_cell($pdf, 22, 5, $dateCreated->format('d-m-Y'));
    $pdf->Cell(4, 5, ''); // pure space
    $pdf->SetFont('Arial', 'B', 9);
    $pdf->Cell(10, 5, 'Time:');
    $pdf->SetFont('Arial', '', 9);
    receipt_value_cell($pdf, 16, 5, $dateCreated->format('h:i'));
    $pdf->Cell(8, 5, $dateCreated->format('A'), 0, 0, 'R');

    $pdf->SetXY(110, 204);
    $pdf->SetFont('Arial', '', 6);
    $termsTxt = "I have read and understood terms & conditions printed overleaf of this\nconsignment note and I agree to the same.";
    $pdf->MultiCell(85, 3, $termsTxt, 0, 'L');

    $pdf->SetXY(12, 212);
    $pdf->SetFont('Arial', 'B', 6.5);
    $pdf->Cell(185, 4, 'BOOKING FRANCHISEE: SAMRUDDHI ENTERPRISES', 0, 0, 'L');
    $pdf->SetXY(12, 216);
    $pdf->SetFont('Arial', '', 5.5);
    $pdf->Cell(185, 4, 'D/1, Airport Road, Kasturba Housing Society, Vishrantwadi, Pune - 411015  |  Mobile: 93215 95882', 0, 0, 'L');

    // ----------- FOOTER BAND -----------
    $pdf->SetFillColor(0, 26, 147); // #001A93
    $pdf->SetTextColor(255, 255, 255);
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Rect(10, 220, 190, 10, 'F');
    $pdf->SetXY(15, 222);
    $pdf->Cell(55, 6, 'www.careygo.in', 0, 0, 'L');
    $phoneText = '63558 37347';
    $emailText = 'info@careygo.in';
    $iconSize = 3.5;
    $gap = 1.5;
    $contactGap = 5;
    $groupWidth = $iconSize * 2 + $gap * 2 + $contactGap + $pdf->GetStringWidth($phoneText) + $pdf->GetStringWidth($emailText);
    $startX = 195 - $groupWidth;
    $pdf->Image(__DIR__ . '/../assets/images/email-phone-white.png', $startX, 223.25, $iconSize, $iconSize);
    $pdf->SetXY($startX + $iconSize + $gap, 222);
    $pdf->Cell($pdf->GetStringWidth($phoneText), 6, $phoneText, 0, 0, 'L');
    $mailX = $startX + $iconSize + $gap + $pdf->GetStringWidth($phoneText) + $contactGap;
    $pdf->Image(__DIR__ . '/../assets/images/email-envelope-white.png', $mailX, 223.25, $iconSize, $iconSize);
    $pdf->SetXY($mailX + $iconSize + $gap, 222);
    $pdf->Cell($pdf->GetStringWidth($emailText), 6, $emailText, 0, 0, 'L');

    // Images Section (Outside the Border, Before T&C)
    $imgY = 232;
    $hasImages = false;
    $uploadDir = __DIR__ . '/../uploads/booking-photos/';
    
    // Parcel Photo
    if (!empty($shipment['photo_parcel'])) {
        $pPath = $uploadDir . $shipment['photo_parcel'];
        if (file_exists($pPath)) {
            $pdf->SetXY(12, $imgY);
            $pdf->SetFont('Arial', 'B', 8);
            $pdf->SetTextColor(0, 26, 147); // Blue label
            $pdf->Cell(60, 5, 'PARCEL PHOTO', 0, 1, 'L');
            $pdf->Image($pPath, 12, $imgY + 5, 55, 38);
            $hasImages = true;
        }
    }
    
    // Address Photo
    if (!empty($shipment['photo_address'])) {
        $aPath = $uploadDir . $shipment['photo_address'];
        if (file_exists($aPath)) {
            $pdf->SetXY(75, $imgY); // Placed next to parcel photo
            $pdf->SetFont('Arial', 'B', 8);
            $pdf->SetTextColor(0, 26, 147);
            $pdf->Cell(60, 5, 'ADDRESS PHOTO', 0, 1, 'L');
            $pdf->Image($aPath, 75, $imgY + 5, 55, 38);
            $hasImages = true;
        }
    }

    // Terms & Conditions Block
    $tcY = $hasImages ? 280 : 235;
    $pdf->SetXY(10, $tcY);
    $pdf->SetTextColor(0, 0, 0);
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(50, 6, 'Terms & Conditions:', 0, 1, 'L');
    $pdf->SetFont('Arial', '', 8);
    $tc = "1. I/We declare that this consignment does not contain personal mail, cash, jewellery, contraband, illegal drugs, any prohibited items and commodities which can cause safety hazards while transporting.";
    $pdf->MultiCell(190, 4, $tc, 0, 'L');

    return $pdf;
}
