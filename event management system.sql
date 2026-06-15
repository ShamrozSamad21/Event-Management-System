DROP DATABASE IF EXISTS event_management_system;
CREATE DATABASE event_management_system;
USE event_management_system;

CREATE TABLE categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL
);

CREATE TABLE venues (
    venue_id INT AUTO_INCREMENT PRIMARY KEY,
    venue_name VARCHAR(100) NOT NULL,
    city VARCHAR(100) NOT NULL,
    capacity INT NOT NULL
);

CREATE TABLE events (
    event_id INT AUTO_INCREMENT PRIMARY KEY,
    event_name VARCHAR(150) NOT NULL,
    description TEXT,
    event_date DATE NOT NULL,
    event_time TIME NOT NULL,
    category_id INT,
    venue_id INT,
    price INT NOT NULL,
    seats INT NOT NULL,
    image_url TEXT,
    status VARCHAR(30) DEFAULT 'Upcoming',
    FOREIGN KEY (category_id) REFERENCES categories(category_id),
    FOREIGN KEY (venue_id) REFERENCES venues(venue_id)
);

CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100),
    email VARCHAR(100),
    phone VARCHAR(20)
);

CREATE TABLE bookings (
    booking_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    event_id INT,
    tickets INT,
    total_amount INT,
    booking_status VARCHAR(30) DEFAULT 'Confirmed',
    booking_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    FOREIGN KEY (event_id) REFERENCES events(event_id)
);

CREATE TABLE payments (
    payment_id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT,
    payment_method VARCHAR(50),
    payment_status VARCHAR(30),
    amount INT,
    payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (booking_id) REFERENCES bookings(booking_id)
);

INSERT INTO categories(category_name) VALUES
('Technology'),
('Music'),
('Business'),
('Education'),
('Sports');

INSERT INTO venues(venue_name, city, capacity) VALUES
('Expo Center', 'Karachi', 500),
('City Hall', 'Lahore', 300),
('Seminar Hall', 'Islamabad', 200),
('Arena Ground', 'Karachi', 1000),
('University Auditorium', 'Multan', 250);

INSERT INTO events(event_name, description, event_date, event_time, category_id, venue_id, price, seats, image_url)
VALUES
('Tech Innovation Conference', 'A modern technology conference for students and professionals.', '2026-07-10', '10:00:00', 1, 1, 1500, 200, 'https://images.unsplash.com/photo-1540575467063-178a50c2df87'),
('Music Night Festival', 'Live music concert with colorful lights and amazing performances.', '2026-07-15', '20:00:00', 2, 2, 2500, 150, 'https://images.unsplash.com/photo-1501281668745-f7f57925c3b4'),
('Business Startup Workshop', 'Learn business planning, marketing and startup ideas.', '2026-07-20', '12:00:00', 3, 3, 1000, 120, 'https://images.unsplash.com/photo-1556761175-b413da4baf72'),
('Education Career Fair', 'Meet universities and companies for career guidance.', '2026-07-25', '09:00:00', 4, 5, 800, 180, 'https://images.unsplash.com/photo-1523580846011-d3a5bc25702b'),
('Cricket Fan Meetup', 'A fun sports meetup for cricket fans.', '2026-08-01', '17:00:00', 5, 4, 1200, 300, 'https://images.unsplash.com/photo-1531415074968-036ba1b575da');

CREATE VIEW admin_dashboard AS
SELECT
(SELECT COUNT(*) FROM users) AS total_users,
(SELECT COUNT(*) FROM events) AS total_events,
(SELECT COUNT(*) FROM bookings) AS total_bookings,
(SELECT IFNULL(SUM(amount),0) FROM payments WHERE payment_status='Paid') AS total_revenue;

DELIMITER //

CREATE TRIGGER check_seats_before_booking
BEFORE INSERT ON bookings
FOR EACH ROW
BEGIN
    DECLARE available INT;

    SELECT seats INTO available
    FROM events
    WHERE event_id = NEW.event_id;

    IF NEW.tickets > available THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Not enough seats available';
    END IF;
END//

CREATE TRIGGER reduce_seats_after_booking
AFTER INSERT ON bookings
FOR EACH ROW
BEGIN
    UPDATE events
    SET seats = seats - NEW.tickets
    WHERE event_id = NEW.event_id;
END//

DELIMITER ;
