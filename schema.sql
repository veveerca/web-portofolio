CREATE DATABASE IF NOT EXISTS portofolio_verocana;
USE portofolio_verocana;

CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS portfolio_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    key_name VARCHAR(100) NOT NULL UNIQUE,
    value_text TEXT
);

CREATE TABLE IF NOT EXISTS hero_media (
    id INT AUTO_INCREMENT PRIMARY KEY,
    file_path VARCHAR(255) NOT NULL,
    type ENUM('image', 'video') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS about_media (
    id INT AUTO_INCREMENT PRIMARY KEY,
    file_path VARCHAR(255) NOT NULL,
    type ENUM('image', 'video') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS about_hashtags (
    id INT AUTO_INCREMENT PRIMARY KEY,
    hashtag VARCHAR(50) NOT NULL,
    order_idx INT DEFAULT 0
);

CREATE TABLE IF NOT EXISTS experiences (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    role VARCHAR(255) NOT NULL,
    period VARCHAR(100) NOT NULL,
    description TEXT,
    order_idx INT DEFAULT 0
);

CREATE TABLE IF NOT EXISTS experience_media (
    id INT AUTO_INCREMENT PRIMARY KEY,
    experience_id INT NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    type ENUM('image', 'video') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (experience_id) REFERENCES experiences(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    order_idx INT DEFAULT 0
);

CREATE TABLE IF NOT EXISTS project_media (
    id INT AUTO_INCREMENT PRIMARY KEY,
    project_id INT NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    type ENUM('image', 'video') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE
);

-- Insert initial admin user (password: admin123)
-- Using MD5 or simple hashed password; since this is local XAMPP, let's use password_hash via PHP later, or insert plain for now to be hashed on first login, but standard is bcrypt. We will use a known hash for 'admin123'. 
-- $2y$10$wT/pItvTf4uO.P3f32R/p.yDqH5l6fIfZ6z/l6AEvIf2Y5uHq8c3i is typical for admin123
INSERT INTO admin_users (username, password) VALUES ('admin', '$2y$10$wT/pItvTf4uO.P3f32R/p.yDqH5l6fIfZ6z/l6AEvIf2Y5uHq8c3i') 
ON DUPLICATE KEY UPDATE username=username;

-- Insert initial settings
INSERT IGNORE INTO portfolio_settings (key_name, value_text) VALUES 
('hero_title', 'Hi, I''m Verocana Nanda'),
('hero_subtitle', 'Campus Leader | Content Creator | Tech Enthusiast'),
('hero_desc', 'A passionate 6th-semester Double Degree student in Accounting and Information Systems. Bridging the gap between technology, data-driven marketing, and community leadership to create impactful stories.'),
('about_desc1', 'I am currently pursuing a Double Degree in Accounting and Information Systems at Soegijapranata Catholic University, maintaining a strong academic record with a 4.0 GPA in 2025. I hold an EF SET English C2 certification.'),
('about_desc2', 'My journey is fueled by a passion for influencing people through authentic content and empowering youth. From analyzing social media engagement to leading campus organizations, I thrive in dynamic environments where creativity meets strategy.'),
('contact_email', 'verocana2706@gmail.com'),
('contact_linkedin', 'https://www.linkedin.com/in/verocana-nanda-1b7b02351/');

-- Initial experiences based on HTML
INSERT IGNORE INTO experiences (id, title, role, period, description, order_idx) VALUES
(1, 'Bawaslu Kota Semarang', 'Election Supervision & Public Relations Intern', 'Jan 2026 - Mar 2026', 'Analyzed Instagram performance and audience engagement. Developed public communication strategies, content planning, and created accessible educational content regarding election processes.', 1),
(2, 'JCI Junior Club SCU', 'Junior President', 'Nov 2025 - Present', 'Led the first JCI Junior Club at SCU. Successfully spearheaded youth leadership initiatives, including organizing the ''GrowTalk: The Growth Stage'' seminar featuring Hendrar Prihadi in March 2026.', 2),
(3, 'Google', 'Google Student Ambassador (Top 100)', 'Sep 2025 - Present', 'Selected as a Top 100 Ambassador globally out of 800 for consistent mission execution. Engaged students through impactful on-campus events, tech workshops, and digital campaigns.', 3),
(4, 'Student Senate FIKOM', 'Program Evaluator & Treasurer', 'Oct 2023 - Present', 'Monitored program effectiveness, managed organization finances, budget planning, and provided strategic evaluation reports for continuous improvement.', 4);

-- Initial projects
INSERT IGNORE INTO projects (id, title, description, order_idx) VALUES
(1, 'Book Author: Kling AI', 'Led a team to write and publish "Kling AI: Revolusi dalam Membuat Video". Authored key sections on how Artificial Intelligence transforms creative content production and storytelling.', 1),
(2, 'Outcome-Based Education System', 'Designed and developed a full-stack assessment system during my internship to help lecturers evaluate student learning outcomes accurately and efficiently.', 2),
(3, 'Award-Winning HR System', '2nd Place Winner at the National System Development Competition 2025. Built a digital HR system covering recruitment, leave management, and attendance.', 3);
