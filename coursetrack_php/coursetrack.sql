-- ============================================================
-- CourseTrack Database
-- Import this file via phpMyAdmin
-- ============================================================

CREATE DATABASE IF NOT EXISTS coursetrack;
USE coursetrack;

-- USERS TABLE
CREATE TABLE IF NOT EXISTS users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    username    VARCHAR(50) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- COURSES TABLE (Parent Entity)
CREATE TABLE IF NOT EXISTS courses (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    course_code VARCHAR(20) NOT NULL UNIQUE,
    course_name VARCHAR(150) NOT NULL,
    description TEXT,
    units       INT NOT NULL DEFAULT 3,
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- CLASSES TABLE (Child Entity)
CREATE TABLE IF NOT EXISTS classes (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    course_id   INT NOT NULL,
    class_code  VARCHAR(30) NOT NULL UNIQUE,
    instructor  VARCHAR(100) NOT NULL,
    schedule    VARCHAR(100) NOT NULL,
    room        VARCHAR(50) NOT NULL,
    max_slots   INT NOT NULL DEFAULT 40,
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

-- ACTIVITY LOGS TABLE
CREATE TABLE IF NOT EXISTS activity_logs (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    username     VARCHAR(50) NOT NULL,
    action       VARCHAR(20) NOT NULL,
    entity_type  VARCHAR(30) NOT NULL,
    entity_id    INT DEFAULT NULL,
    details      TEXT NOT NULL,
    performed_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
