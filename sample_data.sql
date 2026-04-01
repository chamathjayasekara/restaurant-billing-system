-- c:\xampp\htdocs\POS System\sample_data.sql

USE pos_db;

-- 1. Insert Categories
INSERT INTO categories (name) VALUES 
('Main Course'),
('Beverages'),
('Desserts'),
('Starters'),
('Pizzas');

-- 2. Insert Menu Items (Sample Data)
INSERT INTO menu_items (name, category_id, price, image, status) VALUES 
('Classic Cheeseburger', 1, 12.50, NULL, 'Available'),
('Chicken Tikka Masala', 1, 15.00, NULL, 'Available'),
('Grilled Salmon', 1, 18.25, NULL, 'Available'),
('Cappuccino', 2, 4.50, NULL, 'Available'),
('Fresh Lime Soda', 2, 3.75, NULL, 'Available'),
('Chocolate Brownie', 3, 6.50, NULL, 'Available'),
('Strawberry Cheesecake', 3, 7.25, NULL, 'Available'),
('Crispy Onion Rings', 4, 5.50, NULL, 'Available'),
('Garlic Breadsticks', 4, 4.25, NULL, 'Available'),
('Pepperoni Pizza', 5, 14.50, NULL, 'Available');

-- 3. Default Admin User
-- Default password: admin123 (hashed)
INSERT IGNORE INTO users (username, password, role) VALUES 
('admin', '$2y$10$klva67NWS3OUCWxz85Feuu9iFbYrv5epDhB8pUqq.Wlx3YEdr6gLq', 'Admin'),
('mokdd', '$2y$10$JGexGCuj.dS6TzgBNJgS7.N33.k.o3NiuHzXw/UglqZfi0SAqm7Ne', 'Admin'),
('Admin', '$2y$10$mcTvkPneaUb7b/LNK3w0N.B7Wtpc6ZcF5df3aVMgj2HrJnr12hzn.', 'Admin');

-- 4. Initial Restaurant Settings
INSERT INTO settings (business_name, business_address, business_phone, tax_percent, currency_symbol) 
VALUES ('Star Restaurant & Hotel', '123 Food Street, Downtown, City', '+1 234 567 890', 5.00, '$');
