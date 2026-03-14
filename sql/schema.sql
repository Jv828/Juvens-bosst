CREATE DATABASE IF NOT EXISTS boost_sociale CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE boost_sociale;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  email VARCHAR(191) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  balance DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  is_admin TINYINT(1) NOT NULL DEFAULT 0,
  role VARCHAR(40) NOT NULL DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE providers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  api_url VARCHAR(255) NOT NULL,
  api_key VARCHAR(255) NOT NULL,
  is_default TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE services (
  id INT AUTO_INCREMENT PRIMARY KEY,
  provider_id INT NOT NULL,
  provider_service_id VARCHAR(80) NOT NULL,
  name VARCHAR(255) NOT NULL,
  category VARCHAR(120) NOT NULL DEFAULT 'General',
  provider_rate DECIMAL(12,4) NOT NULL,
  price_per_1000 DECIMAL(12,4) NOT NULL,
  min_qty INT NOT NULL,
  max_qty INT NOT NULL,
  service_type VARCHAR(60) NOT NULL DEFAULT 'default',
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uniq_provider_service (provider_id, provider_service_id),
  CONSTRAINT fk_services_provider FOREIGN KEY (provider_id) REFERENCES providers(id) ON DELETE CASCADE
);

CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  service_id INT NOT NULL,
  provider_order_id VARCHAR(120) NOT NULL,
  link TEXT NOT NULL,
  quantity INT NOT NULL,
  charge DECIMAL(12,4) NOT NULL,
  start_count INT NOT NULL DEFAULT 0,
  remains INT NOT NULL DEFAULT 0,
  status VARCHAR(80) NOT NULL DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_orders_service FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE CASCADE
);

CREATE TABLE wallet_transactions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  amount DECIMAL(12,2) NOT NULL,
  status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  note VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_wallet_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE contacts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(191) NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO providers (name, api_url, api_key, is_default)
VALUES ('Bless Panel', 'https://blesspanel.store/api/v2.php', '20f3db3f0c7cb751f24d66a39ff003fe81947bb76bcddbf3889f1c7b6f38389f', 1);

-- default admin account password: admin123
INSERT INTO users (name, username, email, password, is_admin, role, balance)
VALUES ('Admin Boost-Sociale', 'admin', 'admin@boost-sociale.com', '$2y$10$WsK6X4mr54VeVx11QVf7E.i6fg6fAByfCs4m/eFjk2zWj17WAhU06', 1, 'super_admin', 1000.00);
