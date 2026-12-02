CREATE DATABASE IF NOT EXISTS edgetchora_exam CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE edgetchora_exam;

CREATE TABLE IF NOT EXISTS results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(190) NOT NULL,
    gender VARCHAR(20) NOT NULL,
    score INT NOT NULL,
    total INT NOT NULL DEFAULT 25,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS exam_settings (
    id INT PRIMARY KEY,
    exam_title VARCHAR(255) NOT NULL,
    duration_minutes INT NOT NULL DEFAULT 40
);

INSERT INTO exam_settings (id, exam_title, duration_minutes)
VALUES (1, 'Edgetchora Secondary School Online Exam', 40)
ON DUPLICATE KEY UPDATE id=id;
