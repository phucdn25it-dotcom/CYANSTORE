-- CYANSTORE sample products #51-100, stock set to 40.
-- Run in phpMyAdmin after selecting database phuctech.
SET NAMES utf8mb4;
USE phuctech;
START TRANSACTION;
INSERT INTO categories (code,label,department) VALUES
('ao','Áo','fashion'),('quan','Quần','fashion'),('phukien','Phụ kiện','fashion'),('giaydep','Giày dép','fashion'),('tech_audio','Âm thanh','tech'),('tech_wearable','Thiết bị đeo','tech'),('tech_home','Smart Home','tech'),('tech_accessories','Phụ kiện công nghệ','tech'),('tech_camera','Máy ảnh','tech'),('tech_electronics','Thiết bị điện tử','tech'),('tech_gaming','Gaming','tech') ON DUPLICATE KEY UPDATE label=VALUES(label), department=VALUES(department);
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Giày Ankle Boot Da Đen Cổ Thấp','giaydep',2290000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Trắng","hex":"#FFFFFF"}]','["S","M","L","XL"]','https://images.pexels.com/photos/32498579/pexels-photo-32498579.jpeg?cs=srgb&dl=pexels-pedrofurtadoo-32498579.jpg&fm=jpg','Sản phẩm mẫu CYANSTORE: Giày Ankle Boot Da Đen Cổ Thấp. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Giày Ankle Boot Da Đen Cổ Thấp');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Giày Sneaker Vải Canvas Trắng','giaydep',890000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Trắng","hex":"#FFFFFF"}]','["S","M","L","XL"]','https://images.pexels.com/photos/20216689/pexels-photo-20216689/free-photo-of-sneakers-in-close-up.jpeg?cs=tinysrgb&dpr=1&w=500','Sản phẩm mẫu CYANSTORE: Giày Sneaker Vải Canvas Trắng. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Giày Sneaker Vải Canvas Trắng');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Túi Đeo Chéo Da Bò Vintage','phukien',1450000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Nâu","hex":"#7C4A2D"}]','["S","M","L","XL"]','https://images.pexels.com/photos/167703/pexels-photo-167703.jpeg?auto=compress&w=1260&h=750&dpr=1','Sản phẩm mẫu CYANSTORE: Túi Đeo Chéo Da Bò Vintage. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Túi Đeo Chéo Da Bò Vintage');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Áo Khoác Dạ Dài Màu Be','ao',2890000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Be","hex":"#D6CBBF"}]','["S","M","L","XL"]','https://images.pexels.com/photos/19169185/pexels-photo-19169185/free-photo-of-model-in-a-wool-and-cashmere-beige-coat-standing-on-the-platform-of-a-railway-station.jpeg?auto=compress&w=1260&h=750&dpr=1','Sản phẩm mẫu CYANSTORE: Áo Khoác Dạ Dài Màu Be. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Áo Khoác Dạ Dài Màu Be');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Áo Thun Basic Cotton Đen','ao',350000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Be","hex":"#D6CBBF"}]','["S","M","L","XL"]','https://images.pexels.com/photos/8532616/pexels-photo-8532616.jpeg?cs=tinysrgb&dpr=1&w=500','Sản phẩm mẫu CYANSTORE: Áo Thun Basic Cotton Đen. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Áo Thun Basic Cotton Đen');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Áo Khoác Jean Denim Cổ Điển','ao',1250000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Be","hex":"#D6CBBF"}]','["S","M","L","XL"]','https://images.pexels.com/photos/8412342/pexels-photo-8412342.jpeg?auto=compress&w=1260&h=750&dpr=1','Sản phẩm mẫu CYANSTORE: Áo Khoác Jean Denim Cổ Điển. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Áo Khoác Jean Denim Cổ Điển');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Khăn Choàng Lụa Họa Tiết','phukien',490000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Nâu","hex":"#7C4A2D"}]','["S","M","L","XL"]','https://images.pexels.com/photos/27056141/pexels-photo-27056141.jpeg?cs=srgb&dl=pexels-jsantiagoph-27056141.jpg&fm=jpg','Sản phẩm mẫu CYANSTORE: Khăn Choàng Lụa Họa Tiết. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Khăn Choàng Lụa Họa Tiết');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Đồng Hồ Dây Da Tối Giản','phukien',2490000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Nâu","hex":"#7C4A2D"}]','["S","M","L","XL"]','https://images.pexels.com/photos/9381652/pexels-photo-9381652.jpeg?auto=compress&w=1260&h=750&dpr=1','Sản phẩm mẫu CYANSTORE: Đồng Hồ Dây Da Tối Giản. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Đồng Hồ Dây Da Tối Giản');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Khuyên Tai Tròn Mạ Vàng 18K','phukien',590000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Nâu","hex":"#7C4A2D"}]','["S","M","L","XL"]','https://images.pexels.com/photos/12194348/pexels-photo-12194348.jpeg','Sản phẩm mẫu CYANSTORE: Khuyên Tai Tròn Mạ Vàng 18K. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Khuyên Tai Tròn Mạ Vàng 18K');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Dây Chuyền Bạc Mặt La Bàn','phukien',750000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Nâu","hex":"#7C4A2D"}]','["S","M","L","XL"]','https://images.pexels.com/photos/39326363/pexels-photo-39326363.jpeg?cs=srgb&dl=pexels-mysh-39326363.jpg&fm=jpg','Sản phẩm mẫu CYANSTORE: Dây Chuyền Bạc Mặt La Bàn. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Dây Chuyền Bạc Mặt La Bàn');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Áo Khoác Cardigan Len Be','ao',890000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Be","hex":"#D6CBBF"}]','["S","M","L","XL"]','https://images.pexels.com/photos/20769576/pexels-photo-20769576/free-photo-of-sweater-on-a-grass.png?cs=tinysrgb&dpr=1&w=500','Sản phẩm mẫu CYANSTORE: Áo Khoác Cardigan Len Be. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Áo Khoác Cardigan Len Be');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Áo Sơ Mi Kẻ Sọc Xanh Trắng','ao',650000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Be","hex":"#D6CBBF"}]','["S","M","L","XL"]','https://images.pexels.com/photos/3876574/pexels-photo-3876574.jpeg','Sản phẩm mẫu CYANSTORE: Áo Sơ Mi Kẻ Sọc Xanh Trắng. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Áo Sơ Mi Kẻ Sọc Xanh Trắng');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Chân Váy Midi Xếp Ly Đen','quan',790000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Xanh đậm","hex":"#1E293B"}]','["S","M","L","XL"]','https://images.pexels.com/photos/15206532/pexels-photo-15206532/free-photo-of-woman-in-long-skirt-walking-on-park-alley.jpeg','Sản phẩm mẫu CYANSTORE: Chân Váy Midi Xếp Ly Đen. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Chân Váy Midi Xếp Ly Đen');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Quần Jeans Ống Rộng Xanh Đậm','quan',1050000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Xanh đậm","hex":"#1E293B"}]','["S","M","L","XL"]','https://images.pexels.com/photos/27690143/pexels-photo-27690143/free-photo-of-philine-roepstorff.jpeg?cs=tinysrgb&dpr=1&w=500','Sản phẩm mẫu CYANSTORE: Quần Jeans Ống Rộng Xanh Đậm. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Quần Jeans Ống Rộng Xanh Đậm');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Áo Sơ Mi Vải Linen Trắng','ao',720000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Be","hex":"#D6CBBF"}]','["S","M","L","XL"]','https://images.pexels.com/photos/22441297/pexels-photo-22441297.jpeg?cs=srgb&dl=pexels-dayong-tien-681073045-22441297.jpg&fm=jpg','Sản phẩm mẫu CYANSTORE: Áo Sơ Mi Vải Linen Trắng. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Áo Sơ Mi Vải Linen Trắng');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Áo Blazer Công Sở Đen','ao',1850000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Be","hex":"#D6CBBF"}]','["S","M","L","XL"]','https://images.pexels.com/photos/12400329/pexels-photo-12400329.jpeg','Sản phẩm mẫu CYANSTORE: Áo Blazer Công Sở Đen. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Áo Blazer Công Sở Đen');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Ví Đựng Thẻ Da Bò Nhỏ Gọn','phukien',390000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Nâu","hex":"#7C4A2D"}]','["S","M","L","XL"]','https://images.pexels.com/photos/37326710/pexels-photo-37326710/free-photo-of-minimalist-orange-leather-cardholders-on-display.jpeg?cs=tinysrgb&dpr=1&w=500','Sản phẩm mẫu CYANSTORE: Ví Đựng Thẻ Da Bò Nhỏ Gọn. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Ví Đựng Thẻ Da Bò Nhỏ Gọn');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Túi Trống Du Lịch Vải Canvas','phukien',1390000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Nâu","hex":"#7C4A2D"}]','["S","M","L","XL"]','https://images.pexels.com/photos/6773813/pexels-photo-6773813.jpeg?cs=srgb&dl=pexels-rachel-claire-6773813.jpg&fm=jpg','Sản phẩm mẫu CYANSTORE: Túi Trống Du Lịch Vải Canvas. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Túi Trống Du Lịch Vải Canvas');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Mũ Bucket Vải Dù Tối Giản','phukien',290000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Nâu","hex":"#7C4A2D"}]','["S","M","L","XL"]','https://images.pexels.com/photos/9775434/pexels-photo-9775434.jpeg?auto=compress&w=1260&h=750&dpr=1','Sản phẩm mẫu CYANSTORE: Mũ Bucket Vải Dù Tối Giản. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Mũ Bucket Vải Dù Tối Giản');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Mũ Len Beanie Giữ Ấm','phukien',250000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Nâu","hex":"#7C4A2D"}]','["S","M","L","XL"]','https://images.pexels.com/photos/33258846/pexels-photo-33258846/free-photo-of-fashionable-knit-beanies-display-in-minimalist-style.jpeg','Sản phẩm mẫu CYANSTORE: Mũ Len Beanie Giữ Ấm. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Mũ Len Beanie Giữ Ấm');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Máy Ảnh Chụp Lấy Liền Polaroid','tech_camera',2990000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Bạc","hex":"#E7E5E4"}]','["Tiêu chuẩn"]','https://images.pexels.com/photos/2983401/pexels-photo-2983401.jpeg','Sản phẩm mẫu CYANSTORE: Máy Ảnh Chụp Lấy Liền Polaroid. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Máy Ảnh Chụp Lấy Liền Polaroid');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Ống Kính Máy Ảnh Mirrorless','tech_camera',8490000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Bạc","hex":"#E7E5E4"}]','["Tiêu chuẩn"]','https://images.pexels.com/photos/11904557/pexels-photo-11904557.jpeg','Sản phẩm mẫu CYANSTORE: Ống Kính Máy Ảnh Mirrorless. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Ống Kính Máy Ảnh Mirrorless');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Chân Máy Ảnh Tripod Nhôm','tech_camera',1150000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Bạc","hex":"#E7E5E4"}]','["Tiêu chuẩn"]','https://images.pexels.com/photos/19604986/pexels-photo-19604986.jpeg?cs=srgb&dl=pexels-amar-19604986.jpg&fm=jpg','Sản phẩm mẫu CYANSTORE: Chân Máy Ảnh Tripod Nhôm. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Chân Máy Ảnh Tripod Nhôm');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Bút Cảm Ứng Cho Máy Tính Bảng','tech_accessories',1690000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Trắng","hex":"#F5F5F4"}]','["Tiêu chuẩn"]','https://images.pexels.com/photos/28490941/pexels-photo-28490941.jpeg?cs=srgb&dl=pexels-regeci-28490941.jpg&fm=jpg','Sản phẩm mẫu CYANSTORE: Bút Cảm Ứng Cho Máy Tính Bảng. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Bút Cảm Ứng Cho Máy Tính Bảng');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Máy Đọc Sách E-Reader 7 Inch','tech_electronics',3790000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Trắng","hex":"#F5F5F4"}]','["Tiêu chuẩn"]','https://images.pexels.com/photos/31145644/pexels-photo-31145644.jpeg?cs=srgb&dl=pexels-leticia-alvares-1805702-31145644.jpg&fm=jpg','Sản phẩm mẫu CYANSTORE: Máy Đọc Sách E-Reader 7 Inch. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Máy Đọc Sách E-Reader 7 Inch');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Túi Chống Sốc Laptop Da Bò','tech_accessories',890000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Trắng","hex":"#F5F5F4"}]','["Tiêu chuẩn"]','https://images.pexels.com/photos/12442668/pexels-photo-12442668.jpeg','Sản phẩm mẫu CYANSTORE: Túi Chống Sốc Laptop Da Bò. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Túi Chống Sốc Laptop Da Bò');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Ổ Cứng Di Động SSD 1TB','tech_accessories',2490000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Trắng","hex":"#F5F5F4"}]','["Tiêu chuẩn"]','https://images.pexels.com/photos/40097767/pexels-photo-40097767.jpeg?cs=srgb&dl=pexels-jakubzerdzicki-40097767.jpg&fm=jpg','Sản phẩm mẫu CYANSTORE: Ổ Cứng Di Động SSD 1TB. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Ổ Cứng Di Động SSD 1TB');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'USB Tốc Độ Cao 128GB Kim Loại','tech_accessories',450000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Trắng","hex":"#F5F5F4"}]','["Tiêu chuẩn"]','https://images.pexels.com/photos/18641665/pexels-photo-18641665.png?cs=srgb&dl=pexels-ruben-boekeloo-521336009-18641665.jpg&fm=jpg','Sản phẩm mẫu CYANSTORE: USB Tốc Độ Cao 128GB Kim Loại. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='USB Tốc Độ Cao 128GB Kim Loại');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Webcam Gắn Màn Hình Full HD','tech_accessories',1290000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Trắng","hex":"#F5F5F4"}]','["Tiêu chuẩn"]','https://images.pexels.com/photos/17112932/pexels-photo-17112932/free-photo-of-camera-on-monitor-screen.jpeg','Sản phẩm mẫu CYANSTORE: Webcam Gắn Màn Hình Full HD. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Webcam Gắn Màn Hình Full HD');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Tay Cầm Chơi Game Không Dây','tech_gaming',1490000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"RGB","hex":"#8B5CF6"}]','["Tiêu chuẩn"]','https://images.pexels.com/photos/14205160/pexels-photo-14205160.jpeg?auto=compress&w=1260&h=750&dpr=1','Sản phẩm mẫu CYANSTORE: Tay Cầm Chơi Game Không Dây. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Tay Cầm Chơi Game Không Dây');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Máy Pha Cà Phê Tự Động','tech_home',5990000,NULL,40,'none','[{"name":"Trắng","hex":"#F5F5F4"},{"name":"Đen","hex":"#171717"}]','["Tiêu chuẩn"]','https://images.pexels.com/photos/30691854/pexels-photo-30691854.jpeg?cs=srgb&dl=pexels-liluna-1025458644-30691854.jpg&fm=jpg','Sản phẩm mẫu CYANSTORE: Máy Pha Cà Phê Tự Động. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Máy Pha Cà Phê Tự Động');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Ấm Đun Nước Siêu Tốc Tối Giản','tech_home',950000,NULL,40,'none','[{"name":"Trắng","hex":"#F5F5F4"},{"name":"Đen","hex":"#171717"}]','["Tiêu chuẩn"]','https://images.pexels.com/photos/1921673/pexels-photo-1921673.jpeg','Sản phẩm mẫu CYANSTORE: Ấm Đun Nước Siêu Tốc Tối Giản. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Ấm Đun Nước Siêu Tốc Tối Giản');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Máy Nướng Bánh Mì Hiện Đại','tech_home',1190000,NULL,40,'none','[{"name":"Trắng","hex":"#F5F5F4"},{"name":"Đen","hex":"#171717"}]','["Tiêu chuẩn"]','https://images.pexels.com/photos/11826919/pexels-photo-11826919.jpeg','Sản phẩm mẫu CYANSTORE: Máy Nướng Bánh Mì Hiện Đại. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Máy Nướng Bánh Mì Hiện Đại');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Đồng Hồ Để Bàn LED Kỹ Thuật Số','tech_home',490000,NULL,40,'none','[{"name":"Trắng","hex":"#F5F5F4"},{"name":"Đen","hex":"#171717"}]','["Tiêu chuẩn"]','https://images.pexels.com/photos/2046808/pexels-photo-2046808.jpeg?auto=compress&cs=tinysrgb&h=627&fit=crop&w=1200','Sản phẩm mẫu CYANSTORE: Đồng Hồ Để Bàn LED Kỹ Thuật Số. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Đồng Hồ Để Bàn LED Kỹ Thuật Số');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Máy Tạo Độ Ẩm Phun Sương','tech_home',790000,NULL,40,'none','[{"name":"Trắng","hex":"#F5F5F4"},{"name":"Đen","hex":"#171717"}]','["Tiêu chuẩn"]','https://images.pexels.com/photos/7408623/pexels-photo-7408623.jpeg?cs=tinysrgb&dpr=1&w=500','Sản phẩm mẫu CYANSTORE: Máy Tạo Độ Ẩm Phun Sương. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Máy Tạo Độ Ẩm Phun Sương');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Máy Xông Tinh Dầu Vân Gỗ','tech_home',650000,NULL,40,'none','[{"name":"Trắng","hex":"#F5F5F4"},{"name":"Đen","hex":"#171717"}]','["Tiêu chuẩn"]','https://images.pexels.com/photos/6914612/pexels-photo-6914612.jpeg','Sản phẩm mẫu CYANSTORE: Máy Xông Tinh Dầu Vân Gỗ. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Máy Xông Tinh Dầu Vân Gỗ');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Máy Hút Bụi Cầm Tay Không Dây','tech_home',3290000,NULL,40,'none','[{"name":"Trắng","hex":"#F5F5F4"},{"name":"Đen","hex":"#171717"}]','["Tiêu chuẩn"]','https://images.pexels.com/photos/7641557/pexels-photo-7641557.jpeg?cs=srgb&dl=pexels-mart-production-7641557.jpg&fm=jpg','Sản phẩm mẫu CYANSTORE: Máy Hút Bụi Cầm Tay Không Dây. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Máy Hút Bụi Cầm Tay Không Dây');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Bộ Điều Nhiệt Thông Minh Treo Tường','tech_home',2890000,NULL,40,'none','[{"name":"Trắng","hex":"#F5F5F4"},{"name":"Đen","hex":"#171717"}]','["Tiêu chuẩn"]','https://images.pexels.com/photos/36818203/pexels-photo-36818203/free-photo-of-modern-smart-thermostat-with-user-interface.jpeg','Sản phẩm mẫu CYANSTORE: Bộ Điều Nhiệt Thông Minh Treo Tường. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Bộ Điều Nhiệt Thông Minh Treo Tường');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Kính Thực Tế Ảo VR Headset','tech_gaming',8990000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"RGB","hex":"#8B5CF6"}]','["Tiêu chuẩn"]','https://images.pexels.com/photos/8728562/pexels-photo-8728562.jpeg','Sản phẩm mẫu CYANSTORE: Kính Thực Tế Ảo VR Headset. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Kính Thực Tế Ảo VR Headset');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Flycam Drone Quay 4K Mini','tech_camera',9490000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Bạc","hex":"#E7E5E4"}]','["Tiêu chuẩn"]','https://images.pexels.com/photos/1034812/pexels-photo-1034812.jpeg?auto=compress&w=1260&h=750&dpr=1','Sản phẩm mẫu CYANSTORE: Flycam Drone Quay 4K Mini. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Flycam Drone Quay 4K Mini');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Micro Cài Áo Không Dây Dual','tech_audio',1950000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Bạc","hex":"#E7E5E4"}]','["Tiêu chuẩn"]','https://images.pexels.com/photos/34709171/pexels-photo-34709171/free-photo-of-wireless-lavalier-microphone-set-on-desk.jpeg?cs=tinysrgb&dpr=1&w=500','Sản phẩm mẫu CYANSTORE: Micro Cài Áo Không Dây Dual. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Micro Cài Áo Không Dây Dual');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Loa Kiểm Âm Studio Để Bàn','tech_audio',4890000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Bạc","hex":"#E7E5E4"}]','["Tiêu chuẩn"]','https://images.pexels.com/photos/11044640/pexels-photo-11044640.jpeg?cs=tinysrgb&dpr=1&w=500','Sản phẩm mẫu CYANSTORE: Loa Kiểm Âm Studio Để Bàn. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Loa Kiểm Âm Studio Để Bàn');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Đầu Đĩa Than Vinyl Cổ Điển','tech_audio',5290000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Bạc","hex":"#E7E5E4"}]','["Tiêu chuẩn"]','https://images.pexels.com/photos/3916058/pexels-photo-3916058.jpeg','Sản phẩm mẫu CYANSTORE: Đầu Đĩa Than Vinyl Cổ Điển. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Đầu Đĩa Than Vinyl Cổ Điển');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Loa Bluetooth Đài Radio Retro','tech_audio',1650000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Bạc","hex":"#E7E5E4"}]','["Tiêu chuẩn"]','https://images.pexels.com/photos/6368944/pexels-photo-6368944.jpeg','Sản phẩm mẫu CYANSTORE: Loa Bluetooth Đài Radio Retro. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Loa Bluetooth Đài Radio Retro');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Tai Nghe Gaming Chụp Tai RGB','tech_gaming',1390000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"RGB","hex":"#8B5CF6"}]','["Tiêu chuẩn"]','https://images.pexels.com/photos/10670819/pexels-photo-10670819.jpeg','Sản phẩm mẫu CYANSTORE: Tai Nghe Gaming Chụp Tai RGB. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Tai Nghe Gaming Chụp Tai RGB');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Lót Chuột Gaming LED RGB','tech_gaming',450000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"RGB","hex":"#8B5CF6"}]','["Tiêu chuẩn"]','https://images.pexels.com/photos/31018745/pexels-photo-31018745/free-photo-of-modern-gaming-desk-setup-with-rgb-lighting.jpeg?cs=tinysrgb&dpr=1&w=500','Sản phẩm mẫu CYANSTORE: Lót Chuột Gaming LED RGB. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Lót Chuột Gaming LED RGB');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Bộ Keycap Bàn Phím Cơ Custom','tech_accessories',750000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Trắng","hex":"#F5F5F4"}]','["Tiêu chuẩn"]','https://images.pexels.com/photos/34204696/pexels-photo-34204696.jpeg?cs=srgb&dl=pexels-fox-58267-34204696.jpg&fm=jpg','Sản phẩm mẫu CYANSTORE: Bộ Keycap Bàn Phím Cơ Custom. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Bộ Keycap Bàn Phím Cơ Custom');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Cáp Sạc Nhanh Type-C Bọc Dù','tech_accessories',290000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Trắng","hex":"#F5F5F4"}]','["Tiêu chuẩn"]','https://images.pexels.com/photos/3921633/pexels-photo-3921633.jpeg?cs=srgb&dl=pexels-readymade-3921633.jpg&fm=jpg','Sản phẩm mẫu CYANSTORE: Cáp Sạc Nhanh Type-C Bọc Dù. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Cáp Sạc Nhanh Type-C Bọc Dù');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Tay Cầm Chống Rung Gimbal Điện Thoại','tech_camera',2190000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Bạc","hex":"#E7E5E4"}]','["Tiêu chuẩn"]','https://images.pexels.com/photos/10421294/pexels-photo-10421294.jpeg','Sản phẩm mẫu CYANSTORE: Tay Cầm Chống Rung Gimbal Điện Thoại. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Tay Cầm Chống Rung Gimbal Điện Thoại');
INSERT INTO products (name,category,price,originalPrice,stock,badge,colors,sizes,image,description,specs)
SELECT 'Đèn Ring Light Livestream Kèm Chân','tech_camera',690000,NULL,40,'none','[{"name":"Đen","hex":"#171717"},{"name":"Bạc","hex":"#E7E5E4"}]','["Tiêu chuẩn"]','https://images.pexels.com/photos/4123848/pexels-photo-4123848.jpeg?cs=srgb&dl=pexels-cottonbro-4123848.jpg&fm=jpg','Sản phẩm mẫu CYANSTORE: Đèn Ring Light Livestream Kèm Chân. Thiết kế tinh giản, phù hợp sử dụng hằng ngày.','[]'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Đèn Ring Light Livestream Kèm Chân');
COMMIT;

-- Number of requested products now present in catalog.
SELECT COUNT(*) AS so_san_pham_da_co FROM products WHERE name IN (
'Giày Ankle Boot Da Đen Cổ Thấp','Giày Sneaker Vải Canvas Trắng','Túi Đeo Chéo Da Bò Vintage','Áo Khoác Dạ Dài Màu Be','Áo Thun Basic Cotton Đen','Áo Khoác Jean Denim Cổ Điển','Khăn Choàng Lụa Họa Tiết','Đồng Hồ Dây Da Tối Giản','Khuyên Tai Tròn Mạ Vàng 18K','Dây Chuyền Bạc Mặt La Bàn','Áo Khoác Cardigan Len Be','Áo Sơ Mi Kẻ Sọc Xanh Trắng','Chân Váy Midi Xếp Ly Đen','Quần Jeans Ống Rộng Xanh Đậm','Áo Sơ Mi Vải Linen Trắng','Áo Blazer Công Sở Đen','Ví Đựng Thẻ Da Bò Nhỏ Gọn','Túi Trống Du Lịch Vải Canvas','Mũ Bucket Vải Dù Tối Giản','Mũ Len Beanie Giữ Ấm','Máy Ảnh Chụp Lấy Liền Polaroid','Ống Kính Máy Ảnh Mirrorless','Chân Máy Ảnh Tripod Nhôm','Bút Cảm Ứng Cho Máy Tính Bảng','Máy Đọc Sách E-Reader 7 Inch','Túi Chống Sốc Laptop Da Bò','Ổ Cứng Di Động SSD 1TB','USB Tốc Độ Cao 128GB Kim Loại','Webcam Gắn Màn Hình Full HD','Tay Cầm Chơi Game Không Dây','Máy Pha Cà Phê Tự Động','Ấm Đun Nước Siêu Tốc Tối Giản','Máy Nướng Bánh Mì Hiện Đại','Đồng Hồ Để Bàn LED Kỹ Thuật Số','Máy Tạo Độ Ẩm Phun Sương','Máy Xông Tinh Dầu Vân Gỗ','Máy Hút Bụi Cầm Tay Không Dây','Bộ Điều Nhiệt Thông Minh Treo Tường','Kính Thực Tế Ảo VR Headset','Flycam Drone Quay 4K Mini','Micro Cài Áo Không Dây Dual','Loa Kiểm Âm Studio Để Bàn','Đầu Đĩa Than Vinyl Cổ Điển','Loa Bluetooth Đài Radio Retro','Tai Nghe Gaming Chụp Tai RGB','Lót Chuột Gaming LED RGB','Bộ Keycap Bàn Phím Cơ Custom','Cáp Sạc Nhanh Type-C Bọc Dù','Tay Cầm Chống Rung Gimbal Điện Thoại','Đèn Ring Light Livestream Kèm Chân');
