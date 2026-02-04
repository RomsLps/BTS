-- Creation de la base de donnees Datas
CREATE DATABASE IF NOT EXISTS Datas;

-- Donner les droits a l'utilisateur
GRANT ALL PRIVILEGES ON Datas.* TO 'mon_user'@'%';
FLUSH PRIVILEGES;

-- Utiliser la base Datas
USE Datas;

-- Creation de la table users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) DEFAULT 'user',
    is_banned TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Creation de la table user_logs
CREATE TABLE IF NOT EXISTS user_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    username VARCHAR(50),
    action VARCHAR(50) NOT NULL,
    ip_address VARCHAR(45),
    user_agent TEXT,
    details TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- =============================================
-- Creation de la base de donnees old_login
-- =============================================
CREATE DATABASE IF NOT EXISTS old_login;

-- Donner les droits a l'utilisateur
GRANT ALL PRIVILEGES ON old_login.* TO 'mon_user'@'%';
FLUSH PRIVILEGES;

-- Utiliser la base old_login
USE old_login;

-- Creation de la table users pour old_login
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
