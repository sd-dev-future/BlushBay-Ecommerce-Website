CREATE DATABASE IF NOT EXISTS blushbay_db;
USE blushbay_db;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    role ENUM('admin','customer') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_code VARCHAR(50) NOT NULL UNIQUE,
    name VARCHAR(150) NOT NULL,
    description TEXT,
    ingredients TEXT,
    price DECIMAL(10,2) NOT NULL,
    old_price DECIMAL(10,2) NULL,
    image VARCHAR(255),
    is_active TINYINT DEFAULT 1
);

CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    status VARCHAR(50) DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

INSERT INTO products(product_code,name,description,ingredients,price,old_price,image,is_active) VALUES
('lipstick2','Ruby Matte Lipstick','A bold, velvety matte lipstick that delivers intense color in a single swipe. Designed for long-lasting wear, it keeps your lips smooth, hydrated, and confidently radiant all day.','Beeswax, Shea Butter, Vitamin E, Natural Pigments',1200,1500,'images/lipstick2.png',1),
('lipstick1','Rose Pink Matte Lipstick','A soft, romantic pink shade that enhances your natural beauty. Its creamy matte formula glides effortlessly while keeping your lips moisturized and lightweight.','Beeswax, Cocoa Butter, Vitamin E, Mineral Pigments',2300,2500,'images/lipstick1.jpg',1),
('lipstick3','Cinnamon Red Matte Lipstick','A warm, earthy red tone perfect for deeper skin tones. This rich matte lipstick provides full coverage with a smooth, non-drying finish.','Beeswax, Shea Butter, Iron Oxides, Vitamin E',2500,NULL,'images/lipstick3.png',1),
('eyeshadow','Eyeshadow Palette','A versatile palette with highly pigmented shades perfect for both everyday looks and bold glam. Blends smoothly for a flawless finish.','Mica, Talc, Silica, Vitamin E, Mineral Pigments',950,980,'images/Eyeshadow.png',1),
('blush','Blush Compact','A silky blush that adds a natural pop of color to your cheeks. Lightweight and blendable for a soft, radiant glow.','Mica, Zinc Stearate, Vitamin E, Natural Pigments',1500,1550,'images/blush.png',1),
('bronze','Bronzer','A smooth, blendable bronzer that adds warmth and definition to your face. Buildable formula for both natural and sculpted looks.','Mica, Talc, Magnesium Stearate, Mineral Pigments, Vitamin E',2800,NULL,'images/bronze.jpg',1),
('foundationCream','Foundation Cream','A lightweight foundation that blends seamlessly for smooth, natural coverage. Perfect for everyday wear with a breathable finish.','Water, Glycerin, Titanium Dioxide, Silica, Vitamin E',1700,1900,'images/foundationCream.png',1),
('cocoaFoundation','Foundation Cream - Cocoa','A rich, hydrating foundation specially designed for deeper skin tones. Provides flawless coverage with a radiant, natural finish.','Aqua (Water), Glycerin, Sodium Hyaluronate, Titanium Dioxide, Fragrance',2100,NULL,'images/cocoaFoundation.png',1),
('eyeliner','Liquid Eyeliner','A precision liquid eyeliner that glides smoothly for sharp, defined lines. Smudge-proof and long-lasting, even in heat.','Carbon Black, Beeswax, Film-Forming Agents, Vitamin B5',780,800,'images/eyelinerNew.jpg',1),
('lipliner','Lipliner','A precision lipliner that defines and shapes your lips while preventing lipstick from smudging. Smooth, long-lasting, and easy to apply.','Natural Wax, Iron Oxides, Vitamin E, Coconut Oil',380,400,'images/lipliner.jpg',1),
('highlighter','Highlighter','A luminous highlighter that enhances your features with a soft, radiant shimmer. Perfect for a glowing, dewy look.','Mica, Silica, Titanium Dioxide, Mineral Pigments',1900,2000,'images/highlighter.jpg',1),
('kajal','Kajal Waterproof','An intense black kajal that delivers deep color and stays smudge-free all day. Perfect for bold and dramatic eye looks.','Carbon Black, Castor Oil, Beeswax, Vitamin E',800,900,'images/kajal.jpg',1),
('mascara','Volume Mascara','A volumizing mascara that lifts, lengthens, and defines every lash without clumping. Gives a fuller, dramatic lash look instantly.','Natural Wax, Carbon Black, Vitamin B5, Conditioning Agents',950,NULL,'images/mascaraNew.png',1),
('concealer','Liquid Concealer','A full-coverage concealer that hides dark circles and imperfections while blending seamlessly into the skin. Long-lasting and crease-resistant.','Aqua (Water), Cyclopentasiloxane, Glycerin, Titanium Dioxide, Silica',1900,1980,'images/concealer.jpg',1),
('lipgloss','Lip Gloss','A high-shine lip gloss that adds a glossy finish while keeping your lips soft and hydrated. Perfect for both everyday wear and glam looks.','Jojoba Oil, Vitamin E, Natural Gloss Polymers',950,1000,'images/lipgloss.jpg',1),
('primer','Makeup Primer','A smoothing primer that blurs pores and creates the perfect base for long-lasting makeup. Leaves skin soft and even.','Dimethicone, Silica, Vitamin E, Hydrating Agents',2600,2800,'images/primer.jpg',1),
('lipPlump','Lip Plumper','A hydrating lip plumper that enhances volume and adds a subtle shine. Leaves your lips fuller, smoother, and irresistibly glossy.','Hyaluronic Acid, Peppermint Extract, Vitamin E, Natural Oils',1800,2000,'images/lipPlump.jpg',1),
('liptint','Cherry Lip Tint','A lightweight lip tint that gives a natural flush of color. Long-lasting and comfortable, it enhances your lips with a fresh, youthful glow.','Aqua (Water), Glycerin, Natural Pigments, Vitamin E, Shea Butter',500,550,'images/liptint.jpg',1)
ON DUPLICATE KEY UPDATE name=VALUES(name), description=VALUES(description), ingredients=VALUES(ingredients), price=VALUES(price), old_price=VALUES(old_price), image=VALUES(image), is_active=1;

-- Default admin login:
-- Email: admin@blushbay.com
-- Password: admin123
INSERT INTO users(name,email,password,phone,role) VALUES
('Web Master','admin@blushbay.com','$2y$12$aE97hs.bC77Nsqzzflx54OMxT6fWS1RzX0Hkjcsu61s2tU3r27Gve','0000000000','admin')
ON DUPLICATE KEY UPDATE email = email;

ALTER TABLE orders MODIFY status VARCHAR(50) DEFAULT 'Pending';
UPDATE orders SET status = 'Pending' WHERE status = 'Processing';

