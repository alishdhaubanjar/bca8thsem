-- Supabase / Postgres schema for Library Management
-- Run this in the Supabase SQL editor

-- users table (admins and students)
CREATE TABLE IF NOT EXISTS users (
  id uuid PRIMARY KEY DEFAULT gen_random_uuid(),
  name text,
  email text UNIQUE,
  password text,
  role text DEFAULT 'student', -- 'admin' or 'student'
  student_id text,
  department text,
  created_at timestamptz DEFAULT now()
);

-- books table
CREATE TABLE IF NOT EXISTS books (
  id uuid PRIMARY KEY DEFAULT gen_random_uuid(),
  title text NOT NULL,
  author text,
  isbn text,
  publisher text,
  year int,
  category text,
  total_count int DEFAULT 1,
  available_count int DEFAULT 1,
  description text,
  created_at timestamptz DEFAULT now()
);

-- transactions table
CREATE TABLE IF NOT EXISTS transactions (
  id uuid PRIMARY KEY DEFAULT gen_random_uuid(),
  book_id uuid REFERENCES books(id) ON DELETE SET NULL,
  user_id uuid REFERENCES users(id) ON DELETE SET NULL,
  borrow_date date,
  due_date date,
  return_date date,
  status text DEFAULT 'borrowed' -- 'borrowed', 'returned', 'requested'
);

-- members view can be same as users where role='student'
