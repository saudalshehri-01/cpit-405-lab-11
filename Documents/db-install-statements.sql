CREATE DATABASE IF NOT EXISTS cpit405_lab11
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cpit405_lab11;

CREATE TABLE IF NOT EXISTS tasks (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'Pending',
    CONSTRAINT valid_task_status CHECK (status IN ('Pending', 'Completed'))
);

INSERT IGNORE INTO tasks (id, title, description, status) VALUES
    (1, 'Read the lab instructions', 'Review the assessment and homework.', 'Completed'),
    (2, 'Test the task manager', 'Add a task and change its status.', 'Pending');
