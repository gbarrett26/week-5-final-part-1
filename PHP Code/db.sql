CREATE DATABASE course_registration;

USE course_registration;

-- Users table
CREATE TABLE users (
    user_id VARCHAR(20) PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20),
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Courses table
CREATE TABLE courses (
    course_id VARCHAR(20) PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    semester ENUM('Spring', 'Summer', 'Fall') NOT NULL,
    max_enrollment INT NOT NULL DEFAULT 30,
    current_enrollment INT NOT NULL DEFAULT 0
);

-- Enrollments table
CREATE TABLE enrollments (
    enrollment_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id VARCHAR(20),
    course_id VARCHAR(20),
    enrollment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('enrolled', 'cancelled') DEFAULT 'enrolled',
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    FOREIGN KEY (course_id) REFERENCES courses(course_id)
);

-- Waitlist table
CREATE TABLE waitlist (
    waitlist_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id VARCHAR(20),
    course_id VARCHAR(20),
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    FOREIGN KEY (course_id) REFERENCES courses(course_id)
);

-- Sample course data
INSERT INTO courses (course_id, title, description, semester, max_enrollment) VALUES
('CS101', 'Intro to Programming', 'Fundamentals of programming using Python.', 'Spring', 30),
('CS201', 'Data Structures', 'Arrays, linked lists, trees, and graphs.', 'Spring', 25),
('CS301', 'Web Development', 'HTML, CSS, JavaScript, and PHP.', 'Fall', 20),
('CS401', 'Database Systems', 'Relational databases and SQL.', 'Summer', 20);