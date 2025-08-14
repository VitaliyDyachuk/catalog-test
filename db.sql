-- Create schema and tables
CREATE TABLE IF NOT EXISTS categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NOT NULL,
  name VARCHAR(255) NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  created_at DATETIME NOT NULL,
  CONSTRAINT fk_products_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed data
INSERT INTO categories (name) VALUES
('Ультрабуки'),
('Смартфони'),
('Планшети');

INSERT INTO products (category_id, name, price, created_at) VALUES
(1, 'ASUS ZenBook 14', 25999.00, '2025-07-20 10:00:00'),
(1, 'Dell XPS 13', 30999.00, '2025-07-18 12:30:00'),
(1, 'HP Spectre x360', 28999.00, '2025-07-10 09:15:00'),
(2, 'iPhone 14', 39999.00, '2025-07-25 14:00:00'),
(2, 'Samsung Galaxy S23', 37999.00, '2025-07-22 16:45:00'),
(2, 'Google Pixel 8', 34999.00, '2025-07-05 08:20:00'),
(3, 'iPad Pro 11', 35999.00, '2025-07-28 11:10:00'),
(3, 'Samsung Galaxy Tab S9', 32999.00, '2025-07-12 13:55:00'),
(3, 'Lenovo Tab P12', 19999.00, '2025-07-08 17:05:00'),
(1, 'Lenovo Yoga Slim 7', 27999.00, '2025-07-30 18:30:00');
