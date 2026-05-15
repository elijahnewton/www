CREATE DATABASE  IF NOT EXISTS hostel_booking;
USE hostel_booking;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20),
    gender VARCHAR(10) NOT NULL,
    registration_number VARCHAR(50) UNIQUE NOT NULL,
    course VARCHAR(100),
    year_of_study INT,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(10) DEFAULT 'student',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    hostel_name VARCHAR(100) NOT NULL,
    room_number VARCHAR(20) NOT NULL,
    room_type VARCHAR(20) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    checkin_date DATE NOT NULL,
    booking_date DATE NOT NULL,
    status VARCHAR(20) DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE rooms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    hostel_name VARCHAR(100) NOT NULL,
    room_number VARCHAR(20) NOT NULL,
    room_type VARCHAR(20) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    capacity INT NOT NULL
);

-- Sample rooms (optional)
INSERT INTO rooms (hostel_name, room_number, room_type, price, capacity) VALUES
('Mukiibi House', '101', 'Single', 35000, 1),
('Lumumba House', '102', 'Double', 50000, 2),
('Africa House', '101', 'Single', 40000, 1),
('America House', '102', 'Triple', 60000, 3),
('Europe House', '201', 'Dormitory', 20000, 6);

-- Insert default admin (password: admin123)
INSERT INTO users (full_name, email, registration_number, password, role, gender, phone)
VALUES ('Administrator', 'admin@hostel.com', 'ADMIN001', '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcfl7p92ldGxad68LJZdL17lhWy', 'admin', 'Other', '0000000000');