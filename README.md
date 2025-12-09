WITH RECURSIVE dates(day) AS (
-- Startdatum hardcoded
SELECT date('2025-12-01')
UNION ALL
-- Elke keer +1 dag tot einddatum
SELECT date(day, '+1 day')
FROM dates
WHERE day < date('2025-12-31')
)

SELECT
d.day AS date,
COUNT(v.id) AS visitors
FROM dates d
LEFT JOIN reservations r
ON DATE(r.date) = d.day
LEFT JOIN visitors v
ON v.reservation_id = r.id
GROUP BY d.day
ORDER BY d.day;
