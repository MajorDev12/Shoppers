INSERT INTO users (first_name, last_name, email, password, phone, address)
VALUES 
('John', 'Doe', 'john@example.com', 'hashed_password_1', '1234567890', '123 Main Street'),
('Jane', 'Smith', 'jane@example.com', 'hashed_password_2', '0987654321', '456 Elm Street');



INSERT INTO admins (username, email, password, role)
VALUES
('admin1', 'admin1@example.com', 'admin_pass_1', 'superadmin'),
('editor1', 'editor1@example.com', 'editor_pass_1', 'editor');



-- Categories
INSERT INTO categories (name, slug)
VALUES 
('Clothing', 'clothing'),
('Electronics', 'electronics');

-- Subcategories
INSERT INTO subcategories (category_id, name, slug)
VALUES
(1, 'Men', 'men'),
(1, 'Women', 'women'),
(2, 'Phones', 'phones'),
(2, 'Laptops', 'laptops');



INSERT INTO products (name, slug, description, original_price, price, discount_percent, stock, category_id, subcategory_id)
VALUES
('Men T-Shirt', 'men-tshirt', 'Comfortable cotton t-shirt.', 2,500, 2,000, 10, 50, 1, 1),
('Women Jacket', 'women-jacket', 'Stylish leather jacket.', 2,500, 1,750, 15, 30, 1, 2),
('iPhone 14', 'iphone-14', 'Latest Apple smartphone.', 120,000, 115,000, 5, 15, 2, 3),
('Gaming Laptop', 'gaming-laptop', 'High-performance laptop.', 20,500, 17,000, 20, 10, 2, 4);



INSERT INTO product_images (product_id, image_url, is_main)
VALUES
(1, 'images/men_tshirt_1.jpg', TRUE),
(1, 'images/men_tshirt_2.jpg', FALSE),
(2, 'images/women_jacket_1.jpg', TRUE),
(3, 'images/iphone14_1.jpg', TRUE),
(4, 'images/gaming_laptop_1.jpg', TRUE),
(4, 'images/gaming_laptop_2.jpg', FALSE);



INSERT INTO cart_items (user_id, product_id, quantity)
VALUES
(1, 1, 2),  -- John wants 2 t-shirts
(2, 3, 1);  -- Jane wants 1 iPhone



-- Orders
INSERT INTO orders (user_id, total, status)
VALUES 
(1, 40.00, 'pending'),
(2, 999.00, 'processing');

-- Order Items
INSERT INTO order_items (order_id, product_id, quantity, price)
VALUES
(1, 1, 2, 20.00),  -- 2 T-Shirts
(2, 3, 1, 999.00); -- 1 iPhone



INSERT INTO reviews (user_id, product_id, rating, comment)
VALUES
(1, 1, 4, 'Good quality and fits well.'),
(2, 3, 5, 'Absolutely love this phone!');
