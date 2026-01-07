-- Schema for Elite Events (run manually via MySQL client before deploying)

-- Admin users
CREATE TABLE IF NOT EXISTS admin_users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Clients
CREATE TABLE IF NOT EXISTS clients (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255),
  phone VARCHAR(50) NOT NULL,
  whatsapp VARCHAR(50),
  event_type ENUM('Wedding','Corporate','Birthday','Other') DEFAULT NULL,
  event_date DATE DEFAULT NULL,
  guests INT DEFAULT NULL,
  message TEXT,
  status ENUM('Pending','Confirmed','Completed','Cancelled') DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  KEY idx_clients_created_at (created_at),
  KEY idx_clients_event_date (event_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Quote requests
CREATE TABLE IF NOT EXISTS quote_requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  phone VARCHAR(50) NOT NULL,
  email VARCHAR(255),
  event_type ENUM('Wedding','Corporate','Birthday','Other') DEFAULT NULL,
  event_date DATE DEFAULT NULL,
  guests INT DEFAULT NULL,
  message TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  KEY idx_quote_requests_created_at (created_at),
  KEY idx_quote_requests_event_date (event_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- To create an admin user (run manually, replacing placeholders):
-- INSERT INTO admin_users (username, password_hash) VALUES ('<ADMIN_USERNAME>', '<PHP_PASSWORD_HASH>')
-- ON DUPLICATE KEY UPDATE password_hash = VALUES(password_hash);
-- Where <PHP_PASSWORD_HASH> can be generated via PHP CLI:
-- php -r "echo password_hash(getenv('ADMIN_PASSWORD') ?: 'ChangeMe123!', PASSWORD_DEFAULT), PHP_EOL;"
