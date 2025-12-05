-- Database: car_showroom
CREATE DATABASE IF NOT EXISTS car_showroom;
USE car_showroom;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(15),
    role ENUM('admin','user') DEFAULT 'user'
);

-- Sample admin user
INSERT INTO users (name, email, password, phone, role)
VALUES ('Admin', 'admin@carshowroom.com', 'admin123', '9999999999', 'admin');

-- Categories table
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(50) NOT NULL
);
INSERT INTO categories (category_name) VALUES
('Ford'), ('BMW'), ('Tata'), ('Hyundai'), ('Audi');


-- Cars table
CREATE TABLE cars (
    id INT AUTO_INCREMENT PRIMARY KEY,
    car_name VARCHAR(100) NOT NULL,
    brand VARCHAR(50) NOT NULL,
    category_id INT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);
INSERT INTO cars (car_name, brand, category_id, price, image) VALUES
('Ford Mustang', 'Ford', 1, 5500000, 'ford_mustang.jpg'),
('Ford EcoSport', 'Ford', 1, 1200000, 'ford_ecosport.jpg'),
('Ford Endeavour', 'Ford', 1, 3500000, 'ford_endeavour.jpg'),
('BMW X5', 'BMW', 2, 7200000, 'bmw_x5.jpg'),
('BMW 3 Series', 'BMW', 2, 6000000, 'bmw_3series.jpg'),
('BMW Z4', 'BMW', 2, 8000000, 'bmw_z4.jpg'),
('Tata Nexon EV', 'Tata', 3, 1600000, 'tata_nexon.jpg'),
('Tata Harrier', 'Tata', 3, 2100000, 'tata_harrier.jpg'),
('Tata Safari', 'Tata', 3, 2400000, 'tata_safari.jpg'),
('Hyundai Creta', 'Hyundai', 4, 1800000, 'hyundai_creta.jpg'),
('Hyundai Verna', 'Hyundai', 4, 1600000, 'hyundai_verna.jpg'),
('Hyundai Tucson', 'Hyundai', 4, 2500000, 'hyundai_tucson.jpg'),
('Audi Q3', 'Audi', 5, 5800000, 'audi_q3.jpg'),
('Audi A6', 'Audi', 5, 7000000, 'audi_a6.jpg'),
('Audi Q7', 'Audi', 5, 8800000, 'audi_q7.jpg');



-- Bookings table
CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    car_id INT NOT NULL,
    booking_date DATE NOT NULL,
    payment_mode VARCHAR(50),
    transaction_id VARCHAR(100),
    payment_status ENUM('Paid','Pending') DEFAULT 'Pending',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (car_id) REFERENCES cars(id) ON DELETE CASCADE
);

-- Feedback table
CREATE TABLE feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    message TEXT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Contact table
CREATE TABLE contact (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    message TEXT NOT NULL
);
