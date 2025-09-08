-- Insert default admin
INSERT INTO admins (username, email, password, full_name) VALUES 
('admin', 'admin@dairy.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator');
-- Password: admin123

-- Insert categories
INSERT INTO categories (name, description) VALUES 
('Milk Products', 'Fresh milk and milk-based beverages'),
('Cheese', 'Various types of cheese products'),
('Yogurt & Curd', 'Yogurt, curd and fermented dairy products'),
('Butter & Ghee', 'Butter, ghee and cooking dairy products'),
('Ice Cream', 'Ice cream and frozen dairy desserts');

-- Insert sample users
INSERT INTO users (username, email, password, full_name, phone, address) VALUES 
('john_doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'John Doe', '9876543210', '123 Main Street, Mumbai, Maharashtra'),
('jane_smith', 'jane@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Jane Smith', '9876543211', '456 Oak Avenue, Delhi, India'),
('mike_wilson', 'mike@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Mike Wilson', '9876543212', '789 Pine Road, Bangalore, Karnataka');
-- Password for all users: password123

-- Insert sample products
INSERT INTO products (name, description, price, stock_quantity, category_id, image) VALUES 
('Fresh Whole Milk', 'Premium quality fresh whole milk from local farms. Rich in calcium and protein, perfect for daily consumption. Pasteurized and homogenized for safety and taste.', 45.00, 50, 1, 'milk_whole.jpg'),

('Organic Skimmed Milk', 'Organic skimmed milk with 0% fat content. Ideal for health-conscious consumers. Sourced from certified organic farms with no artificial additives.', 55.00, 35, 1, 'milk_skimmed.jpg'),

('Mozzarella Cheese', 'Fresh mozzarella cheese perfect for pizzas and salads. Creamy texture with mild flavor. Made from buffalo milk using traditional methods.', 180.00, 25, 2, 'cheese_mozzarella.jpg'),

('Aged Cheddar Cheese', 'Premium aged cheddar cheese with sharp flavor. Aged for 12 months for perfect taste and texture. Great for sandwiches and cooking.', 220.00, 20, 2, 'cheese_cheddar.jpg'),

('Greek Yogurt', 'Thick and creamy Greek yogurt packed with probiotics. High protein content and low sugar. Available in natural flavor without artificial additives.', 85.00, 40, 3, 'yogurt_greek.jpg'),

('Fresh Curd', 'Fresh homemade style curd with natural taste. Made from pure milk with live cultures. Perfect for Indian meals and healthy digestion.', 35.00, 60, 3, 'curd_fresh.jpg'),

('Salted Butter', 'Premium quality salted butter made from fresh cream. Perfect for cooking, baking, and spreading. Rich taste and smooth texture.', 120.00, 30, 4, 'butter_salted.jpg'),

('Pure Ghee', 'Traditional pure ghee made from cow milk. Clarified butter with rich aroma and taste. Ideal for Indian cooking and Ayurvedic benefits.', 450.00, 15, 4, 'ghee_pure.jpg'),

('Vanilla Ice Cream', 'Premium vanilla ice cream made with real vanilla beans. Creamy texture with rich flavor. Made with fresh cream and natural ingredients.', 150.00, 25, 5, 'icecream_vanilla.jpg'),

('Chocolate Ice Cream', 'Rich chocolate ice cream made with Belgian cocoa. Indulgent treat with smooth texture. Perfect for dessert lovers and special occasions.', 160.00, 20, 5, 'icecream_chocolate.jpg');

-- Insert sample orders
INSERT INTO orders (user_id, total_amount, status, delivery_address) VALUES 
(1, 270.00, 'delivered', '123 Main Street, Mumbai, Maharashtra'),
(2, 185.00, 'confirmed', '456 Oak Avenue, Delhi, India'),
(3, 95.00, 'pending', '789 Pine Road, Bangalore, Karnataka'),
(1, 450.00, 'delivered', '123 Main Street, Mumbai, Maharashtra');

-- Insert sample order items
INSERT INTO order_items (order_id, product_id, quantity, price) VALUES 
-- Order 1 items
(1, 1, 2, 45.00),  -- 2x Fresh Whole Milk
(1, 5, 2, 85.00),  -- 2x Greek Yogurt
(1, 7, 1, 120.00), -- 1x Salted Butter

-- Order 2 items  
(2, 3, 1, 180.00), -- 1x Mozzarella Cheese
(2, 6, 1, 35.00),  -- 1x Fresh Curd

-- Order 3 items
(3, 2, 1, 55.00),  -- 1x Organic Skimmed Milk
(3, 6, 1, 35.00),  -- 1x Fresh Curd

-- Order 4 items
(4, 8, 1, 450.00); -- 1x Pure Ghee
