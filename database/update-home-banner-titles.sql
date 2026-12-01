-- Run against the site's database. Updates only the first three published
-- banners in the same order used by the homepage; leaves all other fields intact.
START TRANSACTION;

CREATE TEMPORARY TABLE banner_title_updates (
    banner_id INT UNSIGNED PRIMARY KEY,
    new_title VARCHAR(180) NOT NULL
);

INSERT INTO banner_title_updates (banner_id, new_title)
SELECT id, CASE position
    WHEN 1 THEN 'On-Time Pickup & Delivery with Money-Back Guarantee'
    WHEN 2 THEN 'Your Trusted Partner for Time-Critical & Industrial Shipments'
    WHEN 3 THEN 'Specialized Logistics for Laptops, Electronics & Corporate Shipments'
END
FROM (
    SELECT id, ROW_NUMBER() OVER (ORDER BY sort_order ASC, id DESC) AS position
    FROM home_banners
    WHERE status = 'published'
) AS published_banners
WHERE position <= 3;

-- Avoid a partial update if fewer than three banners are published.
SET @banner_update_count = (SELECT COUNT(*) FROM banner_title_updates);
UPDATE home_banners AS banner
JOIN banner_title_updates AS updates ON updates.banner_id = banner.id
SET banner.title = updates.new_title
WHERE @banner_update_count = 3;

SELECT banner.id, banner.title, banner.sort_order
FROM home_banners AS banner
JOIN banner_title_updates AS updates ON updates.banner_id = banner.id
ORDER BY banner.sort_order ASC, banner.id DESC;

DROP TEMPORARY TABLE banner_title_updates;
COMMIT;
