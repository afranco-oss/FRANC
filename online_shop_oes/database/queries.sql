-- 10 Sample MySQL Queries — Online Shop (Franco Midterm Project)
USE OnlineShopDB;

-- 1. Display customers from USA
SELECT * FROM customers WHERE country = 'USA';

-- 2. List top 10 most expensive products
SELECT * FROM products ORDER BY price DESC LIMIT 10;

-- 3. Total orders per customer
SELECT c.first_name, c.last_name, COUNT(o.order_id) AS total_orders,
       SUM(o.total_amount) AS total_spent
FROM customers c
LEFT JOIN orders o ON c.customer_id = o.customer_id
GROUP BY c.customer_id
ORDER BY total_spent DESC;

-- 4. Products with low inventory (below min_stock_level)
SELECT p.product_name, i.stock_quantity, i.min_stock_level
FROM products p
JOIN inventory i ON p.product_id = i.product_id
WHERE i.stock_quantity <= i.min_stock_level;

-- 5. Most popular categories by total sales
SELECT cat.category_name, SUM(oi.quantity * oi.unit_price) AS total_sales
FROM categories cat
JOIN products p ON cat.category_id = p.category_id
JOIN order_items oi ON p.product_id = oi.product_id
GROUP BY cat.category_id
ORDER BY total_sales DESC;

-- 6. Orders status summary
SELECT status, COUNT(*) AS order_count, SUM(total_amount) AS total_value
FROM orders
GROUP BY status;

-- 7. Customer orders from specific city
SELECT c.first_name, c.last_name, o.order_id, o.order_date, o.total_amount
FROM customers c
JOIN orders o ON c.customer_id = o.customer_id
WHERE c.city = 'New York';

-- 8. Average product price by category
SELECT cat.category_name, AVG(p.price) AS avg_price
FROM categories cat
JOIN products p ON cat.category_id = p.category_id
GROUP BY cat.category_id;

-- 9. Top 5 best-selling products
SELECT p.product_name, SUM(oi.quantity) AS total_sold, SUM(oi.subtotal) AS total_revenue
FROM products p
JOIN order_items oi ON p.product_id = oi.product_id
GROUP BY p.product_id
ORDER BY total_sold DESC
LIMIT 5;

-- 10. Recent orders (last 30 days) with customer info
SELECT o.order_id, o.order_date, o.total_amount, o.status,
       CONCAT(c.first_name, ' ', c.last_name) AS customer_name
FROM orders o
JOIN customers c ON o.customer_id = c.customer_id
WHERE o.order_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
ORDER BY o.order_date DESC;
