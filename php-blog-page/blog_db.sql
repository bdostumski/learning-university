-- =====================================================
-- PostgreSQL SQL Script for Blog Page Database
-- Database and tables initialized on container startup
-- =====================================================

-- Drop existing tables
DROP TABLE IF EXISTS articles;
DROP TABLE IF EXISTS users;

-- =====================================================
-- Create users table
-- =====================================================

CREATE TABLE users (
    user_id SERIAL PRIMARY KEY,
    user_name VARCHAR(255) DEFAULT NULL,
    user_password VARCHAR(255) DEFAULT NULL
);

CREATE UNIQUE INDEX user_id ON public.users (user_id);

-- =====================================================
-- Create articles table
-- =====================================================

CREATE TABLE articles (
    article_id SERIAL PRIMARY KEY,
    article_title VARCHAR(255),
    article_content TEXT,
    article_image VARCHAR(255) DEFAULT NULL,
    article_timestamp TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE UNIQUE INDEX article_id ON public.articles (article_id);

-- =====================================================
-- Insert default admin user
-- Username: root
-- Password: root (MD5 hashed)
-- =====================================================

INSERT INTO users (
    user_id,
    user_name,
    user_password
)
VALUES (
    1,
    'root',
    '$2y$12$bAu.6KSrUrVOKLBd9uTftujwpnXGt9Ovz0XizrtOwcFYSXakYk3pC'
);

-- Synchronize user ID sequence
SELECT setval(
    pg_get_serial_sequence('users', 'user_id'),
    (SELECT MAX(user_id) FROM users)
);

-- =====================================================
-- Insert sample articles
-- =====================================================

INSERT INTO articles (
    article_title,
    article_content
)
VALUES
(
    'Welcome to my personal Blog Page',
    'This is your first blog post. Feel free to edit or delete it.'
),
(
    'Getting Started',
    'Welcome! This blog platform allows you to easily manage articles with a simple admin interface.'
);

-- =====================================================
-- End of Blog Page Database Initialization
-- =====================================================
