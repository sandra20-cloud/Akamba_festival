CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    date DATE NOT NULL,
    location VARCHAR(100),
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    available_tickets INT NOT NULL DEFAULT 500
);

CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    event_id INT NOT NULL,
    ticket_code VARCHAR(20) UNIQUE NOT NULL,
    status ENUM('pending','paid','failed') DEFAULT 'pending',
    mpesa_receipt VARCHAR(50) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (event_id) REFERENCES events(id)
);

-- Optional: add sample data so you see something immediately
INSERT INTO events (title, description, date, location, price, image, available_tickets) VALUES
('Kamba Festival 2025 - Main Event', 'Big celebration of Kamba culture!', '2025-12-15', 'Uhuru Gardens', 1500.00, 'assets/images/festival-main.jpg', 800);