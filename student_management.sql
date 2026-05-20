-- student_management.sql
-- Creates database and table for Student Management System

-- 1) Create database
CREATE DATABASE IF NOT EXISTS student_management
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

-- Use the database
USE student_management;

-- 2) Create table
CREATE TABLE IF NOT EXISTS students (
  student_id INT NOT NULL,
  name VARCHAR(100) NOT NULL,
  usn VARCHAR(50) NOT NULL,
  course VARCHAR(80) NOT NULL,
  semester INT NOT NULL,
  phone_number VARCHAR(20) NOT NULL,
  email VARCHAR(120) NOT NULL,

  PRIMARY KEY (student_id),

  -- Helpful constraints (recommended)
  UNIQUE KEY uk_students_usn (usn),
  UNIQUE KEY uk_students_email (email),

  -- Basic checks
  CHECK (semester >= 1 AND semester <= 20)
) ENGINE=InnoDB;
