CREATE DATABASE IF NOT EXISTS food_ordering_role3;
USE food_ordering_role3;

DROP TABLE IF EXISTS platform_settings;
DROP TABLE IF EXISTS complaints;
DROP TABLE IF EXISTS delivery_addresses;
DROP TABLE IF EXISTS saved_restaurants;
DROP TABLE IF EXISTS reviews;
DROP TABLE IF EXISTS delivery_assignments;
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS delivery_agents;
DROP TABLE IF EXISTS discounts;
DROP TABLE IF EXISTS menu_items;
DROP TABLE IF EXISTS menu_categories;
DROP TABLE IF EXISTS restaurants;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    role ENUM('customer', 'manager', 'agent', 'admin') NOT NULL,
    profile_pic VARCHAR(255) DEFAULT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE restaurants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    manager_id INT NOT NULL,
    name VARCHAR(160) NOT NULL,
    description TEXT,
    cuisine_type VARCHAR(80) NOT NULL,
    address VARCHAR(255) NOT NULL,
    city VARCHAR(80) NOT NULL,
    logo_path VARCHAR(255) DEFAULT NULL,
    opening_hours VARCHAR(120) DEFAULT NULL,
    delivery_radius_km DECIMAL(5,2) NOT NULL DEFAULT 5.00,
    is_open TINYINT(1) NOT NULL DEFAULT 1,
    is_approved TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (manager_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE menu_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    restaurant_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    display_order INT NOT NULL DEFAULT 0,
    FOREIGN KEY (restaurant_id) REFERENCES restaurants(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    restaurant_id INT NOT NULL,
    category_id INT NOT NULL,
    name VARCHAR(140) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image_path VARCHAR(255) DEFAULT NULL,
    is_available TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (restaurant_id) REFERENCES restaurants(id),
    FOREIGN KEY (category_id) REFERENCES menu_categories(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE discounts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    menu_item_id INT NOT NULL,
    restaurant_id INT NOT NULL,
    discount_pct DECIMAL(5,2) NOT NULL,
    valid_from DATE NOT NULL,
    valid_until DATE NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    FOREIGN KEY (menu_item_id) REFERENCES menu_items(id),
    FOREIGN KEY (restaurant_id) REFERENCES restaurants(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE delivery_agents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    vehicle_type VARCHAR(60) NOT NULL,
    is_online TINYINT(1) NOT NULL DEFAULT 0,
    current_location_text VARCHAR(160) DEFAULT NULL,
    total_earnings DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    is_approved TINYINT(1) NOT NULL DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    restaurant_id INT NOT NULL,
    agent_id INT DEFAULT NULL,
    delivery_address VARCHAR(255) NOT NULL,
    special_instructions VARCHAR(255) DEFAULT NULL,
    payment_method ENUM('Cash', 'Card') NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    delivery_fee DECIMAL(10,2) NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'accepted', 'preparing', 'ready', 'picked_up', 'delivered', 'cancelled') NOT NULL DEFAULT 'pending',
    estimated_delivery_minutes INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES users(id),
    FOREIGN KEY (restaurant_id) REFERENCES restaurants(id),
    FOREIGN KEY (agent_id) REFERENCES delivery_agents(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    menu_item_id INT NOT NULL,
    quantity INT NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (menu_item_id) REFERENCES menu_items(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE delivery_assignments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    agent_id INT NOT NULL,
    assigned_at DATETIME NOT NULL,
    picked_up_at DATETIME DEFAULT NULL,
    delivered_at DATETIME DEFAULT NULL,
    status ENUM('accepted', 'picked_up', 'on_the_way', 'delivered', 'declined') NOT NULL DEFAULT 'accepted',
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (agent_id) REFERENCES delivery_agents(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    customer_id INT NOT NULL,
    restaurant_id INT NOT NULL,
    rating TINYINT NOT NULL,
    comment TEXT,
    manager_reply TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (customer_id) REFERENCES users(id),
    FOREIGN KEY (restaurant_id) REFERENCES restaurants(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE saved_restaurants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    restaurant_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES users(id),
    FOREIGN KEY (restaurant_id) REFERENCES restaurants(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE delivery_addresses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    label VARCHAR(80) NOT NULL,
    address_line VARCHAR(255) NOT NULL,
    city VARCHAR(80) NOT NULL,
    is_default TINYINT(1) NOT NULL DEFAULT 0,
    FOREIGN KEY (customer_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE complaints (
    id INT AUTO_INCREMENT PRIMARY KEY,
    submitter_id INT NOT NULL,
    agent_id INT DEFAULT NULL,
    subject VARCHAR(160) NOT NULL,
    description TEXT NOT NULL,
    status ENUM('open', 'resolved') NOT NULL DEFAULT 'open',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (submitter_id) REFERENCES users(id),
    FOREIGN KEY (agent_id) REFERENCES delivery_agents(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE platform_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO users (id, name, email, password_hash, phone, role, is_active) VALUES
(1, 'Jui Delivery', 'agent@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '01710000001', 'agent', 1),
(2, 'Nadia Customer', 'customer@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '01710000002', 'customer', 1),
(3, 'Tithi Manager', 'manager@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '01710000003', 'manager', 1);

INSERT INTO delivery_agents (id, user_id, vehicle_type, is_online, current_location_text, total_earnings, is_approved) VALUES
(1, 1, 'Motorbike', 1, 'Bashundhara R/A', 75.00, 1);

INSERT INTO restaurants (id, manager_id, name, description, cuisine_type, address, city, opening_hours, delivery_radius_km, is_open, is_approved) VALUES
(1, 3, 'Campus Kitchen', 'Simple meals near the university area.', 'Bangladeshi', 'Near Jamuna Future Park, Bashundhara R/A', 'Dhaka', '10:00 AM - 10:00 PM', 8.00, 1, 1);

INSERT INTO menu_categories (id, restaurant_id, name, display_order) VALUES
(1, 1, 'Rice Meals', 1),
(2, 1, 'Drinks', 2);

INSERT INTO menu_items (id, restaurant_id, category_id, name, description, price, is_available) VALUES
(1, 1, 1, 'Chicken Biryani', 'Single serving chicken biryani.', 220.00, 1),
(2, 1, 1, 'Beef Tehari', 'Traditional beef tehari.', 180.00, 1),
(3, 1, 2, 'Borhani', 'Cold borhani drink.', 60.00, 1);

INSERT INTO orders
(id, customer_id, restaurant_id, agent_id, delivery_address, special_instructions, payment_method, subtotal, delivery_fee, total_amount, status, estimated_delivery_minutes, created_at)
VALUES
(1, 2, 1, NULL, 'House 12, Road 7, Block C, Bashundhara R/A, Dhaka', 'Call before arriving.', 'Cash', 280.00, 60.00, 340.00, 'ready', 25, NOW() - INTERVAL 20 MINUTE),
(2, 2, 1, NULL, 'House 09, Block B, Bashundhara R/A, Dhaka', 'Leave with the security guard if I am late.', 'Card', 400.00, 65.00, 465.00, 'ready', 30, NOW() - INTERVAL 10 MINUTE),
(3, 2, 1, 1, 'Koila Bari, Kuratuli, Dhaka', NULL, 'Cash', 220.00, 75.00, 295.00, 'delivered', 20, NOW() - INTERVAL 1 DAY);

INSERT INTO order_items (order_id, menu_item_id, quantity, unit_price) VALUES
(1, 1, 1, 220.00),
(1, 3, 1, 60.00),
(2, 2, 2, 180.00),
(2, 3, 1, 40.00),
(3, 1, 1, 220.00);

INSERT INTO delivery_assignments (order_id, agent_id, assigned_at, picked_up_at, delivered_at, status) VALUES
(3, 1, NOW() - INTERVAL 1 DAY - INTERVAL 45 MINUTE, NOW() - INTERVAL 1 DAY - INTERVAL 30 MINUTE, NOW() - INTERVAL 1 DAY, 'delivered');

INSERT INTO complaints (submitter_id, agent_id, subject, description, status) VALUES
(2, 1, 'Late delivery', 'The food arrived later than expected on a previous order.', 'resolved');

INSERT INTO platform_settings (setting_key, setting_value) VALUES
('delivery_fee_base', '60'),
('commission_rate', '10');
