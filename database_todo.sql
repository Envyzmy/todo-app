-- File: database_todo.sql
-- Script untuk membuat database dan tabel untuk aplikasi To-Do List

-- Buat database
CREATE DATABASE IF NOT EXISTS todo_app_db;

-- Gunakan database
USE todo_app_db;

-- Buat tabel tasks
CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    task_name VARCHAR(255) NOT NULL,
    status ENUM('pending', 'completed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Contoh data awal (opsional)
INSERT INTO tasks (task_name, status) VALUES
('Belajar PHP', 'pending'),
('Bikin aplikasi To-Do List', 'pending'),
('Review kode', 'completed');