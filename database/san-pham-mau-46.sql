-- CYANSTORE: thêm/cập nhật 46 sản phẩm mẫu, tồn kho mặc định 40.
-- Chọn database phuctech trước khi chạy trong phpMyAdmin.
SET NAMES utf8mb4;
USE phuctech;
START TRANSACTION;
INSERT INTO categories (code, label, department) VALUES
('ao','Áo','fashion'),
('quan','Quần','fashion'),
('phukien','Phụ kiện','fashion'),
('giaydep','Giày dép','fashion'),
('tech_audio','Âm thanh','tech'),
('tech_wearable','Thiết bị đeo','tech'),
('tech_home','Smart Home','tech'),
('tech_accessories','Phụ kiện công nghệ','tech')
ON DUPLICATE KEY UPDATE label=VALUES(label), department=VALUES(department);
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Dép Sandal Quai Chéo Tối Giản','giaydep',650000,NULL,40,'none','[{"name":"Trắng","hex":"#FFFFFF"},{"name":"Đen","hex":"#171717"}]','["S","M","L","XL"]','https://placehold.co/800x1000/F2F1EE/171717?text=D%C3%A9p%20Sandal%20Quai%20Ch%C3%A9o%20T%E1%BB%91i%20Gi%E1%BA%A3n','Sản phẩm mẫu CYANSTORE: Dép Sandal Quai Chéo Tối Giản. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Dép Sandal Quai Chéo Tối Giản');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Giày Cao Gót Mũi Nhọn Classic','giaydep',1290000,NULL,40,'none','[{"name":"Trắng","hex":"#FFFFFF"},{"name":"Đen","hex":"#171717"}]','["S","M","L","XL"]','https://placehold.co/800x1000/F2F1EE/171717?text=Gi%C3%A0y%20Cao%20G%C3%B3t%20M%C5%A9i%20Nh%E1%BB%8Dn%20Classic','Sản phẩm mẫu CYANSTORE: Giày Cao Gót Mũi Nhọn Classic. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Giày Cao Gót Mũi Nhọn Classic');
UPDATE products SET stock=40, price=1120000 WHERE name='Quần Jeans Thô Nguyên Bản';
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Quần Tây Xếp Ly Ống Suông','quan',890000,NULL,40,'none','[{"name":"Xanh đậm","hex":"#1E293B"},{"name":"Đen","hex":"#171717"}]','["S","M","L","XL"]','https://placehold.co/800x1000/F2F1EE/171717?text=Qu%E1%BA%A7n%20T%C3%A2y%20X%E1%BA%BFp%20Ly%20%E1%BB%90ng%20Su%C3%B4ng','Sản phẩm mẫu CYANSTORE: Quần Tây Xếp Ly Ống Suông. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Quần Tây Xếp Ly Ống Suông');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Quần Jogger Kaki Túi Hộp','quan',750000,NULL,40,'none','[{"name":"Xanh đậm","hex":"#1E293B"},{"name":"Đen","hex":"#171717"}]','["S","M","L","XL"]','https://placehold.co/800x1000/F2F1EE/171717?text=Qu%E1%BA%A7n%20Jogger%20Kaki%20T%C3%BAi%20H%E1%BB%99p','Sản phẩm mẫu CYANSTORE: Quần Jogger Kaki Túi Hộp. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Quần Jogger Kaki Túi Hộp');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Quần Short Linen Mùa Hè','quan',590000,NULL,40,'none','[{"name":"Xanh đậm","hex":"#1E293B"},{"name":"Đen","hex":"#171717"}]','["S","M","L","XL"]','https://placehold.co/800x1000/F2F1EE/171717?text=Qu%E1%BA%A7n%20Short%20Linen%20M%C3%B9a%20H%C3%A8','Sản phẩm mẫu CYANSTORE: Quần Short Linen Mùa Hè. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Quần Short Linen Mùa Hè');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Quần Jeans Xanh Rách Nhẹ','quan',980000,NULL,40,'none','[{"name":"Xanh đậm","hex":"#1E293B"},{"name":"Đen","hex":"#171717"}]','["S","M","L","XL"]','https://placehold.co/800x1000/F2F1EE/171717?text=Qu%E1%BA%A7n%20Jeans%20Xanh%20R%C3%A1ch%20Nh%E1%BA%B9','Sản phẩm mẫu CYANSTORE: Quần Jeans Xanh Rách Nhẹ. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Quần Jeans Xanh Rách Nhẹ');
UPDATE products SET stock=40, price=1950000 WHERE name='Áo Khoác Blazer Dáng Rộng';
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Áo Khoác Bomber Da Lộn','ao',1750000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Be","hex":"#D6CBBF"}]','["S","M","L","XL"]','https://placehold.co/800x1000/F2F1EE/171717?text=%C3%81o%20Kho%C3%A1c%20Bomber%20Da%20L%E1%BB%99n','Sản phẩm mẫu CYANSTORE: Áo Khoác Bomber Da Lộn. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Áo Khoác Bomber Da Lộn');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Áo Sơ Mi Oxford Dài Tay','ao',690000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Be","hex":"#D6CBBF"}]','["S","M","L","XL"]','https://placehold.co/800x1000/F2F1EE/171717?text=%C3%81o%20S%C6%A1%20Mi%20Oxford%20D%C3%A0i%20Tay','Sản phẩm mẫu CYANSTORE: Áo Sơ Mi Oxford Dài Tay. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Áo Sơ Mi Oxford Dài Tay');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Áo Len Cổ Lọ Cashmere','ao',1450000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Be","hex":"#D6CBBF"}]','["S","M","L","XL"]','https://placehold.co/800x1000/F2F1EE/171717?text=%C3%81o%20Len%20C%E1%BB%95%20L%E1%BB%8D%20Cashmere','Sản phẩm mẫu CYANSTORE: Áo Len Cổ Lọ Cashmere. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Áo Len Cổ Lọ Cashmere');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Áo Thun Cotton Pima Cổ Tròn','ao',390000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Be","hex":"#D6CBBF"}]','["S","M","L","XL"]','https://placehold.co/800x1000/F2F1EE/171717?text=%C3%81o%20Thun%20Cotton%20Pima%20C%E1%BB%95%20Tr%C3%B2n','Sản phẩm mẫu CYANSTORE: Áo Thun Cotton Pima Cổ Tròn. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Áo Thun Cotton Pima Cổ Tròn');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Áo Hoodie Nỉ Bông Form Rộng','ao',850000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Be","hex":"#D6CBBF"}]','["S","M","L","XL"]','https://placehold.co/800x1000/F2F1EE/171717?text=%C3%81o%20Hoodie%20N%E1%BB%89%20B%C3%B4ng%20Form%20R%E1%BB%99ng','Sản phẩm mẫu CYANSTORE: Áo Hoodie Nỉ Bông Form Rộng. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Áo Hoodie Nỉ Bông Form Rộng');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Áo Khoác Trench Coat Kaki','ao',2690000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Be","hex":"#D6CBBF"}]','["S","M","L","XL"]','https://placehold.co/800x1000/F2F1EE/171717?text=%C3%81o%20Kho%C3%A1c%20Trench%20Coat%20Kaki','Sản phẩm mẫu CYANSTORE: Áo Khoác Trench Coat Kaki. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Áo Khoác Trench Coat Kaki');
UPDATE products SET stock=40, price=950000 WHERE name='Kính Mát Gọng Acetate Tinh Chế';
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Túi Xách Da Mini Khóa Kim Loại','phukien',1890000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Nâu","hex":"#7C4A2D"}]','["S","M","L","XL"]','https://placehold.co/800x1000/F2F1EE/171717?text=T%C3%BAi%20X%C3%A1ch%20Da%20Mini%20Kh%C3%B3a%20Kim%20Lo%E1%BA%A1i','Sản phẩm mẫu CYANSTORE: Túi Xách Da Mini Khóa Kim Loại. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Túi Xách Da Mini Khóa Kim Loại');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Túi Tote Vải Canvas Tối Giản','phukien',450000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Nâu","hex":"#7C4A2D"}]','["S","M","L","XL"]','https://placehold.co/800x1000/F2F1EE/171717?text=T%C3%BAi%20Tote%20V%E1%BA%A3i%20Canvas%20T%E1%BB%91i%20Gi%E1%BA%A3n','Sản phẩm mẫu CYANSTORE: Túi Tote Vải Canvas Tối Giản. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Túi Tote Vải Canvas Tối Giản');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Balo Da Đô Thị Chống Nước','phukien',1590000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Nâu","hex":"#7C4A2D"}]','["S","M","L","XL"]','https://placehold.co/800x1000/F2F1EE/171717?text=Balo%20Da%20%C4%90%C3%B4%20Th%E1%BB%8B%20Ch%E1%BB%91ng%20N%C6%B0%E1%BB%9Bc','Sản phẩm mẫu CYANSTORE: Balo Da Đô Thị Chống Nước. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Balo Da Đô Thị Chống Nước');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Ví Da Gập Đôi Khâu Tay','phukien',690000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Nâu","hex":"#7C4A2D"}]','["S","M","L","XL"]','https://placehold.co/800x1000/F2F1EE/171717?text=V%C3%AD%20Da%20G%E1%BA%ADp%20%C4%90%C3%B4i%20Kh%C3%A2u%20Tay','Sản phẩm mẫu CYANSTORE: Ví Da Gập Đôi Khâu Tay. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Ví Da Gập Đôi Khâu Tay');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Thắt Lưng Da Bò Khóa Bạc','phukien',550000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Nâu","hex":"#7C4A2D"}]','["S","M","L","XL"]','https://placehold.co/800x1000/F2F1EE/171717?text=Th%E1%BA%AFt%20L%C6%B0ng%20Da%20B%C3%B2%20Kh%C3%B3a%20B%E1%BA%A1c','Sản phẩm mẫu CYANSTORE: Thắt Lưng Da Bò Khóa Bạc. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Thắt Lưng Da Bò Khóa Bạc');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Mũ Lưỡi Trai Vải Twill','phukien',320000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Nâu","hex":"#7C4A2D"}]','["S","M","L","XL"]','https://placehold.co/800x1000/F2F1EE/171717?text=M%C5%A9%20L%C6%B0%E1%BB%A1i%20Trai%20V%E1%BA%A3i%20Twill','Sản phẩm mẫu CYANSTORE: Mũ Lưỡi Trai Vải Twill. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Mũ Lưỡi Trai Vải Twill');
UPDATE products SET stock=40, price=4290000 WHERE name='Tai nghe Cyanstore Sound One';
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Tai nghe True Wireless Pro','tech_audio',2890000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Trắng","hex":"#F5F5F4"}]','["Tiêu chuẩn"]','https://placehold.co/800x1000/F2F1EE/171717?text=Tai%20nghe%20True%20Wireless%20Pro','Sản phẩm mẫu CYANSTORE: Tai nghe True Wireless Pro. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Tai nghe True Wireless Pro');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Loa Bluetooth Di Động Mini','tech_audio',1590000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Trắng","hex":"#F5F5F4"}]','["Tiêu chuẩn"]','https://placehold.co/800x1000/F2F1EE/171717?text=Loa%20Bluetooth%20Di%20%C4%90%E1%BB%99ng%20Mini','Sản phẩm mẫu CYANSTORE: Loa Bluetooth Di Động Mini. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Loa Bluetooth Di Động Mini');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Loa Soundbar Rạp Hát Tại Gia','tech_audio',3490000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Trắng","hex":"#F5F5F4"}]','["Tiêu chuẩn"]','https://placehold.co/800x1000/F2F1EE/171717?text=Loa%20Soundbar%20R%E1%BA%A1p%20H%C3%A1t%20T%E1%BA%A1i%20Gia','Sản phẩm mẫu CYANSTORE: Loa Soundbar Rạp Hát Tại Gia. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Loa Soundbar Rạp Hát Tại Gia');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Tai nghe Studio Kiểm Âm','tech_audio',3990000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Trắng","hex":"#F5F5F4"}]','["Tiêu chuẩn"]','https://placehold.co/800x1000/F2F1EE/171717?text=Tai%20nghe%20Studio%20Ki%E1%BB%83m%20%C3%82m','Sản phẩm mẫu CYANSTORE: Tai nghe Studio Kiểm Âm. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Tai nghe Studio Kiểm Âm');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Micro Thu Âm USB Podcast','tech_audio',1750000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Trắng","hex":"#F5F5F4"}]','["Tiêu chuẩn"]','https://placehold.co/800x1000/F2F1EE/171717?text=Micro%20Thu%20%C3%82m%20USB%20Podcast','Sản phẩm mẫu CYANSTORE: Micro Thu Âm USB Podcast. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Micro Thu Âm USB Podcast');
UPDATE products SET stock=40, price=5490000 WHERE name='Đồng hồ Cyanstore Chrono S';
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Vòng Đeo Tay Theo Dõi Sức Khỏe','tech_wearable',1290000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Bạc","hex":"#E7E5E4"}]','["Tiêu chuẩn"]','https://placehold.co/800x1000/F2F1EE/171717?text=V%C3%B2ng%20%C4%90eo%20Tay%20Theo%20D%C3%B5i%20S%E1%BB%A9c%20Kh%E1%BB%8Fe','Sản phẩm mẫu CYANSTORE: Vòng Đeo Tay Theo Dõi Sức Khỏe. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Vòng Đeo Tay Theo Dõi Sức Khỏe');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Đồng Hồ Thể Thao GPS Titan','tech_wearable',6990000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Bạc","hex":"#E7E5E4"}]','["Tiêu chuẩn"]','https://placehold.co/800x1000/F2F1EE/171717?text=%C4%90%E1%BB%93ng%20H%E1%BB%93%20Th%E1%BB%83%20Thao%20GPS%20Titan','Sản phẩm mẫu CYANSTORE: Đồng Hồ Thể Thao GPS Titan. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Đồng Hồ Thể Thao GPS Titan');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Kính Thông Minh AR Nhẹ Nhàng','tech_wearable',7490000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Bạc","hex":"#E7E5E4"}]','["Tiêu chuẩn"]','https://placehold.co/800x1000/F2F1EE/171717?text=K%C3%ADnh%20Th%C3%B4ng%20Minh%20AR%20Nh%E1%BA%B9%20Nh%C3%A0ng','Sản phẩm mẫu CYANSTORE: Kính Thông Minh AR Nhẹ Nhàng. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Kính Thông Minh AR Nhẹ Nhàng');
UPDATE products SET stock=40, price=1890000 WHERE name='Đèn bàn Cyanstore Halo Desk';
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Robot Hút Bụi Lau Nhà AI','tech_home',6490000,NULL,40,'none','[{"name":"Trắng","hex":"#F5F5F4"},{"name":"Đen","hex":"#171717"}]','["Tiêu chuẩn"]','https://placehold.co/800x1000/F2F1EE/171717?text=Robot%20H%C3%BAt%20B%E1%BB%A5i%20Lau%20Nh%C3%A0%20AI','Sản phẩm mẫu CYANSTORE: Robot Hút Bụi Lau Nhà AI. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Robot Hút Bụi Lau Nhà AI');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Máy Lọc Không Khí HEPA','tech_home',3290000,NULL,40,'none','[{"name":"Trắng","hex":"#F5F5F4"},{"name":"Đen","hex":"#171717"}]','["Tiêu chuẩn"]','https://placehold.co/800x1000/F2F1EE/171717?text=M%C3%A1y%20L%E1%BB%8Dc%20Kh%C3%B4ng%20Kh%C3%AD%20HEPA','Sản phẩm mẫu CYANSTORE: Máy Lọc Không Khí HEPA. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Máy Lọc Không Khí HEPA');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Camera An Ninh Xoay 360°','tech_home',890000,NULL,40,'none','[{"name":"Trắng","hex":"#F5F5F4"},{"name":"Đen","hex":"#171717"}]','["Tiêu chuẩn"]','https://placehold.co/800x1000/F2F1EE/171717?text=Camera%20An%20Ninh%20Xoay%20360%C2%B0','Sản phẩm mẫu CYANSTORE: Camera An Ninh Xoay 360°. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Camera An Ninh Xoay 360°');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Ổ Cắm Thông Minh WiFi','tech_home',350000,NULL,40,'none','[{"name":"Trắng","hex":"#F5F5F4"},{"name":"Đen","hex":"#171717"}]','["Tiêu chuẩn"]','https://placehold.co/800x1000/F2F1EE/171717?text=%E1%BB%94%20C%E1%BA%AFm%20Th%C3%B4ng%20Minh%20WiFi','Sản phẩm mẫu CYANSTORE: Ổ Cắm Thông Minh WiFi. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Ổ Cắm Thông Minh WiFi');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Đèn LED Dây Ambient RGB','tech_home',590000,NULL,40,'none','[{"name":"Trắng","hex":"#F5F5F4"},{"name":"Đen","hex":"#171717"}]','["Tiêu chuẩn"]','https://placehold.co/800x1000/F2F1EE/171717?text=%C4%90%C3%A8n%20LED%20D%C3%A2y%20Ambient%20RGB','Sản phẩm mẫu CYANSTORE: Đèn LED Dây Ambient RGB. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Đèn LED Dây Ambient RGB');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Khóa Cửa Vân Tay Smart Lock','tech_home',4590000,NULL,40,'none','[{"name":"Trắng","hex":"#F5F5F4"},{"name":"Đen","hex":"#171717"}]','["Tiêu chuẩn"]','https://placehold.co/800x1000/F2F1EE/171717?text=Kh%C3%B3a%20C%E1%BB%ADa%20V%C3%A2n%20Tay%20Smart%20Lock','Sản phẩm mẫu CYANSTORE: Khóa Cửa Vân Tay Smart Lock. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Khóa Cửa Vân Tay Smart Lock');
UPDATE products SET stock=40, price=3150000 WHERE name='Bàn phím cơ Cyanstore Key 75';
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Chuột Không Dây Công Thái Học','tech_accessories',1490000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Trắng","hex":"#F5F5F4"}]','["Tiêu chuẩn"]','https://placehold.co/800x1000/F2F1EE/171717?text=Chu%E1%BB%99t%20Kh%C3%B4ng%20D%C3%A2y%20C%C3%B4ng%20Th%C3%A1i%20H%E1%BB%8Dc','Sản phẩm mẫu CYANSTORE: Chuột Không Dây Công Thái Học. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Chuột Không Dây Công Thái Học');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Củ Sạc Nhanh GaN 65W','tech_accessories',790000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Trắng","hex":"#F5F5F4"}]','["Tiêu chuẩn"]','https://placehold.co/800x1000/F2F1EE/171717?text=C%E1%BB%A7%20S%E1%BA%A1c%20Nhanh%20GaN%2065W','Sản phẩm mẫu CYANSTORE: Củ Sạc Nhanh GaN 65W. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Củ Sạc Nhanh GaN 65W');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Đế Sạc Không Dây 3-in-1','tech_accessories',1190000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Trắng","hex":"#F5F5F4"}]','["Tiêu chuẩn"]','https://placehold.co/800x1000/F2F1EE/171717?text=%C4%90%E1%BA%BF%20S%E1%BA%A1c%20Kh%C3%B4ng%20D%C3%A2y%203-in-1','Sản phẩm mẫu CYANSTORE: Đế Sạc Không Dây 3-in-1. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Đế Sạc Không Dây 3-in-1');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Pin Sạc Dự Phòng 20.000mAh','tech_accessories',990000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Trắng","hex":"#F5F5F4"}]','["Tiêu chuẩn"]','https://placehold.co/800x1000/F2F1EE/171717?text=Pin%20S%E1%BA%A1c%20D%E1%BB%B1%20Ph%C3%B2ng%2020.000mAh','Sản phẩm mẫu CYANSTORE: Pin Sạc Dự Phòng 20.000mAh. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Pin Sạc Dự Phòng 20.000mAh');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Hub Chuyển Đổi Type-C 8-in-1','tech_accessories',1090000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Trắng","hex":"#F5F5F4"}]','["Tiêu chuẩn"]','https://placehold.co/800x1000/F2F1EE/171717?text=Hub%20Chuy%E1%BB%83n%20%C4%90%E1%BB%95i%20Type-C%208-in-1','Sản phẩm mẫu CYANSTORE: Hub Chuyển Đổi Type-C 8-in-1. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Hub Chuyển Đổi Type-C 8-in-1');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Giá Đỡ Laptop Nhôm Nguyên Khối','tech_accessories',650000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Trắng","hex":"#F5F5F4"}]','["Tiêu chuẩn"]','https://placehold.co/800x1000/F2F1EE/171717?text=Gi%C3%A1%20%C4%90%E1%BB%A1%20Laptop%20Nh%C3%B4m%20Nguy%C3%AAn%20Kh%E1%BB%91i','Sản phẩm mẫu CYANSTORE: Giá Đỡ Laptop Nhôm Nguyên Khối. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Giá Đỡ Laptop Nhôm Nguyên Khối');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Đèn Thanh Treo Màn Hình','tech_accessories',850000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Trắng","hex":"#F5F5F4"}]','["Tiêu chuẩn"]','https://placehold.co/800x1000/F2F1EE/171717?text=%C4%90%C3%A8n%20Thanh%20Treo%20M%C3%A0n%20H%C3%ACnh','Sản phẩm mẫu CYANSTORE: Đèn Thanh Treo Màn Hình. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Đèn Thanh Treo Màn Hình');
COMMIT;
SELECT COUNT(*) AS so_san_pham_trong_danh_sach FROM products WHERE name IN (
'Dép Sandal Quai Chéo Tối Giản',
'Giày Cao Gót Mũi Nhọn Classic',
'Quần Jeans Thô Nguyên Bản',
'Quần Tây Xếp Ly Ống Suông',
'Quần Jogger Kaki Túi Hộp',
'Quần Short Linen Mùa Hè',
'Quần Jeans Xanh Rách Nhẹ',
'Áo Khoác Blazer Dáng Rộng',
'Áo Khoác Bomber Da Lộn',
'Áo Sơ Mi Oxford Dài Tay',
'Áo Len Cổ Lọ Cashmere',
'Áo Thun Cotton Pima Cổ Tròn',
'Áo Hoodie Nỉ Bông Form Rộng',
'Áo Khoác Trench Coat Kaki',
'Kính Mát Gọng Acetate Tinh Chế',
'Túi Xách Da Mini Khóa Kim Loại',
'Túi Tote Vải Canvas Tối Giản',
'Balo Da Đô Thị Chống Nước',
'Ví Da Gập Đôi Khâu Tay',
'Thắt Lưng Da Bò Khóa Bạc',
'Mũ Lưỡi Trai Vải Twill',
'Tai nghe Cyanstore Sound One',
'Tai nghe True Wireless Pro',
'Loa Bluetooth Di Động Mini',
'Loa Soundbar Rạp Hát Tại Gia',
'Tai nghe Studio Kiểm Âm',
'Micro Thu Âm USB Podcast',
'Đồng hồ Cyanstore Chrono S',
'Vòng Đeo Tay Theo Dõi Sức Khỏe',
'Đồng Hồ Thể Thao GPS Titan',
'Kính Thông Minh AR Nhẹ Nhàng',
'Đèn bàn Cyanstore Halo Desk',
'Robot Hút Bụi Lau Nhà AI',
'Máy Lọc Không Khí HEPA',
'Camera An Ninh Xoay 360°',
'Ổ Cắm Thông Minh WiFi',
'Đèn LED Dây Ambient RGB',
'Khóa Cửa Vân Tay Smart Lock',
'Bàn phím cơ Cyanstore Key 75',
'Chuột Không Dây Công Thái Học',
'Củ Sạc Nhanh GaN 65W',
'Đế Sạc Không Dây 3-in-1',
'Pin Sạc Dự Phòng 20.000mAh',
'Hub Chuyển Đổi Type-C 8-in-1',
'Giá Đỡ Laptop Nhôm Nguyên Khối',
'Đèn Thanh Treo Màn Hình');
