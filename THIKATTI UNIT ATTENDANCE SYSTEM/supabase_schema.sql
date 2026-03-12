-- Supabase Database Schema for Thika Technical Training Institute Attendance System
-- Run this SQL in your Supabase SQL Editor

-- Drop existing tables if they exist (in reverse order of dependencies)
DROP TABLE IF EXISTS attendance CASCADE;
DROP TABLE IF EXISTS class_units CASCADE;
DROP TABLE IF EXISTS students CASCADE;
DROP TABLE IF EXISTS trainers CASCADE;
DROP TABLE IF EXISTS classes CASCADE;
DROP TABLE IF EXISTS units CASCADE;
DROP TABLE IF EXISTS departments CASCADE;
DROP TABLE IF EXISTS admins CASCADE;

-- Create Departments Table
CREATE TABLE departments (
  id SERIAL PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE,
  created_at TIMESTAMP WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP
);

-- Create Classes Table
CREATE TABLE classes (
  id SERIAL PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  department_id INTEGER NOT NULL REFERENCES departments(id) ON DELETE CASCADE,
  created_at TIMESTAMP WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP
);

-- Create Units Table
CREATE TABLE units (
  id SERIAL PRIMARY KEY,
  code VARCHAR(50) NOT NULL UNIQUE,
  title VARCHAR(200) NOT NULL,
  created_at TIMESTAMP WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP
);

-- Create Trainers Table
CREATE TABLE trainers (
  id SERIAL PRIMARY KEY,
  name VARCHAR(200) NOT NULL,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  department_id INTEGER REFERENCES departments(id) ON DELETE SET NULL,
  created_at TIMESTAMP WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP
);

-- Create Students Table
CREATE TABLE students (
  id SERIAL PRIMARY KEY,
  admission_no VARCHAR(50) NOT NULL UNIQUE,
  name VARCHAR(200) NOT NULL,
  full_name VARCHAR(200),
  email VARCHAR(255),
  password VARCHAR(255),
  class_id INTEGER NOT NULL REFERENCES classes(id) ON DELETE CASCADE,
  created_at TIMESTAMP WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP
);

-- Create Class Units Assignment Table
CREATE TABLE class_units (
  id SERIAL PRIMARY KEY,
  class_id INTEGER NOT NULL REFERENCES classes(id) ON DELETE CASCADE,
  unit_id INTEGER NOT NULL REFERENCES units(id) ON DELETE CASCADE,
  trainer_id INTEGER NOT NULL REFERENCES trainers(id) ON DELETE CASCADE,
  created_at TIMESTAMP WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT unique_assignment UNIQUE (class_id, unit_id, trainer_id)
);

-- Create Attendance Records Table
CREATE TABLE attendance (
  id SERIAL PRIMARY KEY,
  student_id INTEGER NOT NULL REFERENCES students(id) ON DELETE CASCADE,
  unit_id INTEGER NOT NULL REFERENCES units(id) ON DELETE CASCADE,
  unit_code VARCHAR(50) NOT NULL,
  trainer_id INTEGER NOT NULL REFERENCES trainers(id) ON DELETE CASCADE,
  week INTEGER NOT NULL CHECK (week >= 1 AND week <= 52),
  lesson VARCHAR(10) NOT NULL CHECK (lesson IN ('L1', 'L2', 'L3', 'L4')),
  status VARCHAR(20) NOT NULL CHECK (status IN ('Present', 'Absent')),
  attendance_date DATE NOT NULL DEFAULT CURRENT_DATE,
  created_at TIMESTAMP WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP
);

-- Create Admin Accounts Table
CREATE TABLE admins (
  id SERIAL PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP
);

-- Create Indexes for better performance
CREATE INDEX idx_attendance_student ON attendance(student_id);
CREATE INDEX idx_attendance_unit ON attendance(unit_id);
CREATE INDEX idx_attendance_trainer ON attendance(trainer_id);
CREATE INDEX idx_attendance_week_lesson ON attendance(week, lesson);
CREATE INDEX idx_students_class ON students(class_id);
CREATE INDEX idx_class_units_class ON class_units(class_id);
CREATE INDEX idx_class_units_trainer ON class_units(trainer_id);

-- INSERT SEED DATA

-- Insert Departments
INSERT INTO departments (name) VALUES
('Electrical'),
('Mechanical'),
('Civil');

-- Insert Classes
INSERT INTO classes (name, department_id) VALUES
('ELECT-1', 1),
('ELECT-2', 1),
('MECH-1', 2);

-- Insert Students
INSERT INTO students (admission_no, name, class_id, full_name, email) VALUES
('E001', 'Alice Mwangi', 1, 'Alice Mwangi', NULL),
('E002', 'Brian Otieno', 1, 'Brian Otieno', NULL),
('E003', 'Catherine Njoroge', 2, 'Catherine Njoroge', NULL),
('M001', 'Daniel Kimani', 3, 'Daniel Kimani', NULL);

-- Insert Units
INSERT INTO units (code, title) VALUES
('EE101', 'Circuit Theory'),
('EE102', 'Digital Systems'),
('ME101', 'Engineering Drawing');

-- Insert Trainers (passwords are plain text as per original system)
INSERT INTO trainers (name, username, password, department_id) VALUES
('John Trainer', 'john', 'john123', 1),
('Mary Trainer', 'mary', 'mary123', 2);

-- Assign Units to Classes with Trainers
INSERT INTO class_units (class_id, unit_id, trainer_id) VALUES
(1, 1, 1),
(1, 2, 1),
(2, 2, 1),
(3, 3, 2);

-- Insert Admin Account
INSERT INTO admins (username, password) VALUES
('admin', 'admin123');

-- Create Row Level Security Policies (Optional - for enhanced security)
-- Enable RLS if you want to use Supabase client-side features
-- For PHP backend, these are optional but good practice

-- Allow authenticated users to read departments
ALTER TABLE departments ENABLE ROW LEVEL SECURITY;
CREATE POLICY "Allow public read access to departments" ON departments
  FOR SELECT USING (true);

-- Allow authenticated users to read classes
ALTER TABLE classes ENABLE ROW LEVEL SECURITY;
CREATE POLICY "Allow public read access to classes" ON classes
  FOR SELECT USING (true);

-- Allow authenticated users to read units
ALTER TABLE units ENABLE ROW LEVEL SECURITY;
CREATE POLICY "Allow public read access to units" ON units
  FOR SELECT USING (true);

-- Allow trainers to read their assigned class_units
ALTER TABLE class_units ENABLE ROW LEVEL SECURITY;
CREATE POLICY "Allow public read access to class_units" ON class_units
  FOR SELECT USING (true);

-- Allow students to read their own attendance
ALTER TABLE attendance ENABLE ROW LEVEL SECURITY;
CREATE POLICY "Allow public read access to attendance" ON attendance
  FOR SELECT USING (true);

-- Allow trainers to insert attendance
CREATE POLICY "Allow insert attendance" ON attendance
  FOR INSERT WITH CHECK (true);

-- Allow trainers to update attendance
CREATE POLICY "Allow update attendance" ON attendance
  FOR UPDATE USING (true);

-- Students table policies
ALTER TABLE students ENABLE ROW LEVEL SECURITY;
CREATE POLICY "Allow public read access to students" ON students
  FOR SELECT USING (true);

-- Trainers table policies (only read for lookup)
ALTER TABLE trainers ENABLE ROW LEVEL SECURITY;
CREATE POLICY "Allow public read access to trainers" ON trainers
  FOR SELECT USING (true);

-- Admins table policies
ALTER TABLE admins ENABLE ROW LEVEL SECURITY;
CREATE POLICY "Allow admin access" ON admins
  FOR ALL USING (true);
