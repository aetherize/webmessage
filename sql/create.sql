CREATE DATABASE IF NOT EXISTS webmessage_db;
USE webmessage_db;

CREATE TABLE users (
    id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    user VARCHAR(50) NOT NULL UNIQUE,
    pass VARCHAR(255) NOT NULL
);

CREATE TABLE messages (
    id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    sender_id CHAR(36) NOT NULL,
    recipient_id CHAR(36) NOT NULL,
    topic VARCHAR(128) NOT NULL,
    content TEXT NOT NULL,
    created_at DATETIME DEFAULT (CURRENT_TIMESTAMP()),
    FOREIGN KEY (sender_id) REFERENCES users(id),
    FOREIGN KEY (recipient_id) REFERENCES users(id)
);