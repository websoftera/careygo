<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/lib/auth.php';

$pageTitle = 'Track Shipment - Careygo';
$metaDescription = 'Track your Careygo shipment using your tracking number.';
$metaKeywords = 'Careygo tracking, track shipment, courier tracking, package tracking, delivery status';
$canonicalUrl = SITE_URL . '/public-tracking.php';
$initialTracking = strtoupper(trim($_GET['tracking'] ?? ''));
$metaRobots = $initialTracking !== '' ? 'noindex, follow' : 'index, follow';

require_once __DIR__ . '/includes/header.php';
?>

<main class="public-tool-page">
    <section class="public-tool-band">
        <div class="container">
            <div class="public-tool-shell">
                <div class="public-tool-heading">
                    <span class="public-tool-icon"><i class="bi bi-geo-alt-fill"></i></span>
                    <div>
                        <div class="page-title-row"><h1>Track Shipment</h1><a href="index.php" class="home-page-action"><i class="bi bi-house-door"></i> Back to Home</a></div>
                        <p>Enter your Careygo tracking number to view the latest shipment status.</p>
                    </div>
                </div>

                <form class="tracking-search-card" id="trackingSearchForm" autocomplete="off">
                    <label for="trackingInput">Tracking Number</label>
                    <div class="tracking-search-row">
                        <input type="text" id="trackingInput" name="tracking" value="<?= htmlspecialchars($initialTracking) ?>" placeholder="Enter tracking number">
                        <button type="submit" class="btn-new-delivery justify-content-center">
                            <i class="bi bi-search"></i> Track
                        </button>
                    </div>
                    <div id="trackingSearchError" class="tracking-search-error" role="status"></div>
                </form>

                <div class="tracking-card" id="trackingCard" style="display:none;">
                    <div class="tracking-header">
                        <div class="track-info">
                            <h5 id="trackingNumberLabel"></h5>
                            <p><i class="bi bi-geo-alt me-1"></i> Tracking your shipment</p>
                        </div>
                        <div class="track-actions">
                            <button type="button" class="btn-share" onclick="copyTracking()"><i class="bi bi-copy me-1"></i> Copy</button>
                            <button type="button" class="btn-share" onclick="shareTracking()"><i class="bi bi-share me-1"></i> Share</button>
                        </div>
                    </div>

                    <div id="trackingProgress" class="tracking-progress"></div>
                    <div id="shipmentInfo" class="shipment-info"></div>
                    <h6 class="tracking-section-title">Shipment Progress</h6>
                    <div id="trackingContent">
                        <div class="loading"><span class="spinner-border spinner-border-sm text-primary"></span></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<style>
.public-tool-page {
    background: #f0f2f9;
    font-family: 'Poppins', sans-serif;
}
.public-tool-band {
    padding: 48px 0 64px;
}
.public-tool-shell {
    max-width: 1100px;
    margin: 0 auto;
}
.public-tool-heading {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 22px;
}
.public-tool-heading h1 {
    color: #1a1a2e;
    font-family: 'Montserrat', sans-serif;
    font-size: 32px;
    font-weight: 800;
    margin: 0 0 4px;
}
.public-tool-heading p {
    color: #6b7280;
    font-size: 14px;
    margin: 0;
}
.public-tool-actions {
    display: flex;
    gap: 10px;
    justify-content: flex-end;
    margin: -8px 0 18px;
}
.public-tool-action {
    align-items: center;
    background: #fff;
    border: 1.5px solid #e4e7f0;
    border-radius: 10px;
    color: #001A93;
    cursor: pointer;
    display: inline-flex;
    font-family: 'Poppins', sans-serif;
    font-size: 13px;
    font-weight: 600;
    gap: 6px;
    min-height: 38px;
    padding: 8px 14px;
    text-decoration: none;
}
.public-tool-action:hover,
.public-tool-action:focus {
    background: #001A93;
    border-color: #001A93;
    color: #fff;
}
.public-tool-icon {
    align-items: center;
    background: #001A93;
    border-radius: 14px;
    color: #fff;
    display: inline-flex;
    flex: 0 0 52px;
    font-size: 22px;
    height: 52px;
    justify-content: center;
    width: 52px;
}
.tracking-search-card,
.tracking-card {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0,26,147,0.08);
    margin-bottom: 24px;
    padding: 28px;
}
.tracking-search-card label {
    color: #1a1a2e;
    display: block;
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 8px;
}
.tracking-search-row {
    display: grid;
    grid-template-columns: 1fr auto;
    gap: 10px;
}
.tracking-search-row input {
    border: 1.5px solid #e4e7f0;
    border-radius: 10px;
    color: #1a1a2e;
    font: inherit;
    min-width: 0;
    outline: none;
    padding: 11px 14px;
    text-transform: uppercase;
}
.tracking-search-row input:focus {
    border-color: #001A93;
    box-shadow: 0 0 0 3px rgba(0,26,147,0.08);
}
.tracking-search-error {
    color: #b91c1c;
    font-size: 13px;
    margin-top: 10px;
    min-height: 18px;
}
.tracking-header {
    align-items: start;
    border-bottom: 2px solid #e4e7f0;
    display: flex;
    justify-content: space-between;
    margin-bottom: 24px;
    padding-bottom: 20px;
    gap: 16px;
}
.track-info h5 {
    color: #1a1a2e;
    font-family: 'Montserrat', sans-serif;
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 4px;
}
.track-info p {
    color: #6b7280;
    font-size: 13px;
    margin: 2px 0;
}
.track-actions {
    display: flex;
    gap: 8px;
}
.btn-share {
    background: #f0f2f9;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 12px;
    padding: 8px 16px;
    transition: all .2s;
}
.btn-share:hover {
    background: #001A93;
    color: #fff;
}
.status-badge {
    color: #fff;
    display: inline-block;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    padding: 6px 14px;
}
.shipment-info {
    align-items: center;
    background: #f0f2f9;
    border-radius: 28px;
    color: #6b7280;
    display: flex;
    font-size: 12px;
    font-weight: 600;
    justify-content: space-between;
    margin: 20px 0 30px;
    padding: 13px 18px;
    gap: 12px;
}
.info-row {
    display: flex;
    flex-direction: column;
    gap: 2px;
    font-size: 13px;
}
.info-label {
    color: #6b7280;
    font-weight: 600;
}
.info-value {
    color: #1a1a2e;
    font-weight: 600;
}
.tracking-progress {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    margin: 28px 4px 0;
}
.tracking-stage {
    border-top: 3px solid #9ca3af;
    color: #555;
    font-size: 13px;
    font-weight: 600;
    line-height: 1.35;
    min-width: 0;
    padding: 14px 6px 0;
    position: relative;
    text-align: center;
}
.tracking-stage::before {
    background: #9ca3af;
    border: 2px solid #fff;
    border-radius: 50%;
    content: '';
    height: 15px;
    left: 0;
    position: absolute;
    top: -9px;
    width: 15px;
}
.tracking-stage.done,
.tracking-stage.active { border-color: #16a34a; }
.tracking-stage.done::before,
.tracking-stage.active::before { background: #16a34a; }
.tracking-stage-label { display: inline-flex; align-items: center; gap: 6px; line-height: 1.35; }
.tracking-stage-label > i { font-size: 17px; line-height: 1; }
.pickup-location-box { display: inline-block; flex: 0 0 1.3em; height: 1.35em; position: relative; vertical-align: middle; width: 1.3em; }
.tracking-stage-label .pickup-location-box { transform: translateY(-3px); }
.pickup-location-pin { font-size: 1.35em !important; left: 0; position: absolute; top: 0; }
.pickup-location-parcel { background: #fff; font-size: .42em !important; left: 35%; position: absolute; top: 29%; }
.tracking-section-title {
    border-bottom: 1px solid #d1d5db;
    color: #1a1a2e;
    font-size: 16px;
    font-weight: 600;
    margin: 0;
    padding-bottom: 10px;
}
.timeline {
    position: relative;
    padding: 20px 0;
}
.timeline-item {
    margin-bottom: 24px;
    padding-left: 40px;
    position: relative;
}
.timeline-dot {
    background: #001A93;
    border: 3px solid #fff;
    border-radius: 50%;
    box-shadow: 0 0 0 2px #001A93;
    height: 18px;
    left: 0;
    position: absolute;
    top: 2px;
    width: 18px;
}
.timeline-item:first-child .timeline-dot {
    box-shadow: 0 0 0 4px #001A93;
    height: 22px;
    left: -2px;
    top: 0;
    width: 22px;
}
.timeline-item.completed .timeline-dot {
    background: #22c55e;
    box-shadow: 0 0 0 2px #22c55e;
}
.timeline-line {
    background: #e4e7f0;
    height: calc(100% + 20px);
    left: 8px;
    position: absolute;
    top: 28px;
    width: 2px;
}
.timeline-item:last-child .timeline-line {
    display: none;
}
.timeline-time {
    border-left: 1px solid #d1d5db;
    color: #001A93;
    display: inline-flex;
    align-items: center;
    font-family: 'Montserrat', sans-serif;
    font-size: 12px;
    font-weight: 600;
    padding-left: 12px;
    white-space: nowrap;
}
.timeline-time-divider {
    border-left: 1px solid #d1d5db;
    height: 1em;
    margin: 0 10px;
}
.timeline-heading {
    align-items: baseline;
    display: flex;
    flex-wrap: wrap;
    gap: 4px 14px;
}
.timeline-status {
    color: #1a1a2e;
    font-size: 14px;
    font-weight: 600;
}
.timeline-status i {
    color: #6b7280;
    margin-right: 4px;
}
.timeline-status .pickup-location-box { color: #6b7280; margin-right: 4px; transform: translateY(-3px); }
.timeline-location,
.timeline-next,
.timeline-desc {
    color: #6b7280;
    font-size: 12px;
    margin-top: 2px;
}
.timeline-next {
    color: #1a1a2e;
    font-weight: 600;
}
.timeline-desc {
    line-height: 1.5;
    margin-top: 4px;
}
.dtdc-badge {
    background: rgba(0,26,147,0.1);
    border-radius: 4px;
    color: #001A93;
    display: inline-block;
    font-size: 10px;
    font-weight: 600;
    margin-left: 8px;
    padding: 3px 8px;
}
.no-events,
.loading {
    color: #6b7280;
    padding: 40px 20px;
    text-align: center;
}
.no-events i {
    font-size: 48px;
    margin-bottom: 16px;
    opacity: 0.3;
}
.btn-new-delivery {
    align-items: center;
    background: #001A93;
    border: none;
    border-radius: 10px;
    color: #fff;
    cursor: pointer;
    display: inline-flex;
    font-size: 13px;
    font-weight: 600;
    gap: 6px;
    padding: 10px 18px;
    text-decoration: none;
}
.btn-new-delivery:hover {
    background: #001270;
    color: #fff;
}
@media (max-width: 575.98px) {
    .public-tool-band {
        padding: 28px 0 44px;
    }
    .public-tool-heading {
        align-items: flex-start;
    }
    .public-tool-heading h1 {
        font-size: 25px;
    }
    .public-tool-actions {
        display: block;
        margin-top: -4px;
    }
    .public-tool-action {
        justify-content: center;
        width: 100%;
    }
    .tracking-search-card,
    .tracking-card {
        padding: 20px;
    }
    .tracking-search-row {
        grid-template-columns: 1fr;
    }
    .tracking-header {
        flex-direction: column;
    }
    .track-actions {
        width: 100%;
    }
    .btn-share {
        flex: 1;
    }
    .shipment-info {
        align-items: flex-start;
        border-radius: 14px;
        flex-direction: column;
    }
    .tracking-progress { margin-left: 0; margin-right: 0; }
    .tracking-stage { font-size: 10px; padding-left: 2px; padding-right: 2px; }
    .tracking-stage-label { flex-direction: column; gap: 3px; }
    .tracking-stage-label > i { font-size: 18px; }
}
</style>

<script>
const SITE_URL = '<?= rtrim(SITE_URL, '/') ?>';
let currentTrackingNo = '';

const trackingForm = document.getElementById('trackingSearchForm');
const trackingInput = document.getElementById('trackingInput');
const trackingError = document.getElementById('trackingSearchError');
const trackingCard = document.getElementById('trackingCard');
const trackingContent = document.getElementById('trackingContent');

trackingForm.addEventListener('submit', function (event) {
    event.preventDefault();
    const trackingNo = trackingInput.value.trim().toUpperCase();
    if (!trackingNo) {
        trackingError.textContent = 'Please enter your tracking number.';
        return;
    }
    const url = new URL(window.location.href);
    url.searchParams.set('tracking', trackingNo);
    window.history.replaceState({}, '', url.toString());
    loadTracking(trackingNo);
});

trackingInput.addEventListener('input', function () {
    trackingInput.value = trackingInput.value.toUpperCase();
    trackingError.textContent = '';
});

function copyTracking() {
    if (!currentTrackingNo) return;
    navigator.clipboard.writeText(currentTrackingNo);
    alert('Tracking number copied!');
}

function shareTracking() {
    if (!currentTrackingNo) return;
    const url = new URL(window.location.href);
    url.searchParams.set('tracking', currentTrackingNo);
    if (navigator.share) {
        navigator.share({ title: 'Track Shipment', text: 'Tracking: ' + currentTrackingNo, url: url.toString() });
    } else {
        alert('Share this link: ' + url.toString());
    }
}

function loadTracking(trackingNo) {
    currentTrackingNo = trackingNo;
    trackingError.textContent = '';
    trackingCard.style.display = 'block';
    document.getElementById('trackingNumberLabel').textContent = trackingNo;
    document.getElementById('trackingProgress').innerHTML = '';
    document.getElementById('shipmentInfo').innerHTML = '';
    trackingContent.innerHTML = '<div class="loading"><span class="spinner-border spinner-border-sm text-primary"></span> Loading tracking details...</div>';

    fetch(`${SITE_URL}/api/tracking.php?tracking=${encodeURIComponent(trackingNo)}`)
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                renderTracking(data);
            } else {
                renderTrackingError(data.message || 'Tracking number not found.');
            }
        })
        .catch(() => renderTrackingError('Network error. Please try again.'));
}

function renderTrackingError(message) {
    document.getElementById('trackingProgress').innerHTML = '';
    document.getElementById('shipmentInfo').innerHTML = '';
    trackingContent.innerHTML = `<div class="alert alert-danger"><i class="bi bi-exclamation-triangle me-2"></i> ${esc(message)}</div>`;
}

function renderTracking(data) {
    const s = data.shipment;
    const events = data.events || [];
    currentTrackingNo = s.tracking_no || currentTrackingNo;
    document.getElementById('trackingNumberLabel').textContent = currentTrackingNo;

    document.getElementById('shipmentInfo').innerHTML = `
        <span>Origin: ${esc(s.pickup_city || '')}${s.pickup_pincode ? `, ${esc(s.pickup_pincode)}` : ''}${s.pickup_state ? `, ${esc(s.pickup_state)}` : ''}, ${esc(s.pickup_country || 'India')}</span>
        <span>Destination: ${esc(s.delivery_city || '')}${s.delivery_pincode ? `, ${esc(s.delivery_pincode)}` : ''}${s.delivery_state ? `, ${esc(s.delivery_state)}` : ''}, ${esc(s.delivery_country || 'India')}</span>
    `;

    renderTrackingProgress(s.status, events);

    let html = '<div class="timeline">';
    if (events.length === 0) {
        html = '<div class="no-events"><i class="bi bi-inbox"></i><p>No tracking updates yet</p></div>';
    } else {
        const timelineEvents = [...events].sort((a, b) => String(a.event_time || '').localeCompare(String(b.event_time || '')));
        for (let i = 0; i < timelineEvents.length; i++) {
            const e = timelineEvents[i];
            const isCompleted = i < timelineEvents.length - 1;
            const dtdcLabel = e.source === 'dtdc' ? '<span class="dtdc-badge">DTDC</span>' : '';
            html += `
            <div class="timeline-item ${isCompleted ? 'completed' : ''}">
                <div class="timeline-line"></div>
                <div class="timeline-dot"></div>
                <div class="timeline-heading">
                    <span class="timeline-status">${trackingStatusIcon(e.status)}${esc(e.status)} ${dtdcLabel}</span>
                    <span class="timeline-time">${formatTime(e.event_time)}</span>
                </div>
                ${e.location ? `<div class="timeline-location"><i class="bi bi-geo-alt me-1"></i>${esc(e.location)}</div>` : ''}
                ${e.next_destination ? `<div class="timeline-next"><i class="bi bi-arrow-right-circle me-1"></i>Next destination: ${esc(e.next_destination)}</div>` : ''}
                ${e.description ? `<div class="timeline-desc">${esc(e.description)}</div>` : ''}
                ${e.destination_details ? `<div class="timeline-desc">${esc(e.destination_details)}</div>` : ''}
            </div>`;
        }
    }
    html += '</div>';

    if (data.dtdc_live) {
        html += '<div class="alert alert-info mt-3"><i class="bi bi-info-circle me-2"></i> <strong>Live tracking</strong> powered by DTDC</div>';
    }
    if (data.dtdc_error) {
        html += `<div class="alert alert-warning mt-3"><i class="bi bi-exclamation-triangle me-2"></i> ${esc(data.dtdc_error)}</div>`;
    }

    trackingContent.innerHTML = html;
}

function renderTrackingProgress(shipmentStatus, events) {
    const stages = [
        ['Pickup Requested', 'pickup-location-box'],
        ['Booked', 'bi-box-arrow-in-down'],
        ['In Transit', 'bi-truck'],
        ['Out for Delivery', 'bi-box-seam'],
        ['Delivered', 'bi-box2-heart'],
    ];
    const latestStatus = events.length ? events[0].status : shipmentStatus;
    const normalized = String(latestStatus || shipmentStatus || '').toLowerCase().replace(/[_-]+/g, ' ').trim();
    const stageByStatus = {
        'pickup requested': 0,
        booked: 1,
        'picked up': 2,
        in_transit: 2,
        'in transit': 2,
        'on hold': 2,
        damage: 2,
        exception: 2,
        'return to origin': 2,
        returned: 2,
        out_for_delivery: 3,
        'out for delivery': 3,
        delivered: 4,
    };
    const stageIndex = stageByStatus[normalized] ?? stageByStatus[String(shipmentStatus || '').toLowerCase()] ?? 0;
    document.getElementById('trackingProgress').innerHTML = stages.map((stage, index) => `
        <div class="tracking-stage ${index < stageIndex ? 'done' : ''} ${index === stageIndex ? 'active' : ''}">
            <span class="tracking-stage-label">${trackingStageIcon(stage[1])}${stage[0]}</span>
        </div>`).join('');
}

function pickupRequestIcon() {
    return '<span class="pickup-location-box" aria-hidden="true"><i class="bi bi-geo-alt pickup-location-pin"></i><i class="bi bi-box-seam pickup-location-parcel"></i></span>';
}

function trackingStageIcon(icon) {
    return icon === 'pickup-location-box' ? pickupRequestIcon() : `<i class="bi ${icon}" aria-hidden="true"></i>`;
}

function trackingStatusIcon(status) {
    const normalized = String(status || '').toLowerCase().replace(/[_-]+/g, ' ').trim();
    if (normalized === 'pickup requested') return pickupRequestIcon();
    const icons = {
        booked: 'bi-box-arrow-in-down',
        'picked up': 'bi-box-seam',
        'in transit': 'bi-truck',
        'out for delivery': 'bi-box-seam',
        delivered: 'bi-box2-heart',
        'on hold': 'bi-pause-circle',
        'return to origin': 'bi-arrow-return-left',
        damage: 'bi-exclamation-triangle',
        exception: 'bi-exclamation-octagon',
    };
    return `<i class="bi ${icons[normalized] || 'bi-box-seam'}" aria-hidden="true"></i>`;
}

function formatTime(dt) {
    const d = new Date(dt);
    if (Number.isNaN(d.getTime())) return '';
    const date = d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
    const time = d.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit', hour12: true }).replace(' ', '');
    return `<span>${date}</span><span class="timeline-time-divider" aria-hidden="true"></span><span>${time}</span>`;
}

function formatDate(dt) {
    const d = new Date(dt);
    if (Number.isNaN(d.getTime())) return '-';
    return d.toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' });
}

function formatWeight(kg) {
    const value = parseFloat(kg) || 0;
    return value.toFixed(3).replace(/\.?0+$/, '') + ' kg';
}

function esc(s) {
    return String(s || '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#039;');
}

if (trackingInput.value.trim()) {
    loadTracking(trackingInput.value.trim().toUpperCase());
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
