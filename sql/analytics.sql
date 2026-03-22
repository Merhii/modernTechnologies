SELECT COUNT(*) AS total_computers FROM computers;

SELECT type, COUNT(*) AS total_by_type
FROM computers
GROUP BY type;

SELECT AVG(price) AS average_price
FROM computers;
