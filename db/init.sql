CREATE DATABASE IF NOT EXISTS vulnlab
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE USER IF NOT EXISTS 'vulnlab'@'127.0.0.1' IDENTIFIED BY 'vulnlab';
CREATE USER IF NOT EXISTS 'vulnlab'@'localhost' IDENTIFIED BY 'vulnlab';
GRANT ALL PRIVILEGES ON vulnlab.* TO 'vulnlab'@'127.0.0.1';
GRANT ALL PRIVILEGES ON vulnlab.* TO 'vulnlab'@'localhost';
FLUSH PRIVILEGES;
