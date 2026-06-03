-- Drop existing database if it exists
DROP DATABASE IF EXISTS agro_connect;

-- Create new database
CREATE DATABASE agro_connect;

-- Use the database
USE agro_connect;

-- =====================================================
-- TABLE 1: users (for farmers, buyers, and admins)
-- =====================================================
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    fullname VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL UNIQUE,
    email VARCHAR(100) DEFAULT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('farmer', 'buyer', 'admin') DEFAULT 'farmer',
    location VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================================
-- TABLE 2: products (for farmer listings)
-- =====================================================
CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    farmer_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    quantity VARCHAR(50) NOT NULL,
    unit VARCHAR(20) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    status ENUM('available', 'sold', 'pending') DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (farmer_id) REFERENCES users(id) ON DELETE CASCADE
);

-- =====================================================
-- TABLE 3: messages (communication between users)
-- =====================================================
CREATE TABLE messages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    sender_id INT NOT NULL,
    receiver_id INT NOT NULL,
    product_id INT DEFAULT NULL,
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
);

-- =====================================================
-- TABLE 4: market_prices (current market prices)
-- =====================================================
CREATE TABLE market_prices (
    id INT PRIMARY KEY AUTO_INCREMENT,
    crop_name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    location VARCHAR(255) NOT NULL,
    date DATE NOT NULL,
    source VARCHAR(100) DEFAULT 'Admin'
);

-- =====================================================
-- TABLE 5: extension_tips (farming advice)
-- =====================================================
CREATE TABLE extension_tips (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL,
    content TEXT NOT NULL,
    category VARCHAR(50) DEFAULT 'general',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================================
-- TABLE 6: sms_logs (track SMS notifications)
-- =====================================================
CREATE TABLE sms_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    phone VARCHAR(20) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('pending', 'sent', 'delivered', 'failed') DEFAULT 'pending',
    sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================================
-- TABLE 7: transactions (record purchases)
-- =====================================================
CREATE TABLE transactions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    product_id INT NOT NULL,
    buyer_id INT NOT NULL,
    farmer_id INT NOT NULL,
    quantity_sold VARCHAR(50),
    total_price DECIMAL(10,2),
    status ENUM('pending', 'completed', 'cancelled') DEFAULT 'pending',
    transaction_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (buyer_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (farmer_id) REFERENCES users(id) ON DELETE CASCADE
);

-- =====================================================
-- INSERT USERS (Farmers, Buyers, and Admin)
-- Password for all users is: password123 (MD5 hash)
-- =====================================================

-- Insert Admin User
INSERT INTO users (fullname, phone, email, password, role, location, created_at) VALUES
('System Administrator', '0240000000', 'admin@agroconnect.com', MD5('password123'), 'admin', 'Head Office - Accra', NOW());

-- Insert Farmers (10 farmers)
INSERT INTO users (fullname, phone, email, password, role, location, created_at) VALUES
('Kwame Mensah', '0241000001', 'kwame.mensah@gmail.com', MD5('password123'), 'farmer', 'Kumasi - Ashanti Region', NOW()),
('Adwoa Serwaa', '0241000002', 'adwoa.serwaa@yahoo.com', MD5('password123'), 'farmer', 'Obuasi - Ashanti Region', NOW()),
('Yaw Asante', '0241000003', 'yaw.asante@gmail.com', MD5('password123'), 'farmer', 'Mampong - Ashanti Region', NOW()),
('Nana Ama Darko', '0241000004', 'nana.ama@outlook.com', MD5('password123'), 'farmer', 'Dodowa - Greater Accra', NOW()),
('Kofi Asare', '0241000005', 'kofi.asare@gmail.com', MD5('password123'), 'farmer', 'Ada - Greater Accra', NOW()),
('Ama Serwaa', '0241000006', 'ama.serwaa@gmail.com', MD5('password123'), 'farmer', 'Koforidua - Eastern Region', NOW()),
('Eric Nkansah', '0241000007', 'eric.nkansah@yahoo.com', MD5('password123'), 'farmer', 'Nsawam - Eastern Region', NOW()),
('Efua Tawiah', '0241000008', 'efua.tawiah@gmail.com', MD5('password123'), 'farmer', 'Cape Coast - Central Region', NOW()),
('Kojo Bentil', '0241000009', 'kojo.bentil@outlook.com', MD5('password123'), 'farmer', 'Winneba - Central Region', NOW()),
('Alhassan Mohammed', '0241000010', 'alhassan.mohammed@gmail.com', MD5('password123'), 'farmer', 'Tamale - Northern Region', NOW());

-- Insert Buyers (10 buyers)
INSERT INTO users (fullname, phone, email, password, role, location, created_at) VALUES
('Sarah Johnson', '0242000001', 'sarah.johnson@restaurant.com', MD5('password123'), 'buyer', 'Airport - Accra', NOW()),
('Michael Osei', '0242000002', 'michael.osei@hotel.com', MD5('password123'), 'buyer', 'Ridge - Accra', NOW()),
('Mama Akua', '0242000003', 'mama.akua@gmail.com', MD5('password123'), 'buyer', 'Makola Market - Accra', NOW()),
('Aunty Abena', '0242000004', 'abena.trader@yahoo.com', MD5('password123'), 'buyer', 'Agbogbloshie Market - Accra', NOW()),
('James Mensah', '0242000005', 'james.mensah@foodprocessing.com', MD5('password123'), 'buyer', 'Tema - Greater Accra', NOW()),
('Grace Amponsah', '0242000006', 'grace.amponsah@agroprocessor.com', MD5('password123'), 'buyer', 'Spintex - Accra', NOW()),
('David Quarshie', '0242000007', 'david.quarshie@supermarket.com', MD5('password123'), 'buyer', 'Osu - Accra', NOW()),
('Patricia Adjei', '0242000008', 'patricia.adjei@retail.com', MD5('password123'), 'buyer', 'Madina - Accra', NOW()),
('Thomas Agyekum', '0242000009', 'thomas.agyekum@export.com', MD5('password123'), 'buyer', 'Tema Harbor - Tema', NOW()),
('Elizabeth Asare', '0242000010', 'elizabeth.asare@catering.com', MD5('password123'), 'buyer', 'Cantonments - Accra', NOW());

-- =====================================================
-- INSERT PRODUCTS
-- =====================================================
INSERT INTO products (farmer_id, name, quantity, unit, price, status, created_at) VALUES

-- Farmer 1: Kwame Mensah
(2, 'Fresh Tomatoes', '100', 'kg', 15.00, 'available', NOW()),
(2, 'Onions', '80', 'kg', 12.00, 'available', NOW()),
(2, 'Fresh Peppers', '50', 'kg', 20.00, 'available', NOW()),
(2, 'Cabbage', '40', 'pieces', 8.00, 'available', NOW()),

-- Farmer 2: Adwoa Serwaa
(3, 'Cassava', '500', 'kg', 3.00, 'available', NOW()),
(3, 'Yam', '200', 'pieces', 15.00, 'available', NOW()),
(3, 'Plantain', '300', 'bunches', 12.00, 'available', NOW()),
(3, 'Cocoyam', '150', 'kg', 5.00, 'available', NOW()),

-- Farmer 3: Yaw Asante
(4, 'White Maize', '1000', 'kg', 4.50, 'available', NOW()),
(4, 'Yellow Maize', '800', 'kg', 5.00, 'available', NOW()),
(4, 'Soybeans', '300', 'kg', 8.00, 'available', NOW()),
(4, 'Groundnuts', '200', 'kg', 12.00, 'available', NOW()),

-- Farmer 4: Nana Ama Darko
(5, 'Oranges', '400', 'pieces', 2.00, 'available', NOW()),
(5, 'Mangoes', '250', 'pieces', 3.00, 'available', NOW()),
(5, 'Pineapples', '150', 'pieces', 6.00, 'available', NOW()),
(5, 'Bananas', '200', 'bunches', 10.00, 'available', NOW()),

-- Farmer 5: Kofi Asare
(6, 'Fresh Lettuce', '100', 'pieces', 5.00, 'available', NOW()),
(6, 'Cucumber', '200', 'pieces', 3.00, 'available', NOW()),
(6, 'Okro', '80', 'kg', 18.00, 'available', NOW()),
(6, 'Rice (Local)', '500', 'kg', 10.00, 'available', NOW()),

-- Farmer 6: Ama Serwaa
(7, 'Lemons', '150', 'pieces', 2.50, 'available', NOW()),
(7, 'Ginger', '100', 'kg', 15.00, 'available', NOW()),
(7, 'Turmeric', '50', 'kg', 20.00, 'available', NOW()),

-- Farmer 7: Eric Nkansah
(8, 'Brown Eggs (Crate)', '50', 'crates', 25.00, 'available', NOW()),
(8, 'White Eggs (Crate)', '40', 'crates', 22.00, 'available', NOW()),
(8, 'Live Broilers', '200', 'pieces', 35.00, 'available', NOW()),

-- Farmer 8: Efua Tawiah
(9, 'Fresh Tilapia', '150', 'kg', 25.00, 'available', NOW()),
(9, 'Smoked Tilapia', '80', 'kg', 40.00, 'available', NOW()),
(9, 'Fresh Mackerel', '100', 'kg', 30.00, 'available', NOW()),

-- Farmer 9: Kojo Bentil
(10, 'Live Goat', '30', 'pieces', 350.00, 'available', NOW()),
(10, 'Live Sheep', '25', 'pieces', 400.00, 'available', NOW()),
(10, 'Live Pig', '20', 'pieces', 500.00, 'available', NOW()),

-- Farmer 10: Alhassan Mohammed
(11, 'Millet', '600', 'kg', 6.00, 'available', NOW()),
(11, 'Sorghum', '500', 'kg', 5.50, 'available', NOW()),
(11, 'Beans', '400', 'kg', 9.00, 'available', NOW()),
(11, 'Shea Nuts', '1000', 'kg', 4.00, 'available', NOW());

-- =====================================================
-- INSERT MESSAGES
-- =====================================================
INSERT INTO messages (sender_id, receiver_id, product_id, message, is_read, created_at) VALUES

-- Buyer to Farmer about Tomatoes
(12, 2, 1, 'Hello! I run a restaurant and I am interested in your fresh tomatoes. Do you have 50kg available? Can you deliver to Airport area?', 1, DATE_SUB(NOW(), INTERVAL 2 DAY)),

-- Farmer reply
(2, 12, 1, 'Yes, I have 100kg available. I can deliver 50kg to Airport. Price is 15 cedis per kg. When do you need them?', 1, DATE_SUB(NOW(), INTERVAL 1 DAY)),

-- Buyer to Farmer about Plantain
(13, 3, 7, 'I need plantain for my hotel. Do you have ripe plantain? I need 50 bunches weekly. What price can you offer?', 1, DATE_SUB(NOW(), INTERVAL 3 DAY)),

-- Farmer reply
(3, 13, 7, 'Yes, I can supply 50 bunches weekly. Regular price is 12 cedis per bunch. For bulk weekly supply, I can do 10 cedis per bunch.', 0, DATE_SUB(NOW(), INTERVAL 2 DAY)),

-- Buyer to Farmer about Maize
(14, 4, 9, 'Hello, I need white maize in large quantities. Do you have 500kg available? What is your best price?', 1, DATE_SUB(NOW(), INTERVAL 5 DAY)),

-- Farmer reply
(4, 14, 9, 'Yes, I have 1000kg available. Price is 4.50 per kg. For 500kg, I can do 4.20 per kg.', 0, DATE_SUB(NOW(), INTERVAL 4 DAY));

-- =====================================================
-- INSERT MARKET PRICES
-- =====================================================
INSERT INTO market_prices (crop_name, price, location, date) VALUES
('Tomatoes', 15.00, 'Agbogbloshie Market - Accra', CURDATE()),
('Onions', 12.00, 'Agbogbloshie Market - Accra', CURDATE()),
('Peppers', 20.00, 'Agbogbloshie Market - Accra', CURDATE()),
('Maize', 4.50, 'Agbogbloshie Market - Accra', CURDATE()),
('Cassava', 3.00, 'Agbogbloshie Market - Accra', CURDATE()),
('Yam', 15.00, 'Agbogbloshie Market - Accra', CURDATE()),
('Plantain', 12.00, 'Kumasi Central Market', CURDATE()),
('Tomatoes', 14.00, 'Kumasi Central Market', CURDATE()),
('Rice', 10.00, 'Kumasi Central Market', CURDATE()),
('Fish (Tilapia)', 25.00, 'Takoradi Market Circle', CURDATE()),
('Millet', 5.00, 'Tamale Aboabo Market', CURDATE()),
('Sorghum', 4.50, 'Tamale Aboabo Market', CURDATE());

-- =====================================================
-- INSERT EXTENSION TIPS
-- =====================================================
INSERT INTO extension_tips (title, content, category, created_at) VALUES
('Weather Alert: Upcoming Rains', 'Heavy rainfall expected in Ashanti and Eastern regions. Farmers are advised to complete planting before Wednesday, secure harvested produce in dry storage, and clear drainage channels around farms.', 'weather', NOW()),
('Natural Pest Control Methods', 'Control pests without harmful chemicals using neem leaf solution, garlic and pepper spray for aphids, companion planting with marigolds to repel nematodes, and introducing beneficial insects like ladybugs.', 'pest_control', NOW()),
('Optimal Planting Calendar', 'March to May: Plant maize, rice, cassava, yam, tomatoes, peppers. June to August: Plant vegetables like cabbage, lettuce, carrots. September to November: Fast-maturing vegetables. December to February: Irrigated vegetables and land preparation.', 'planting', NOW()),
('Government Agricultural Loans', 'Available loans include Farmer Loan Scheme up to GHS 50,000 at 10-15% interest, and Agricultural Development Bank loans up to GHS 200,000. Requirements include farm registration, business plan, and collateral.', 'loans', NOW()),
('Post-Harvest Handling Tips', 'Harvest early morning or evening, cool produce immediately, dry grains to safe moisture content below 13%, and store in clean, well-ventilated areas to reduce losses.', 'general', NOW());

-- =====================================================
-- INSERT SMS LOGS
-- =====================================================
INSERT INTO sms_logs (phone, message, status, sent_at) VALUES
('0241000001', 'Agro Connect: Your product Fresh Tomatoes has been viewed by 5 buyers today.', 'delivered', DATE_SUB(NOW(), INTERVAL 1 DAY)),
('0241000002', 'Agro Connect: New message from buyer about your plantain. Reply now!', 'sent', DATE_SUB(NOW(), INTERVAL 2 DAY)),
('0242000001', 'Agro Connect: Your order has been confirmed by the farmer.', 'delivered', DATE_SUB(NOW(), INTERVAL 1 DAY)),
('0241000003', 'Agro Connect: Payment of 2100 GHS received for your maize.', 'delivered', DATE_SUB(NOW(), INTERVAL 3 DAY)),
('0242000003', 'Agro Connect: Your order is out for delivery!', 'sent', DATE_SUB(NOW(), INTERVAL 1 DAY));

-- =====================================================
-- INSERT TRANSACTIONS
-- =====================================================
INSERT INTO transactions (product_id, buyer_id, farmer_id, quantity_sold, total_price, status, transaction_date) VALUES
(1, 12, 2, '50 kg', 750.00, 'completed', DATE_SUB(NOW(), INTERVAL 2 DAY)),
(9, 14, 4, '500 kg', 2100.00, 'completed', DATE_SUB(NOW(), INTERVAL 3 DAY)),
(7, 13, 3, '50 bunches', 500.00, 'pending', DATE_SUB(NOW(), INTERVAL 1 DAY));

-- Insert 20 more farmers across all regions of Ghana
INSERT INTO users (fullname, phone, email, password, role, location, created_at) VALUES

-- Western Region
('John Essien', '0241000011', 'john.essien@gmail.com', MD5('password123'), 'farmer', 'Takoradi - Western Region', NOW()),
('Comfort Yankey', '0241000012', 'comfort.yankey@gmail.com', MD5('password123'), 'farmer', 'Sefwi Wiawso - Western North', NOW()),
('Stephen Takyi', '0241000013', 'stephen.takyi@outlook.com', MD5('password123'), 'farmer', 'Dunkwa - Central Region', NOW()),

-- Volta Region
('Kofi Agbo', '0241000014', 'kofi.agbo@gmail.com', MD5('password123'), 'farmer', 'Ho - Volta Region', NOW()),
('Mawusi Amegashie', '0241000015', 'mawusi.amegashie@yahoo.com', MD5('password123'), 'farmer', 'Keta - Volta Region', NOW()),
('Tsatsu Adom', '0241000016', 'tsatsu.adom@gmail.com', MD5('password123'), 'farmer', 'Hohoe - Volta Region', NOW()),

-- Bono Region
('Kwadwo Appiah', '0241000017', 'kwadwo.appiah@gmail.com', MD5('password123'), 'farmer', 'Sunyani - Bono Region', NOW()),
('Adjoa Nkrumah', '0241000018', 'adjoa.nkrumah@outlook.com', MD5('password123'), 'farmer', 'Techiman - Bono East', NOW()),
('Yaw Boateng', '0241000019', 'yaw.boateng@gmail.com', MD5('password123'), 'farmer', 'Berekum - Bono Region', NOW()),

-- Upper East Region
('Abubakar Iddrisu', '0241000020', 'abubakar.iddrisu@gmail.com', MD5('password123'), 'farmer', 'Bolgatanga - Upper East', NOW()),
('Aisha Mohammed', '0241000021', 'aisha.mohammed@yahoo.com', MD5('password123'), 'farmer', 'Navrongo - Upper East', NOW()),
('Adamu Seidu', '0241000022', 'adamu.seidu@gmail.com', MD5('password123'), 'farmer', 'Bawku - Upper East', NOW()),

-- Upper West Region
('Sulemana Braimah', '0241000023', 'sulemana.braimah@gmail.com', MD5('password123'), 'farmer', 'Wa - Upper West', NOW()),
('Hassan Mumuni', '0241000024', 'hassan.mumuni@gmail.com', MD5('password123'), 'farmer', 'Lawra - Upper West', NOW()),

-- Eastern Region
('Akua Afriyie', '0241000025', 'akua.afriyie@gmail.com', MD5('password123'), 'farmer', 'Nkawkaw - Eastern Region', NOW()),
('Bernard Ofori', '0241000026', 'bernard.ofori@yahoo.com', MD5('password123'), 'farmer', 'Suhum - Eastern Region', NOW()),
('Portia Owusu', '0241000027', 'portia.owusu@gmail.com', MD5('password123'), 'farmer', 'Konongo - Ashanti Region', NOW()),

-- Northern Region
('Iddrisu Alhassan', '0241000028', 'iddrisu.alhassan@gmail.com', MD5('password123'), 'farmer', 'Yendi - Northern Region', NOW()),
('Fuseini Yakubu', '0241000029', 'fuseini.yakubu@gmail.com', MD5('password123'), 'farmer', 'Damongo - Savannah Region', NOW()),

-- Central Region
('Veronica Mensah', '0241000030', 'veronica.mensah@gmail.com', MD5('password123'), 'farmer', 'Tarkwa - Western Region', NOW()),
('Ekow Quansah', '0241000031', 'ekow.quansah@gmail.com', MD5('password123'), 'farmer', 'Mankessim - Central Region', NOW());

-- Insert 20 more buyers across Ghana
INSERT INTO users (fullname, phone, email, password, role, location, created_at) VALUES

-- Restaurant owners
('Charles Ampofo', '0242000011', 'charles.ampofo@restaurant.com', MD5('password123'), 'buyer', 'Kumasi Central', NOW()),
('Victoria Nkrumah', '0242000012', 'victoria.nkrumah@restaurant.com', MD5('password123'), 'buyer', 'Takoradi', NOW()),

-- Market traders
('Frank Owusu', '0242000013', 'frank.owusu@gmail.com', MD5('password123'), 'buyer', 'Sunyani Market', NOW()),
('Beatrice Asante', '0242000014', 'beatrice.asante@yahoo.com', MD5('password123'), 'buyer', 'Cape Coast Market', NOW()),

-- Food processors
('Richard Nartey', '0242000015', 'richard.nartey@foods.com', MD5('password123'), 'buyer', 'Tema Industrial Area', NOW()),
('Gifty Mensah', '0242000016', 'gifty.mensah@processing.com', MD5('password123'), 'buyer', 'Kumasi Industrial Area', NOW()),

-- Supermarket chains
('Alex Kumi', '0242000017', 'alex.kumi@supermarket.com', MD5('password123'), 'buyer', 'Accra Mall', NOW()),
('Mary Afari', '0242000018', 'mary.afari@retail.com', MD5('password123'), 'buyer', 'West Hills Mall', NOW()),

-- Hotel buyers
('Daniel Asiedu', '0242000019', 'daniel.asiedu@hotel.com', MD5('password123'), 'buyer', 'Labadi Beach Hotel', NOW()),
('Juliana Osei', '0242000020', 'juliana.osei@hotel.com', MD5('password123'), 'buyer', 'Kempinski Hotel', NOW()),

-- School caterers
('Emmanuel Tetteh', '0242000021', 'emmanuel.tetteh@school.com', MD5('password123'), 'buyer', 'Legon - Accra', NOW()),
('Cynthia Arthur', '0242000022', 'cynthia.arthur@school.com', MD5('password123'), 'buyer', 'KNUST - Kumasi', NOW()),

-- Export companies
('Patrick Amoah', '0242000023', 'patrick.amoah@export.com', MD5('password123'), 'buyer', 'Tema Port', NOW()),
('Rose Adjei', '0242000024', 'rose.adjei@export.com', MD5('password123'), 'buyer', 'Airport City - Accra', NOW()),

-- Catering services
('Joseph Annan', '0242000025', 'joseph.annan@catering.com', MD5('password123'), 'buyer', 'Cantonments - Accra', NOW()),
('Esther Mensah', '0242000026', 'esther.mensah@catering.com', MD5('password123'), 'buyer', 'East Legon - Accra', NOW()),

-- Juice producers
('George Owusu', '0242000027', 'george.owusu@juice.com', MD5('password123'), 'buyer', 'Spintex - Accra', NOW()),
('Martha Amponsah', '0242000028', 'martha.amponsah@juice.com', MD5('password123'), 'buyer', 'Tema - Accra', NOW()),

-- Pharmaceutical (herbal)
('Dr. Kwame Ofori', '0242000029', 'kwame.ofori@herbal.com', MD5('password123'), 'buyer', 'Kwabenya - Accra', NOW()),
('Prof. Ama Serwaa', '0242000030', 'ama.serwaa@research.com', MD5('password123'), 'buyer', 'Legon - Accra', NOW());


-- MORE PRODUCTS - Fixed version
-- First, let me show you how to find the correct IDs
-- Run this to see your farmers:
-- SELECT id, fullname FROM users WHERE role = 'farmer';

-- Then use those IDs in the insert below
-- Example mapping (adjust based on your actual IDs):
-- Kwame Mensah (phone 0241000001) -> ID ?
-- Adwoa Serwaa (phone 0241000002) -> ID ?
-- etc.

INSERT INTO products (farmer_id, name, quantity, unit, price, status, created_at) VALUES

-- Products for Kwame Mensah (replace X with actual ID from phone 0241000001)
((SELECT id FROM users WHERE phone = '0241000001'), 'Red Onions', '100', 'kg', 14.00, 'available', NOW()),
((SELECT id FROM users WHERE phone = '0241000001'), 'Green Peppers', '60', 'kg', 22.00, 'available', NOW()),

-- Products for Adwoa Serwaa (phone 0241000002)
((SELECT id FROM users WHERE phone = '0241000002'), 'Sweet Potatoes', '200', 'kg', 8.00, 'available', NOW()),
((SELECT id FROM users WHERE phone = '0241000002'), 'Taro Root', '120', 'kg', 6.00, 'available', NOW()),

-- Products for Yaw Asante (phone 0241000003)
((SELECT id FROM users WHERE phone = '0241000003'), 'Green Gram', '150', 'kg', 14.00, 'available', NOW()),
((SELECT id FROM users WHERE phone = '0241000003'), 'Pigeon Peas', '120', 'kg', 12.00, 'available', NOW()),
((SELECT id FROM users WHERE phone = '0241000003'), 'Sunflower Seeds', '100', 'kg', 18.00, 'available', NOW()),

-- Products for John Essien (phone 0241000011)
((SELECT id FROM users WHERE phone = '0241000011'), 'Coconut', '500', 'pieces', 3.00, 'available', NOW()),
((SELECT id FROM users WHERE phone = '0241000011'), 'Palm Oil', '300', 'liters', 15.00, 'available', NOW()),
((SELECT id FROM users WHERE phone = '0241000011'), 'Rubber Latex', '200', 'liters', 8.00, 'available', NOW()),

-- Products for Comfort Yankey (phone 0241000012)
((SELECT id FROM users WHERE phone = '0241000012'), 'Cocoa Beans', '1000', 'kg', 25.00, 'available', NOW()),
((SELECT id FROM users WHERE phone = '0241000012'), 'Cashew Nuts', '400', 'kg', 12.00, 'available', NOW()),

-- Products for Kofi Agbo (phone 0241000014)
((SELECT id FROM users WHERE phone = '0241000014'), 'Coconut Oil', '150', 'liters', 20.00, 'available', NOW()),
((SELECT id FROM users WHERE phone = '0241000014'), 'Palm Kernel', '300', 'kg', 5.00, 'available', NOW()),

-- Products for Kwadwo Appiah (phone 0241000017)
((SELECT id FROM users WHERE phone = '0241000017'), 'Coffee Beans', '200', 'kg', 30.00, 'available', NOW()),
((SELECT id FROM users WHERE phone = '0241000017'), 'Kola Nuts', '300', 'kg', 15.00, 'available', NOW()),

-- Products for Abubakar Iddrisu (phone 0241000020)
((SELECT id FROM users WHERE phone = '0241000020'), 'Dried Mango', '100', 'kg', 25.00, 'available', NOW()),
((SELECT id FROM users WHERE phone = '0241000020'), 'Dried Pineapple', '80', 'kg', 30.00, 'available', NOW()),

-- Products for Sulemana Braimah (phone 0241000023)
((SELECT id FROM users WHERE phone = '0241000023'), 'Hibiscus (Sobolo)', '200', 'kg', 12.00, 'available', NOW()),
((SELECT id FROM users WHERE phone = '0241000023'), 'Baobab Powder', '100', 'kg', 40.00, 'available', NOW()),

-- Products for Akua Afriyie (phone 0241000025)
((SELECT id FROM users WHERE phone = '0241000025'), 'Strawberries', '50', 'kg', 45.00, 'available', NOW()),
((SELECT id FROM users WHERE phone = '0241000025'), 'Raspberries', '40', 'kg', 50.00, 'available', NOW()),

-- Products for Bernard Ofori (phone 0241000026)
((SELECT id FROM users WHERE phone = '0241000026'), 'Mushrooms', '100', 'kg', 35.00, 'available', NOW()),
((SELECT id FROM users WHERE phone = '0241000026'), 'Oyster Mushrooms', '80', 'kg', 40.00, 'available', NOW()),

-- Products for Portia Owusu (phone 0241000027)
((SELECT id FROM users WHERE phone = '0241000027'), 'Honey', '200', 'liters', 25.00, 'available', NOW()),
((SELECT id FROM users WHERE phone = '0241000027'), 'Bee Wax', '50', 'kg', 30.00, 'available', NOW()),

-- Products for Iddrisu Alhassan (phone 0241000028)
((SELECT id FROM users WHERE phone = '0241000028'), 'Fonio', '300', 'kg', 12.00, 'available', NOW()),
((SELECT id FROM users WHERE phone = '0241000028'), 'Sorghum Flour', '200', 'kg', 8.00, 'available', NOW()),

-- Products for Ekow Quansah (phone 0241000031)
((SELECT id FROM users WHERE phone = '0241000031'), 'Fresh Shrimp', '100', 'kg', 45.00, 'available', NOW()),
((SELECT id FROM users WHERE phone = '0241000031'), 'Crab', '80', 'kg', 50.00, 'available', NOW()),
((SELECT id FROM users WHERE phone = '0241000031'), 'Lobster', '40', 'kg', 80.00, 'available', NOW());


-- More market prices across different regions
INSERT INTO market_prices (crop_name, price, location, date) VALUES

-- Tema Market
('Tomatoes', 16.00, 'Tema Community 1 Market', CURDATE()),
('Onions', 13.00, 'Tema Community 1 Market', CURDATE()),
('Maize', 4.80, 'Tema Community 1 Market', CURDATE()),
('Fish (Mackerel)', 32.00, 'Tema Community 1 Market', CURDATE()),

-- Kasoa Market
('Cassava', 3.50, 'Kasoa Market', CURDATE()),
('Plantain', 13.00, 'Kasoa Market', CURDATE()),
('Eggs (Crate)', 26.00, 'Kasoa Market', CURDATE()),

-- Madina Market
('Rice', 11.00, 'Madina Market', CURDATE()),
('Beans', 9.50, 'Madina Market', CURDATE()),
('Yam', 16.00, 'Madina Market', CURDATE()),

-- Tarkoradi Market
('Coconut', 3.50, 'Tarkoradi Market', CURDATE()),
('Palm Oil', 16.00, 'Tarkoradi Market', CURDATE()),
('Fish (Fresh)', 28.00, 'Tarkoradi Market', CURDATE()),

-- Sunyani Market
('Cashew Nuts', 13.00, 'Sunyani Market', CURDATE()),
('Cocoa Beans', 26.00, 'Sunyani Market', CURDATE()),

-- Bolgatanga Market
('Millet', 6.00, 'Bolgatanga Market', CURDATE()),
('Sorghum', 5.50, 'Bolgatanga Market', CURDATE()),
('Shea Nuts', 5.00, 'Bolgatanga Market', CURDATE()),

-- Wa Market
('Dawadawa', 16.00, 'Wa Market', CURDATE()),
('Hibiscus', 13.00, 'Wa Market', CURDATE());


-- More extension tips for farmers
INSERT INTO extension_tips (title, content, category, created_at) VALUES

('Organic Fertilizer Production', 'How to make your own organic fertilizer: Compost: Mix green materials (grass, leaves) with brown materials (dry leaves, straw). Turn every 3-5 days. Ready in 3-4 months. Manure tea: Soak animal manure in water for 1-2 weeks. Dilute before applying. Benefits: Improves soil structure, increases water retention, reduces chemical dependency.', 'general', NOW()),

('Irrigation Systems for Small Farms', 'Choosing the right irrigation system: Drip irrigation (best for vegetables, 90% efficiency, GHS 2000-5000/acre). Sprinkler system (good for grains, 70-80% efficiency, GHS 3000-8000/acre). Manual watering (cheapest but labor intensive, GHS 500-1000/acre). Water conservation tips: Water early morning or late evening, use mulch to reduce evaporation, collect rainwater during wet season.', 'planting', NOW()),

('Pest Identification Guide', 'Common pests and how to identify them: Fall Armyworm: Look for leaf damage, frass in whorls of maize. Aphids: Small green/black insects on leaf undersides, causes leaf curling. Whiteflies: Tiny white insects that fly when disturbed, causes yellowing. Spider mites: Tiny red/brown dots, fine webbing on leaves. Treatment: Neem oil, insecticidal soap, introduce beneficial insects.', 'pest_control', NOW()),

('Post-Harvest Storage Techniques', 'Proper storage methods by crop type: Grains (maize, rice): Dry to 13% moisture, use hermetic bags, store in cool dry place. Root tubers (cassava, yam): Cure for 5-10 days, store in well-ventilated area, don't wash before storage. Vegetables: Cool immediately after harvest, store at 4-8°C, use within 3-7 days. Fruits: Sort by ripeness, store at room temperature for unripe, refrigerate when ripe.', 'general', NOW()),

('Drought Management Strategies', 'Coping with dry conditions: Plant drought-resistant varieties (early maturing maize, millet, sorghum). Use conservation tillage to retain soil moisture. Apply mulch (straw, plastic) to reduce evaporation by 70%. Install rainwater harvesting systems. Practice supplementary irrigation during critical growth stages. Plant cover crops to improve soil water holding capacity.', 'weather', NOW()),

('Farm Financial Management', 'Tips for managing farm finances: Keep detailed records of all income and expenses. Create a budget for each growing season. Set aside 10-20% of profits for emergencies. Join a cooperative to access better prices and bulk inputs. Track market prices to sell at peak times. Apply for agricultural grants and subsidies. Invest in farm improvements gradually.', 'loans', NOW()),

('Value Addition Opportunities', 'Ways to increase farm income through processing: Drying (mangoes, tomatoes, peppers). Grinding (maize, millet into flour). Oil extraction (palm oil, coconut oil, shea butter). Juice production (oranges, pineapples, hibiscus). Fermentation (cassava into gari, dawadawa). Smoking/preserving (fish, meat). Benefits: Longer shelf life, higher selling price, reduced post-harvest losses.', 'general', NOW()),

('Greenhouse Farming Guide', 'Getting started with greenhouse farming: Initial investment: GHS 5000-15000 depending on size. Best crops: Tomatoes, peppers, cucumbers, lettuce. Advantages: Year-round production, pest control, higher yields (3-5x open field). Requirements: Water source, level ground, wind protection. Maintenance: Daily ventilation, weekly cleaning, monthly inspection.', 'planting', NOW());


-- More conversations between farmers and buyers
INSERT INTO messages (sender_id, receiver_id, product_id, message, is_read, created_at) VALUES

-- Buyer interested in cassava
(12, 3, 5, 'Hello! I need 200kg of cassava for my gari processing business. What is your best price for bulk purchase?', 1, DATE_SUB(NOW(), INTERVAL 4 DAY)),
(3, 12, 5, 'I have 500kg available. For 200kg, I can do 2.80 per kg instead of 3.00. I can deliver to your location for 80 cedis.', 1, DATE_SUB(NOW(), INTERVAL 3 DAY)),
(12, 3, 5, 'That works for me. I will take 200kg. Please deliver to Tema Industrial Area on Monday.', 0, DATE_SUB(NOW(), INTERVAL 2 DAY)),

-- Buyer interested in eggs
(16, 8, 22, 'Do you have fresh eggs? I need 100 crates weekly for my bakery. What is your supply capacity?', 1, DATE_SUB(NOW(), INTERVAL 6 DAY)),
(8, 16, 22, 'Yes, I have 50 crates available weekly. Price is 25 per crate. For 100 crates, I can do 23 per crate if you give 3 days notice.', 1, DATE_SUB(NOW(), INTERVAL 5 DAY)),
(16, 8, 22, 'I can work with 50 crates weekly. Please send me your location so we can discuss delivery schedule.', 0, DATE_SUB(NOW(), INTERVAL 4 DAY)),

-- Buyer interested in fish
(17, 9, 26, 'Hello! I need fresh tilapia for my cold store. Do you have 50kg available today?', 1, DATE_SUB(NOW(), INTERVAL 2 DAY)),
(9, 17, 26, 'Yes, I have 150kg fresh tilapia. Price is 25 per kg. I can deliver to your location in Cape Coast within 2 hours.', 1, DATE_SUB(NOW(), INTERVAL 1 DAY)),
(17, 9, 26, 'Perfect! I will take 50kg. Please deliver to Kotokuraba Market, Shop 15.', 0, NOW()),

-- General inquiry about organic farming
(18, 7, NULL, 'Do you practice organic farming? I need organic ginger and turmeric for my health products.', 1, DATE_SUB(NOW(), INTERVAL 3 DAY)),
(7, 18, NULL, 'Yes, our farm uses only organic methods. We have 100kg organic ginger at 18 per kg and 50kg organic turmeric at 25 per kg.', 0, DATE_SUB(NOW(), INTERVAL 2 DAY));


-- Record more completed and pending transactions
INSERT INTO transactions (product_id, buyer_id, farmer_id, quantity_sold, total_price, status, transaction_date) VALUES

-- Completed transactions
(5, 12, 3, '200 kg', 560.00, 'completed', DATE_SUB(NOW(), INTERVAL 5 DAY)),
(1, 12, 2, '75 kg', 1125.00, 'completed', DATE_SUB(NOW(), INTERVAL 7 DAY)),
(9, 14, 4, '300 kg', 1260.00, 'completed', DATE_SUB(NOW(), INTERVAL 10 DAY)),
(15, 15, 5, '40 pieces', 200.00, 'completed', DATE_SUB(NOW(), INTERVAL 3 DAY)),

-- Pending transactions
(22, 16, 8, '50 crates', 1250.00, 'pending', DATE_SUB(NOW(), INTERVAL 2 DAY)),
(26, 17, 9, '50 kg', 1250.00, 'pending', DATE_SUB(NOW(), INTERVAL 1 DAY)),
(32, 18, 12, '30 liters', 600.00, 'pending', NOW()),

-- Cancelled transactions
(12, 19, 6, '100 pieces', 300.00, 'cancelled', DATE_SUB(NOW(), INTERVAL 15 DAY)),
(40, 20, 21, '50 kg', 1250.00, 'cancelled', DATE_SUB(NOW(), INTERVAL 12 DAY));


-- Additional SMS notifications
INSERT INTO sms_logs (phone, message, status, sent_at) VALUES

-- Delivery notifications
('0241000003', 'Agro Connect: Your maize delivery to Makola Market has been scheduled for tomorrow at 9 AM.', 'delivered', DATE_SUB(NOW(), INTERVAL 1 DAY)),
('0242000005', 'Agro Connect: Your order of 200kg cassava is out for delivery. Track at https://agroconnect.com/track/ORD789', 'sent', DATE_SUB(NOW(), INTERVAL 6 HOUR)),

-- Payment confirmations
('0241000005', 'Agro Connect: Payment of 560 GHS received from James Mensah for cassava. Thank you!', 'delivered', DATE_SUB(NOW(), INTERVAL 4 DAY)),
('0242000012', 'Agro Connect: Your payment of 1250 GHS for eggs has been confirmed. Transaction ID: TXN456', 'sent', DATE_SUB(NOW(), INTERVAL 2 DAY)),

-- Weather alerts
('0241000001', 'Agro Connect: Weather Alert - Heavy rains expected in Ashanti Region today. Secure your produce!', 'delivered', DATE_SUB(NOW(), INTERVAL 1 DAY)),
('0241000010', 'Agro Connect: Sunny conditions expected in Northern Region for the next 3 days. Good for harvesting.', 'sent', DATE_SUB(NOW(), INTERVAL 2 DAY)),

-- Promotional messages
('0242000001', 'Agro Connect: Special weekend offer! Get 15% off on all orders above 1000 GHS. Use code: WEEKEND15', 'delivered', DATE_SUB(NOW(), INTERVAL 3 DAY)),
('0241000007', 'Agro Connect: Upgrade to premium for 50 GHS/month and get featured product placement. Limited time offer!', 'sent', DATE_SUB(NOW(), INTERVAL 5 DAY)),

-- Account notifications
('0242000015', 'Agro Connect: Your account has been verified. You can now place orders up to 5000 GHS.', 'delivered', DATE_SUB(NOW(), INTERVAL 10 DAY)),
('0241000020', 'Agro Connect: Complete your profile to increase visibility to buyers. 60% of farmers complete this step.', 'sent', DATE_SUB(NOW(), INTERVAL 7 DAY));


