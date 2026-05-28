-- Online Shop Database — Franco Midterm Project
DROP DATABASE IF EXISTS OnlineShopDB;
CREATE DATABASE OnlineShopDB;
USE OnlineShopDB;

CREATE TABLE categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL,
    description TEXT
);

CREATE TABLE suppliers (
    supplier_id INT AUTO_INCREMENT PRIMARY KEY,
    supplier_name VARCHAR(100) NOT NULL,
    contact_person VARCHAR(100),
    phone VARCHAR(20),
    email VARCHAR(100),
    city VARCHAR(50),
    country VARCHAR(50)
);

CREATE TABLE customers (
    customer_id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(20),
    address VARCHAR(200),
    city VARCHAR(50),
    country VARCHAR(50)
);

CREATE TABLE products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(150) NOT NULL,
    category_id INT,
    supplier_id INT,
    price DECIMAL(10,2) NOT NULL,
    description TEXT,
    FOREIGN KEY (category_id) REFERENCES categories(category_id) ON DELETE SET NULL,
    FOREIGN KEY (supplier_id) REFERENCES suppliers(supplier_id) ON DELETE SET NULL
);

CREATE TABLE inventory (
    inventory_id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL UNIQUE,
    stock_quantity INT NOT NULL DEFAULT 0,
    min_stock_level INT NOT NULL DEFAULT 10,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE
);

CREATE TABLE orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    order_date DATE NOT NULL,
    status VARCHAR(50) DEFAULT 'Pending',
    total_amount DECIMAL(12,2) DEFAULT 0,
    FOREIGN KEY (customer_id) REFERENCES customers(customer_id) ON DELETE CASCADE
);

CREATE TABLE order_items (
    order_item_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    unit_price DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE
);

CREATE TABLE payments (
    payment_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    payment_date DATE NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE
);

CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL
);

INSERT INTO users (username, password_hash, full_name) VALUES
('admin', '$2y$10$3Tj4WBWOxFL0s5xBNAz/8OSXqAR6zmScAz6Z4eSYHJ4O46QB5iyua', 'Administrator');

INSERT INTO categories (category_name, description) VALUES
('Electronics','Gadgets'),('Clothing','Apparel'),('Home & Kitchen','Household'),
('Sports','Fitness'),('Books','Reading'),('Beauty','Cosmetics'),('Toys','Kids'),
('Automotive','Car parts'),('Garden','Outdoor'),('Office','Supplies');

INSERT INTO suppliers (supplier_name, contact_person, phone, email, city, country) VALUES
('TechSource','Maria Lopez','555-1001','maria@tech.com','San Jose','USA'),
('FashionHub','James Chen','555-1002','james@fashion.com','Los Angeles','USA'),
('HomeMart','Anna Kim','555-1003','anna@home.com','Seattle','USA'),
('SportPro','Carlos Ruiz','555-1004','carlos@sport.com','Miami','USA'),
('BookWorld','Emily Davis','555-1005','emily@book.com','Boston','USA'),
('GlowBeauty','Priya Shah','555-1006','priya@glow.com','Chicago','USA'),
('ToyLand','Mike Brown','555-1007','mike@toy.com','Dallas','USA'),
('AutoParts','Lisa Wang','555-1008','lisa@auto.com','Houston','USA'),
('GreenGarden','Tom Green','555-1009','tom@garden.com','Portland','USA'),
('OfficeDirect','Nina Patel','555-1010','nina@office.com','New York','USA');

INSERT INTO customers (first_name, last_name, email, phone, address, city, country) VALUES
('John','Smith','john@email.com','555-2001','123 Main St','New York','USA'),
('Emma','Johnson','emma@email.com','555-2002','45 Oak Ave','Los Angeles','USA'),
('Liam','Williams','liam@email.com','555-2003','78 Pine Rd','Chicago','USA'),
('Olivia','Brown','olivia@email.com','555-2004','12 Elm St','Houston','USA'),
('Noah','Jones','noah@email.com','555-2005','90 Maple Dr','Phoenix','USA'),
('Ava','Garcia','ava@email.com','555-2006','34 Cedar Ln','Philadelphia','USA'),
('Ethan','Miller','ethan@email.com','555-2007','56 Birch Way','San Antonio','USA'),
('Sophia','Davis','sophia@email.com','555-2008','22 Willow Ct','San Diego','USA'),
('Mason','Rodriguez','mason@email.com','555-2009','67 Spruce St','Dallas','USA'),
('Isabella','Martinez','bella@email.com','555-2010','89 Ash Blvd','San Jose','USA'),
('James','Anderson','james@email.com','555-2011','11 Lake View','Toronto','Canada'),
('Mia','Taylor','mia@email.com','555-2012','33 River Rd','London','UK');

INSERT INTO products (product_name, category_id, supplier_id, price, description) VALUES
('Wireless Earbuds',1,1,79.99,'Bluetooth earbuds'),
('Smart Watch',1,1,199.99,'Fitness watch'),
('Denim Jacket',2,2,59.99,'Blue denim'),
('Running Shoes',4,4,89.99,'Trainers'),
('Coffee Maker',3,3,49.99,'12-cup brewer'),
('Yoga Mat',4,4,24.99,'Non-slip mat'),
('Mystery Novel',5,5,14.99,'Fiction'),
('Face Serum',6,6,34.99,'Vitamin C'),
('Blocks Set',7,7,29.99,'100 pieces'),
('Phone Mount',8,8,19.99,'Dashboard mount'),
('Garden Kit',9,9,44.99,'5-piece'),
('Notebook Pack',10,10,12.99,'Pack of 3');

INSERT INTO inventory (product_id, stock_quantity, min_stock_level) VALUES
(1,120,20),(2,85,15),(3,200,25),(4,150,20),(5,60,10),(6,8,15),
(7,300,30),(8,45,10),(9,95,12),(10,5,8),(11,70,10),(12,500,50);

INSERT INTO orders (customer_id, order_date, status, total_amount) VALUES
(1,'2026-04-01','Delivered',279.98),(2,'2026-04-03','Shipped',149.98),(3,'2026-04-05','Processing',89.99),
(4,'2026-04-08','Delivered',64.98),(5,'2026-04-10','Pending',199.99),(6,'2026-04-12','Delivered',44.98),
(7,'2026-04-15','Cancelled',0),(8,'2026-04-18','Shipped',124.97),(9,'2026-04-20','Delivered',59.99),
(10,'2026-04-22','Processing',214.96),(1,'2026-05-01','Delivered',79.99),(3,'2026-05-05','Pending',49.99);

INSERT INTO order_items (order_id, product_id, quantity, unit_price, subtotal) VALUES
(1,1,1,79.99,79.99),(1,2,1,199.99,199.99),(2,3,1,59.99,59.99),(2,4,1,89.99,89.99),
(3,4,1,89.99,89.99),(4,5,1,49.99,49.99),(4,12,1,12.99,12.99),(5,2,1,199.99,199.99),
(6,6,1,24.99,24.99),(6,12,1,12.99,12.99),(8,7,2,14.99,29.98),(8,8,2,34.99,69.98),(8,9,1,29.99,29.99),
(9,3,1,59.99,59.99),(10,1,2,79.99,159.98),(10,10,2,19.99,39.98),(10,11,1,44.99,44.99),
(11,1,1,79.99,79.99),(12,5,1,49.99,49.99);

INSERT INTO payments (order_id, payment_date, payment_method, amount) VALUES
(1,'2026-04-01','Credit Card',279.98),(2,'2026-04-03','PayPal',149.98),(3,'2026-04-05','Credit Card',89.99),
(4,'2026-04-08','Debit Card',64.98),(5,'2026-04-10','Credit Card',199.99),(6,'2026-04-12','COD',44.98),
(8,'2026-04-18','Credit Card',124.97),(9,'2026-04-20','PayPal',59.99),(10,'2026-04-22','Credit Card',214.96),
(11,'2026-05-01','Debit Card',79.99),(12,'2026-05-05','Credit Card',49.99),(2,'2026-04-04','Gift Card',25.00);
