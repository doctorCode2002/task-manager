-- Task Manager Schema
-- Run this file to create the database, tables, and seed data.

CREATE DATABASE IF NOT EXISTS `task_manager`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `task_manager`;

-- -------------------------------------------------------
-- Drop tables in reverse FK order
-- -------------------------------------------------------
DROP TABLE IF EXISTS `tasks`;
DROP TABLE IF EXISTS `users`;

-- -------------------------------------------------------
-- users
-- -------------------------------------------------------
CREATE TABLE `users` (
    `id`          INT UNSIGNED     NOT NULL AUTO_INCREMENT,
    `first_name`  VARCHAR(100)     NOT NULL,
    `last_name`   VARCHAR(100)     NOT NULL,
    `email`       VARCHAR(255)     NOT NULL,
    `password`    VARCHAR(255)     NOT NULL,
    `role`        ENUM('user','admin') NOT NULL DEFAULT 'user',
    `avatar_path` VARCHAR(500)     NULL DEFAULT NULL,
    `created_at`  TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`  TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------
-- tasks
-- -------------------------------------------------------
CREATE TABLE `tasks` (
    `id`          INT UNSIGNED     NOT NULL AUTO_INCREMENT,
    `user_id`     INT UNSIGNED     NOT NULL,
    `title`       VARCHAR(255)     NOT NULL,
    `description` TEXT             NULL DEFAULT NULL,
    `status`      ENUM('pending','completed') NOT NULL DEFAULT 'pending',
    `image_path`  VARCHAR(500)     NULL DEFAULT NULL,
    `created_at`  TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`  TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    CONSTRAINT `fk_tasks_user_id`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------
-- Seed users
-- Passwords are real bcrypt hashes generated with PHP
-- password_hash('Admin1234!', PASSWORD_DEFAULT)  -> admin hash below
-- password_hash('User1234!',  PASSWORD_DEFAULT)  -> sara hash below
-- -------------------------------------------------------
INSERT INTO `users` (`first_name`, `last_name`, `email`, `password`, `role`) VALUES
(
    'Admin',
    'User',
    'admin@taskman.test',
    '$2y$12$tpTO0cNjOyExzxOGOfRQCubVDnZho76ZvkwWHfZiA01DsX0K5CFG6',
    'admin'
),
(
    'Sara',
    'Khalil',
    'sara@taskman.test',
    '$2y$12$iD048m.Sy0Lfrbo4ho1.B.IuLDV6pcerdM9FGCO6KrAEDIMrhj85W',
    'user'
);

-- -------------------------------------------------------
-- Seed tasks
-- user_id 1 = Admin, user_id 2 = Sara
-- -------------------------------------------------------
INSERT INTO `tasks` (`user_id`, `title`, `description`, `status`) VALUES
(
    1,
    'Set up project repository',
    'Initialise the Git repository, configure .gitignore, and push the initial commit to the remote.',
    'completed'
),
(
    1,
    'Design database schema',
    'Create the users and tasks tables with appropriate columns, constraints, and foreign keys.',
    'completed'
),
(
    1,
    'Implement authentication system',
    'Build the login and registration pages with session-based authentication and password hashing.',
    'pending'
),
(
    2,
    'Write unit tests for task model',
    'Cover CRUD operations and edge cases such as missing required fields and invalid status values.',
    'pending'
),
(
    2,
    'Update profile avatar',
    'Upload a profile picture and update the avatar_path column via the profile settings page.',
    'completed'
);
