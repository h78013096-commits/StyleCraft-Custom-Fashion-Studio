CREATE DATABASE IF NOT EXISTS stylecraft_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE stylecraft_db;

CREATE TABLE IF NOT EXISTS categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description VARCHAR(255) NOT NULL,
    image VARCHAR(255) NOT NULL,
    page_link VARCHAR(255) NOT NULL DEFAULT 'shop.php',
    sort_order INT NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS products (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id INT UNSIGNED NULL,
    name VARCHAR(150) NOT NULL,
    description TEXT NULL,
    price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    image VARCHAR(255) NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_products_category
      FOREIGN KEY (category_id) REFERENCES categories(id)
      ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS contact_messages (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL,
    subject VARCHAR(190) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('new','read','replied') NOT NULL DEFAULT 'new',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO categories (name, description, image, page_link, sort_order)
SELECT 'Elegant Dresses', 'Choose a dress and customize your style.', '84bd6b8f20eb20263c4521ef50b21921.jpg', 'Elegant Dresses.html', 1
WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name = 'Elegant Dresses');

INSERT INTO categories (name, description, image, page_link, sort_order)
SELECT 'Traditional Wear', 'Create a beautiful outfit for every occasion.', 'blue-organza-saree-blouse-with-saree-tra.jpg', 'Traditional wear.html', 2
WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name = 'Traditional Wear');

INSERT INTO categories (name, description, image, page_link, sort_order)
SELECT 'Bridal Wear', 'Explore elegant bridal styles for your special day.', 'the-royal-maroon-pishwas-maroon-gown-mar.jpg', 'Bridal Wear.html', 3
WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name = 'Bridal Wear');

INSERT INTO categories (name, description, image, page_link, sort_order)
SELECT 'Party Wear', 'Find a statement outfit for your next event.', 'mauve-royal-elegance-luxury-embroidered-.jpg', 'Party Wear.html', 4
WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name = 'Party Wear');

INSERT INTO categories (name, description, image, page_link, sort_order)
SELECT 'Handbags', 'Complete your look with a stylish handbag.', 'elegant-pink-womens-handbag-stylish-fash.jpg', 'Handbags.html', 5
WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name = 'Handbags');

INSERT INTO categories (name, description, image, page_link, sort_order)
SELECT 'Fashion Shoes', 'Discover footwear for your personal style.', 'erika-fane-white-heels-with-silver-accen.jpg', 'Fashion Shoes.html', 6
WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name = 'Fashion Shoes');
