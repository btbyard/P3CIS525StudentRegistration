CREATE DATABASE IF NOT EXISTS webtech_registration;
USE webtech_registration;

-- Time slots table
CREATE TABLE time_slots (
    id INT AUTO_INCREMENT PRIMARY KEY,
    slot_datetime DATETIME NOT NULL,
    max_seats INT NOT NULL DEFAULT 6,
    seats_remaining INT NOT NULL DEFAULT 6
);

-- Students table
CREATE TABLE students (
    umid CHAR(8) PRIMARY KEY,
    password_hash VARCHAR(255) NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    project_title VARCHAR(100),
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(12) NOT NULL,
    time_slot_id INT,
    FOREIGN KEY (time_slot_id) REFERENCES time_slots(id)
);

-- Insert initial time slots (update dates/times as needed)
INSERT INTO time_slots (slot_datetime, max_seats, seats_remaining) VALUES
('2025-12-04 15:00:00', 6, 6),
('2025-12-04 16:00:00', 6, 6),
('2025-12-04 17:00:00', 6, 6),
('2025-12-05 15:00:00', 6, 6),
('2025-12-05 16:00:00', 6, 6),
('2025-12-05 17:00:00', 6, 6);

-- Used after initial design and made update 
ALTER TABLE students MODIFY project_title VARCHAR(100) NULL;
ALTER TABLE students MODIFY time_slot_id INT NULL;