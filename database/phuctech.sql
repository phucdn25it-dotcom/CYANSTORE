-- CYANSTORE: schema and sample data for MySQL / MariaDB.
SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS phuctech CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE phuctech;

CREATE TABLE IF NOT EXISTS categories (
    code VARCHAR(30) PRIMARY KEY,
    label VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS products (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(250) NOT NULL,
    category VARCHAR(30) NOT NULL,
    price BIGINT UNSIGNED NOT NULL,
    originalPrice BIGINT UNSIGNED,
    stock INT UNSIGNED NOT NULL,
    badge VARCHAR(16) NOT NULL,
    colors JSON NOT NULL,
    sizes JSON NOT NULL,
    image VARCHAR(2048) NOT NULL,
    description TEXT NOT NULL,
    FOREIGN KEY (category) REFERENCES categories(code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE categories ADD COLUMN IF NOT EXISTS department VARCHAR(16) NOT NULL DEFAULT 'fashion';
ALTER TABLE products ADD COLUMN IF NOT EXISTS specs JSON DEFAULT NULL;
CREATE TABLE IF NOT EXISTS stock_movements (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id BIGINT UNSIGNED NOT NULL,
    product_name VARCHAR(250) NOT NULL,
    direction VARCHAR(8) NOT NULL,
    quantity INT UNSIGNED NOT NULL,
    stock_before INT UNSIGNED NOT NULL,
    stock_after INT UNSIGNED NOT NULL,
    reason VARCHAR(250) NOT NULL,
    actor_email VARCHAR(254) NOT NULL,
    actor_name VARCHAR(120) NOT NULL,
    created_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS users (
    email VARCHAR(254) PRIMARY KEY,
    role VARCHAR(16) NOT NULL,
    name VARCHAR(120) NOT NULL,
    shortName VARCHAR(120) NOT NULL,
    initials VARCHAR(16) NOT NULL,
    tier VARCHAR(40) NOT NULL,
    phone VARCHAR(25) NOT NULL,
    address VARCHAR(300) NOT NULL,
    password_hash VARCHAR(255)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS activity_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    actor_email VARCHAR(254) NOT NULL,
    actor_name VARCHAR(120) NOT NULL,
    actor_role VARCHAR(16) NOT NULL,
    action VARCHAR(32) NOT NULL,
    target VARCHAR(254) NOT NULL,
    detail VARCHAR(120) NOT NULL,
    created_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE users ADD COLUMN IF NOT EXISTS cover_image MEDIUMBLOB DEFAULT NULL;
ALTER TABLE users ADD COLUMN IF NOT EXISTS auth_version BIGINT UNSIGNED NOT NULL DEFAULT 0;
CREATE TABLE IF NOT EXISTS password_resets (
    email VARCHAR(254) PRIMARY KEY,
    token_hash CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL UNIQUE,
    requested_at DATETIME NOT NULL,
    expires_at DATETIME NOT NULL,
    FOREIGN KEY (email) REFERENCES users(email) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
ALTER TABLE password_resets ADD COLUMN IF NOT EXISTS attempts TINYINT UNSIGNED NOT NULL DEFAULT 0;
CREATE TABLE IF NOT EXISTS mail_outbox (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    recipient VARCHAR(254) NOT NULL,
    subject VARCHAR(180) NOT NULL,
    body TEXT NOT NULL,
    attempts INT UNSIGNED NOT NULL DEFAULT 0,
    next_attempt_at DATETIME NOT NULL,
    sent_at DATETIME DEFAULT NULL,
    INDEX mail_due (sent_at, next_attempt_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
ALTER TABLE users ADD COLUMN IF NOT EXISTS cart_id CHAR(48) CHARACTER SET ascii COLLATE ascii_bin DEFAULT NULL;

CREATE TABLE IF NOT EXISTS orders (
    seq BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id VARCHAR(32) NOT NULL UNIQUE,
    customer VARCHAR(120) NOT NULL,
    email VARCHAR(254) NOT NULL,
    phone VARCHAR(25) NOT NULL,
    address VARCHAR(300) NOT NULL,
    items MEDIUMTEXT NOT NULL,
    total BIGINT UNSIGNED NOT NULL,
    status VARCHAR(40) NOT NULL,
    ordered_at DATE NOT NULL,
    INDEX orders_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS order_items (
    order_id VARCHAR(32) NOT NULL,
    product_id BIGINT UNSIGNED NOT NULL,
    name VARCHAR(250) NOT NULL,
    color VARCHAR(80) NOT NULL,
    size VARCHAR(16) NOT NULL,
    quantity INT UNSIGNED NOT NULL,
    unit_price BIGINT UNSIGNED NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE orders ADD COLUMN IF NOT EXISTS payment_method VARCHAR(20) DEFAULT NULL;
ALTER TABLE orders ADD COLUMN IF NOT EXISTS notification_email VARCHAR(254) DEFAULT NULL;
ALTER TABLE orders ADD COLUMN IF NOT EXISTS ordered_time TIME DEFAULT NULL;
CREATE TABLE IF NOT EXISTS order_notes (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id VARCHAR(32) NOT NULL,
    author_email VARCHAR(254) NOT NULL,
    author_name VARCHAR(120) NOT NULL,
    body VARCHAR(500) NOT NULL,
    created_at DATETIME NOT NULL,
    INDEX order_notes_order (order_id, id),
    FOREIGN KEY (order_id) REFERENCES orders(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
ALTER TABLE orders ADD COLUMN IF NOT EXISTS payment_confirmed_at DATETIME DEFAULT NULL;
ALTER TABLE orders ADD COLUMN IF NOT EXISTS payment_confirmed_by VARCHAR(254) DEFAULT NULL;
ALTER TABLE orders ADD COLUMN IF NOT EXISTS goods_checked_at DATETIME DEFAULT NULL;
ALTER TABLE orders ADD COLUMN IF NOT EXISTS goods_checked_by VARCHAR(254) DEFAULT NULL;
ALTER TABLE orders ADD COLUMN IF NOT EXISTS payment_expires_at DATETIME DEFAULT NULL;
ALTER TABLE orders ADD INDEX IF NOT EXISTS orders_payment_expiry (status, payment_expires_at);
UPDATE orders SET status = 'Chờ thanh toán'
WHERE payment_method = 'bank_transfer' AND status = 'Chờ xác nhận' AND payment_confirmed_at IS NULL;
UPDATE orders SET payment_expires_at = UTC_TIMESTAMP() + INTERVAL 5 MINUTE
WHERE status = 'Chờ thanh toán' AND payment_expires_at IS NULL;

DELIMITER $$
CREATE PROCEDURE IF NOT EXISTS expire_pending_transfers()
BEGIN
    DECLARE finished BOOLEAN DEFAULT FALSE;
    DECLARE pending_id VARCHAR(32);
    DECLARE pending CURSOR FOR
        SELECT id FROM orders WHERE status = 'Chờ thanh toán' AND payment_expires_at <= UTC_TIMESTAMP();
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET finished = TRUE;
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;

    OPEN pending;
    expiry_loop: LOOP
        FETCH pending INTO pending_id;
        IF finished THEN LEAVE expiry_loop; END IF;
        START TRANSACTION;
        UPDATE orders SET status = 'Đã hủy thanh toán'
        WHERE id = pending_id AND status = 'Chờ thanh toán' AND payment_expires_at <= UTC_TIMESTAMP();
        IF ROW_COUNT() = 1 THEN
            UPDATE products p JOIN (
                SELECT product_id, SUM(quantity) AS quantity FROM order_items
                WHERE order_id = pending_id GROUP BY product_id
            ) i ON i.product_id = p.id
            SET p.stock = p.stock + i.quantity;
        END IF;
        COMMIT;
    END LOOP;
    CLOSE pending;
END$$
CREATE EVENT IF NOT EXISTS cyanstore_expire_transfers
ON SCHEDULE EVERY 10 SECOND
DO CALL expire_pending_transfers()$$
DELIMITER ;

CREATE TABLE IF NOT EXISTS settings (
    id TINYINT UNSIGNED PRIMARY KEY CHECK (id = 1),
    storeName VARCHAR(80) NOT NULL,
    freeShipThreshold BIGINT UNSIGNED NOT NULL,
    promoCode VARCHAR(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS carts (
    id CHAR(48) CHARACTER SET ascii COLLATE ascii_bin PRIMARY KEY,
    promo VARCHAR(30) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS cart_items (
    seq BIGINT UNSIGNED AUTO_INCREMENT UNIQUE,
    cart_id CHAR(48) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    product_id BIGINT UNSIGNED NOT NULL,
    color VARCHAR(80) COLLATE utf8mb4_bin NOT NULL,
    size VARCHAR(16) COLLATE utf8mb4_bin NOT NULL,
    quantity INT UNSIGNED NOT NULL,
    PRIMARY KEY (cart_id, product_id, color, size),
    FOREIGN KEY (cart_id) REFERENCES carts(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

START TRANSACTION;
SET @phuctech_seed := NOT EXISTS (SELECT 1 FROM settings WHERE id = 1);

-- Categories
INSERT INTO categories (code, label) SELECT 'ao', 'Áo' WHERE @phuctech_seed;
INSERT INTO categories (code, label) SELECT 'quan', 'Quần' WHERE @phuctech_seed;
INSERT INTO categories (code, label) SELECT 'phukien', 'Phụ kiện' WHERE @phuctech_seed;
INSERT INTO categories (code, label) SELECT 'giaydep', 'Giày dép' WHERE @phuctech_seed;

-- Products
INSERT INTO products (id, name, category, price, originalPrice, stock, badge, colors, sizes, image, description) SELECT 1, 'Áo Sơ Mi Linen Cổ Trụ Cao Cấp', 'ao', 890000, 1120000, 34, 'sale', '[{"name":"Trắng Ngà","hex":"#F5F5F0"},{"name":"Be Cát","hex":"#D6CBBF"}]', '["S","M","L","XL"]', 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?auto=format&fit=crop&w=800&q=80', 'Chất liệu 100% sợi lanh tự nhiên thoáng khí, xử lý làm mềm bề mặt mang lại cảm giác thanh lịch.' WHERE @phuctech_seed;
INSERT INTO products (id, name, category, price, originalPrice, stock, badge, colors, sizes, image, description) SELECT 2, 'Quần Tây Ống Suông Xếp Ly', 'quan', 1250000, NULL, 22, 'new', '[{"name":"Xám Than","hex":"#3F3F46"},{"name":"Đen","hex":"#111111"}]', '["S","M","L","XL"]', 'https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?auto=format&fit=crop&w=800&q=80', 'Phom dáng suông thẳng hiện đại với đường ly trước sắc sảo, chất vải wool-blend đứng phom.' WHERE @phuctech_seed;
INSERT INTO products (id, name, category, price, originalPrice, stock, badge, colors, sizes, image, description) SELECT 3, 'Túi Xách Da Bê Dáng Tối Giản', 'phukien', 2490000, 2990000, 15, 'sale', '[{"name":"Nâu Cognac","hex":"#7C4A2D"},{"name":"Đen","hex":"#18181B"}]', '["S","M","L","XL"]', 'https://images.unsplash.com/photo-1584917865442-de89df76afd3?auto=format&fit=crop&w=800&q=80', 'Chế tác thủ công từ da bê nguyên tấm mềm mại, khóa nam châm ẩn tinh tế.' WHERE @phuctech_seed;
INSERT INTO products (id, name, category, price, originalPrice, stock, badge, colors, sizes, image, description) SELECT 4, 'Giày Loafer Da Lộn Đế Kếch', 'giaydep', 1890000, NULL, 19, 'new', '[{"name":"Nâu Espresso","hex":"#4A3525"},{"name":"Be Sáng","hex":"#D2C5B4"}]', '["S","M","L","XL"]', 'https://images.unsplash.com/photo-1614252369475-531eba835eb1?auto=format&fit=crop&w=800&q=80', 'Thiết kế giày lười kinh điển với bề mặt da lộn nhập khẩu chống bám bụi và lót đệm êm ái.' WHERE @phuctech_seed;
INSERT INTO products (id, name, category, price, originalPrice, stock, badge, colors, sizes, image, description) SELECT 5, 'Áo Khoác Blazer Dáng Rộng', 'ao', 1950000, 2400000, 14, 'sale', '[{"name":"Kem Sữa","hex":"#EAE6DF"},{"name":"Đen","hex":"#141414"}]', '["S","M","L","XL"]', 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?auto=format&fit=crop&w=800&q=80', 'Điểm nhấn hoàn hảo cho mọi bản phối. Cầu vai đệm mỏng tự nhiên tạo nét phóng khoáng.' WHERE @phuctech_seed;
INSERT INTO products (id, name, category, price, originalPrice, stock, badge, colors, sizes, image, description) SELECT 6, 'Kính Mát Gọng Acetate Tinh Chế', 'phukien', 950000, NULL, 40, 'none', '[{"name":"Đồi Mồi","hex":"#5C3A21"},{"name":"Đen Khói","hex":"#27272A"}]', '["S","M","L","XL"]', 'https://images.unsplash.com/photo-1511499767150-a48a237f0083?auto=format&fit=crop&w=800&q=80', 'Gọng kính làm từ Cellulose Acetate bền nhẹ, tròng kính phân cực chống tia UV400.' WHERE @phuctech_seed;
INSERT INTO products (id, name, category, price, originalPrice, stock, badge, colors, sizes, image, description) SELECT 7, 'Quần Jeans Thô Nguyên Bản', 'quan', 1120000, 1350000, 28, 'sale', '[{"name":"Xanh Chàm","hex":"#1E293B"},{"name":"Trắng Ngà","hex":"#F4F4F5"}]', '["S","M","L","XL"]', 'https://images.unsplash.com/photo-1542272604-787c3835535d?auto=format&fit=crop&w=800&q=80', 'Vải denim 13oz dệt dày dặn, giữ màu bền bỉ và ôm vừa vặn theo chuyển động.' WHERE @phuctech_seed;
INSERT INTO products (id, name, category, price, originalPrice, stock, badge, colors, sizes, image, description) SELECT 8, 'Giày Sneaker Da Trắng Tối Giản', 'giaydep', 1650000, NULL, 26, 'new', '[{"name":"Trắng Tinh Khôi","hex":"#FFFFFF"},{"name":"Gót Xám","hex":"#D4D4D8"}]', '["S","M","L","XL"]', 'https://images.unsplash.com/photo-1549298916-b41d501d3772?auto=format&fit=crop&w=800&q=80', 'Da Nappa nguyên hạt kết hợp đế cao su khâu chắc chắn, phù hợp mọi phong cách.' WHERE @phuctech_seed;

-- Sample accounts (demo passwords stored as bcrypt hashes)
INSERT INTO users (email, role, name, shortName, initials, tier, phone, address, password_hash) SELECT 'khachhang@phuctech.vn', 'user', 'Nguyễn Minh Anh', 'Minh Anh', 'MA', 'Gold', '0909 123 456', '45 Lê Lợi, Q.1, TP.HCM', '$2y$10$OnjGruL0IatVItQZp.4f0Ofsx6csLhYX9N0Zp9OBgbSR.UfktDP2e' WHERE @phuctech_seed;
INSERT INTO users (email, role, name, shortName, initials, tier, phone, address, password_hash) SELECT 'huy.dang@gmail.com', 'user', 'Đặng Quốc Huy', 'Quốc Huy', 'QH', 'Platinum', '0933 222 111', '205 Phố Huế, Hai Bà Trưng, Hà Nội', NULL WHERE @phuctech_seed;
INSERT INTO users (email, role, name, shortName, initials, tier, phone, address, password_hash) SELECT 'bao.le@gmail.com', 'user', 'Lê Hoàng Bảo', 'Hoàng Bảo', 'HB', 'Gold', '0912 888 999', '12 Nguyễn Huệ, Q.1, TP.HCM', NULL WHERE @phuctech_seed;
INSERT INTO users (email, role, name, shortName, initials, tier, phone, address, password_hash) SELECT 'vy.pham@gmail.com', 'user', 'Phạm Thảo Vy', 'Thảo Vy', 'TV', 'Silver', '0987 654 321', '88 Trần Phú, Hải Châu, Đà Nẵng', NULL WHERE @phuctech_seed;
INSERT INTO users (email, role, name, shortName, initials, tier, phone, address, password_hash) SELECT 'admin@phuctech.vn', 'admin', 'Trần Hoàng Nam', 'Hoàng Nam', 'HN', 'Quản trị viên', '', '', '$2y$10$5EqsFcDbO78eIiPhdKiZtO2Z6erXuKGVn.se7eHnXNw7n4CPfaBV6' WHERE @phuctech_seed;
INSERT INTO users (email, role, name, shortName, initials, tier, phone, address, password_hash)
SELECT 'nhanvien@phuctech.vn', 'staff', 'Nhân viên mẫu', 'Nhân viên', 'NV', 'Nhân viên', '', '', '$2y$10$OTNNLHcsM2h2u/o2bnKXZOeG../WfvUJxuIyO2Jl4Nw7BRheXDq0y'
WHERE NOT EXISTS (SELECT 1 FROM users WHERE email = 'nhanvien@phuctech.vn');

-- Historical sample orders (summary retained as provided)
INSERT INTO orders (id, customer, email, phone, address, items, total, status, ordered_at) SELECT '#PT8901', 'Nguyễn Minh Anh', 'khachhang@phuctech.vn', '0909 123 456', '45 Lê Lợi, Q.1, TP.HCM', 'Áo Sơ Mi Linen (x1), Quần Tây Ống Suông (x1)', 2140000, 'Hoàn thành', '2026-11-18' WHERE @phuctech_seed;
INSERT INTO orders (id, customer, email, phone, address, items, total, status, ordered_at) SELECT '#PT8902', 'Lê Hoàng Bảo', 'bao.le@gmail.com', '0912 888 999', '12 Nguyễn Huệ, Q.1, TP.HCM', 'Túi Xách Da Bê Dáng Tối Giản (x1)', 2490000, 'Đang giao', '2026-11-18' WHERE @phuctech_seed;
INSERT INTO orders (id, customer, email, phone, address, items, total, status, ordered_at) SELECT '#PT8903', 'Phạm Thảo Vy', 'vy.pham@gmail.com', '0987 654 321', '88 Trần Phú, Hải Châu, Đà Nẵng', 'Áo Khoác Blazer Dáng Rộng (x1)', 1950000, 'Chờ xác nhận', '2026-11-19' WHERE @phuctech_seed;
INSERT INTO orders (id, customer, email, phone, address, items, total, status, ordered_at) SELECT '#PT8904', 'Đặng Quốc Huy', 'huy.dang@gmail.com', '0933 222 111', '205 Phố Huế, Hai Bà Trưng, Hà Nội', 'Giày Loafer Da Lộn (x1), Kính Mát (x1)', 2840000, 'Hoàn thành', '2026-11-17' WHERE @phuctech_seed;
INSERT INTO orders (id, customer, email, phone, address, items, total, status, ordered_at) SELECT '#PT8905', 'Nguyễn Minh Anh', 'khachhang@phuctech.vn', '0909 123 456', '45 Lê Lợi, Q.1, TP.HCM', 'Giày Sneaker Da Trắng Tối Giản (x1)', 1650000, 'Đang giao', '2026-11-19' WHERE @phuctech_seed;

-- Store settings
INSERT INTO settings (id, storeName, freeShipThreshold, promoCode) SELECT 1, 'CYANSTORE', 1500000, 'GIAM10' WHERE @phuctech_seed;
UPDATE settings SET storeName = 'CYANSTORE' WHERE id = 1 AND UPPER(TRIM(storeName)) IN ('LUMINA', 'PHUCTECH');
-- BEGIN CYANSTORE TECHNOLOGY SEED
SET @cyanstore_tech_seed := NOT EXISTS (SELECT 1 FROM categories WHERE code = 'tech_audio');
INSERT INTO categories (code, label, department) SELECT 'tech_audio', 'Âm thanh', 'tech' WHERE @cyanstore_tech_seed;
INSERT INTO categories (code, label, department) SELECT 'tech_wearable', 'Thiết bị đeo', 'tech' WHERE @cyanstore_tech_seed;
INSERT INTO categories (code, label, department) SELECT 'tech_home', 'Smart Home', 'tech' WHERE @cyanstore_tech_seed;
INSERT INTO categories (code, label, department) SELECT 'tech_accessories', 'Phụ kiện công nghệ', 'tech' WHERE @cyanstore_tech_seed;
INSERT INTO products (name, category, price, originalPrice, stock, badge, colors, sizes, image, description, specs)
SELECT 'Robot hút bụi Cyanstore Robo V2', 'tech_home', 7890000, 8990000, 20, 'new', '[{"name":"Đen","hex":"#111111"},{"name":"Trắng","hex":"#F5F5F4"}]', '["Tiêu chuẩn"]', 'https://images.unsplash.com/photo-1558317374-067fb5f30001?auto=format&fit=crop&w=800&q=80', 'Robot hút bụi lau nhà điều hướng laser LiDAR thông minh, lực hút mạnh mẽ 6000Pa vận hành êm ái.', '["LiDAR 6000Pa","Tự giặt giẻ","Tránh vật cản AI"]' WHERE @cyanstore_tech_seed;
INSERT INTO products (name, category, price, originalPrice, stock, badge, colors, sizes, image, description, specs)
SELECT 'Loa di động Cyanstore Acoustic Mini', 'tech_audio', 2790000, 3190000, 20, 'sale', '[{"name":"Đen","hex":"#111111"},{"name":"Vàng","hex":"#C5A059"}]', '["Tiêu chuẩn"]', 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?auto=format&fit=crop&w=800&q=80', 'Loa di động bọc vải dệt cao cấp, âm trầm sâu lắng lan tỏa 360 độ phù hợp cho mọi không gian.', '["Âm thanh 360°","Chống nước IP67","Pin 18 giờ"]' WHERE @cyanstore_tech_seed;
INSERT INTO products (name, category, price, originalPrice, stock, badge, colors, sizes, image, description, specs)
SELECT 'Củ sạc nhanh Cyanstore GaN 140W', 'tech_accessories', 1450000, null, 20, 'none', '[{"name":"Đen","hex":"#111111"},{"name":"Trắng","hex":"#F5F5F4"}]', '["Tiêu chuẩn"]', 'https://images.unsplash.com/photo-1583863788434-e58a36330cf0?auto=format&fit=crop&w=800&q=80', 'Trạm sạc nhanh công nghệ GaN thế hệ 3 công suất 140W, sạc đồng thời MacBook Pro, điện thoại và tai nghe.', '["GaN III 140W","3 USB-C + 1 USB-A","PD 3.1"]' WHERE @cyanstore_tech_seed;
INSERT INTO products (name, category, price, originalPrice, stock, badge, colors, sizes, image, description, specs)
SELECT 'Máy lọc không khí Cyanstore Pure Air', 'tech_home', 4690000, 5200000, 20, 'sale', '[{"name":"Trắng","hex":"#F5F5F4"},{"name":"Xám bạc","hex":"#D6D3D1"}]', '["Tiêu chuẩn"]', 'https://images.unsplash.com/photo-1585771724684-38269d6639fd?auto=format&fit=crop&w=800&q=80', 'Máy lọc không khí tối giản màng lọc HEPA H13 3 lớp, loại bỏ 99.97% bụi mịn PM2.5 và khử mùi hiệu quả.', '["HEPA H13","Độ ồn 22dB","Phòng 45m²"]' WHERE @cyanstore_tech_seed;
INSERT INTO products (name, category, price, originalPrice, stock, badge, colors, sizes, image, description, specs)
SELECT 'Bàn phím cơ Cyanstore Key 75', 'tech_accessories', 3150000, null, 20, 'new', '[{"name":"Xám than","hex":"#292524"},{"name":"Bạc","hex":"#E7E5E4"}]', '["Tiêu chuẩn"]', 'https://images.unsplash.com/photo-1595225476474-87563907a212?auto=format&fit=crop&w=800&q=80', 'Bàn phím cơ không dây vỏ nhôm CNC nguyên khối, hỗ trợ Hot-swap và kết nối đa thiết bị mượt mà.', '["CNC Aluminum","Gasket Mount","3 Modes"]' WHERE @cyanstore_tech_seed;
INSERT INTO products (name, category, price, originalPrice, stock, badge, colors, sizes, image, description, specs)
SELECT 'Đèn bàn Cyanstore Halo Desk', 'tech_home', 1890000, 2290000, 20, 'sale', '[{"name":"Đen","hex":"#111111"},{"name":"Trắng","hex":"#F5F5F4"}]', '["Tiêu chuẩn"]', 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?auto=format&fit=crop&w=800&q=80', 'Đèn bàn thông minh bảo vệ mắt chuẩn quang phổ tự nhiên, tự động điều chỉnh độ sáng theo môi trường.', '["CRI >97","Cảm biến ánh sáng","App Control"]' WHERE @cyanstore_tech_seed;
INSERT INTO products (name, category, price, originalPrice, stock, badge, colors, sizes, image, description, specs)
SELECT 'Đồng hồ Cyanstore Chrono S', 'tech_wearable', 5490000, null, 20, 'new', '[{"name":"Đen","hex":"#111111"},{"name":"Bạc","hex":"#E7E5E4"}]', '["Tiêu chuẩn"]', 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=800&q=80', 'Đồng hồ thông minh viền Titanium siêu mỏng, theo dõi nhịp tim, SpO2 và giấc ngủ chính xác 24/7.', '["AMOLED 1.43 inch","Khung Titan","Pin 14 ngày"]' WHERE @cyanstore_tech_seed;
INSERT INTO products (name, category, price, originalPrice, stock, badge, colors, sizes, image, description, specs)
SELECT 'Tai nghe Cyanstore Sound One', 'tech_audio', 4290000, 4990000, 20, 'sale', '[{"name":"Đen","hex":"#111111"},{"name":"Xám bạc","hex":"#D6D3D1"},{"name":"Vàng","hex":"#C5A059"}]', '["Tiêu chuẩn"]', 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=800&q=80', 'Tai nghe chống ồn chủ động chuẩn Hi-Res Audio, khung hợp kim nhôm siêu nhẹ và đệm tai da cừu mềm mại.', '["ANC -48dB","Pin 45 giờ","Bluetooth 5.4"]' WHERE @cyanstore_tech_seed;
-- END CYANSTORE TECHNOLOGY SEED
COMMIT;

DELIMITER $$
CREATE TRIGGER IF NOT EXISTS cyanstore_order_mail_insert AFTER INSERT ON orders
FOR EACH ROW
BEGIN
    IF COALESCE(NULLIF(NEW.notification_email, ''), NULLIF(NEW.email, '')) IS NOT NULL THEN
        INSERT INTO mail_outbox (recipient, subject, body, next_attempt_at)
        VALUES (COALESCE(NULLIF(NEW.notification_email, ''), NEW.email),
            CONCAT('CYANSTORE - Đã tiếp nhận ', NEW.id),
            CONCAT('CYANSTORE đã tiếp nhận yêu cầu ', NEW.id, '. Trạng thái: ', NEW.status,
                '. Tổng thanh toán: ', NEW.total, ' VND.'), UTC_TIMESTAMP());
    END IF;
END$$
CREATE TRIGGER IF NOT EXISTS cyanstore_order_mail_update AFTER UPDATE ON orders
FOR EACH ROW
BEGIN
    IF OLD.status <> NEW.status AND COALESCE(NULLIF(NEW.notification_email, ''), NULLIF(NEW.email, '')) IS NOT NULL THEN
        INSERT INTO mail_outbox (recipient, subject, body, next_attempt_at)
        VALUES (COALESCE(NULLIF(NEW.notification_email, ''), NEW.email),
            CONCAT('CYANSTORE - ', NEW.id, ': ', NEW.status),
            CONCAT('Đơn ', NEW.id, ' hiện có trạng thái: ', NEW.status,
                IF(NEW.payment_confirmed_at IS NOT NULL AND OLD.payment_confirmed_at IS NULL, '. CYANSTORE đã xác nhận nhận được tiền chuyển khoản.', '.'),
                ' Tổng thanh toán: ', NEW.total, ' VND.'), UTC_TIMESTAMP());
    END IF;
END$$
DELIMITER ;
