USE portofolio_verocana;

-- Add category to projects
ALTER TABLE projects ADD COLUMN category VARCHAR(50) DEFAULT 'Campus Projects' AFTER title;

-- Create certificates table
CREATE TABLE IF NOT EXISTS certificates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    file_path VARCHAR(255) NOT NULL,
    order_idx INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
