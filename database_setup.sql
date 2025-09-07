CREATE DATABASE IF NOT EXISTS pawplay_toys;
USE pawplay_toys;

-- Create users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    pet_name VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create products table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image_url VARCHAR(255),
    category ENUM('cat', 'dog', 'bird') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create cart table
CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Insert sample products
INSERT INTO products (name, description, price, image_url, category) VALUES
-- Cat products
('Cat Feather Wand', 'Interactive feather toy for cats', 12.99, '/pawplay_pet_store_complete_fixed/images/feather.png', 'cat'),
('Cat Mouse Toy', 'Plush mouse toy for cats', 4.99, '/pawplay_pet_store_complete_fixed/images/mouse.png', 'cat'),
('Cat Puzzle Feeder', 'Interactive puzzle for cats', 15.99, '/pawplay_pet_store_complete_fixed/images/puzzle.png', 'cat'),

-- Dog products
('Dog Rope Toy', 'Durable rope toy for dogs', 8.99, '/pawplay_pet_store_complete_fixed/images/rope.png', 'dog'),
('Dog Bone Chew', 'Natural bone for chewing', 6.99, '/pawplay_pet_store_complete_fixed/images/bone.png', 'dog'),
('Dog Frisbee', 'Flying disc for outdoor play', 11.99, '/pawplay_pet_store_complete_fixed/images/disck.png', 'dog'),

-- Bird products
('Bird Ladder', 'Colorful ladder for birds', 9.99, '/pawplay_pet_store_complete_fixed/images/ladder.png', 'bird'),
('Bird Mirror', 'Reflective toy for birds', 5.99, '/pawplay_pet_store_complete_fixed/images/mirror.png', 'bird'),
('Bird Bell Toy', 'Musical bell toy for birds', 7.99, '/pawplay_pet_store_complete_fixed/images/bell.png', 'bird');

-- Display success message
SELECT 'Database setup completed successfully!' as Status;

