-- Update product image URLs from supplied list.
-- Item #45 has no direct URL and is intentionally unchanged.
SET NAMES utf8mb4;
USE phuctech;
START TRANSACTION;
UPDATE products SET image='https://images.pexels.com/photos/38321616/pexels-photo-38321616.jpeg?cs=srgb&dl=pexels-christopher-welsch-leveroni-2150186467-38321616.jpg&fm=jpg' WHERE name='Kính Mát Gọng Acetate Tinh Chế';
UPDATE products SET image='https://images.pexels.com/photos/27174544/pexels-photo-27174544/free-photo-of-woman-holding-a-red-purse.jpeg' WHERE name='Túi Xách Da Mini Khóa Kim Loại';
UPDATE products SET image='https://images.pexels.com/photos/35685400/pexels-photo-35685400/free-photo-of-minimalist-canvas-and-leather-tote-bag-in-natural-light.jpeg?cs=tinysrgb&dpr=1&w=500' WHERE name='Túi Tote Vải Canvas Tối Giản';
UPDATE products SET image='https://images.pexels.com/photos/3731256/pexels-photo-3731256.jpeg?auto=compress&w=1260&h=750&dpr=1' WHERE name='Balo Da Đô Thị Chống Nước';
UPDATE products SET image='https://images.pexels.com/photos/37326652/pexels-photo-37326652.jpeg?cs=srgb&dl=pexels-ekrulila-37326652.jpg&fm=jpg' WHERE name='Ví Da Gập Đôi Khâu Tay';
UPDATE products SET image='https://images.pexels.com/photos/31959215/pexels-photo-31959215.jpeg?cs=srgb&dl=pexels-shivam-31959215.jpg&fm=jpg' WHERE name='Thắt Lưng Da Bò Khóa Bạc';
UPDATE products SET image='https://images.pexels.com/photos/37524488/pexels-photo-37524488/free-photo-of-minimalist-orange-cap-on-artistic-hook.jpeg' WHERE name='Mũ Lưỡi Trai Vải Twill';
UPDATE products SET image='https://images.pexels.com/photos/41581086/pexels-photo-41581086/free-photo-of-black-wireless-headphones-on-yellow-background.jpeg?cs=tinysrgb&dpr=1&w=500' WHERE name='Tai nghe Cyanstore Sound One';
UPDATE products SET image='https://images.pexels.com/photos/35599937/pexels-photo-35599937.jpeg?cs=srgb&dl=pexels-ivett-35599937.jpg&fm=jpg' WHERE name='Tai nghe True Wireless Pro';
UPDATE products SET image='https://images.pexels.com/photos/4917455/pexels-photo-4917455.jpeg?h=1000&w=1500&fit=crop' WHERE name='Loa Bluetooth Di Động Mini';
UPDATE products SET image='https://images.pexels.com/photos/38639942/pexels-photo-38639942/free-photo-of-minimalist-white-loudspeaker-on-shelf.jpeg?auto=compress&w=1260&h=750&dpr=1' WHERE name='Loa Soundbar Rạp Hát Tại Gia';
UPDATE products SET image='https://images.pexels.com/photos/7241444/pexels-photo-7241444.jpeg' WHERE name='Tai nghe Studio Kiểm Âm';
UPDATE products SET image='https://images.pexels.com/photos/9870699/pexels-photo-9870699.png?cs=srgb&dl=pexels-tstudio-34805588-9870699.jpg&fm=jpg' WHERE name='Micro Thu Âm USB Podcast';
UPDATE products SET image='https://images.pexels.com/photos/31406903/pexels-photo-31406903/free-photo-of-minimalist-white-smartwatch-on-display.jpeg?cs=tinysrgb&dpr=1&w=500' WHERE name='Đồng hồ Cyanstore Chrono S';
UPDATE products SET image='https://images.pexels.com/photos/374673/pexels-photo-374673.jpeg?auto=compress&cs=tinysrgb&h=627&fit=crop&w=1200' WHERE name='Vòng Đeo Tay Theo Dõi Sức Khỏe';
UPDATE products SET image='https://images.pexels.com/photos/29566303/pexels-photo-29566303/free-photo-of-rugged-outdoor-sports-watch-on-rock-surface.png?cs=tinysrgb&dpr=1&w=500' WHERE name='Đồng Hồ Thể Thao GPS Titan';
UPDATE products SET image='https://images.pexels.com/photos/35597800/pexels-photo-35597800/free-photo-of-minimalist-image-of-round-frame-glasses-on-table.jpeg' WHERE name='Kính Thông Minh AR Nhẹ Nhàng';
UPDATE products SET image='https://images.pexels.com/photos/7439766/pexels-photo-7439766.jpeg' WHERE name='Đèn bàn Cyanstore Halo Desk';
UPDATE products SET image='https://images.pexels.com/photos/35147242/pexels-photo-35147242.jpeg?cs=srgb&dl=pexels-zeleboba-35147242.jpg&fm=jpg' WHERE name='Robot Hút Bụi Lau Nhà AI';
UPDATE products SET image='https://images.pexels.com/photos/2123430/pexels-photo-2123430.jpeg?cs=tinysrgb&dpr=1&w=500' WHERE name='Máy Lọc Không Khí HEPA';
UPDATE products SET image='https://images.pexels.com/photos/24503710/pexels-photo-24503710/free-photo-of-smart-home-security-system.jpeg' WHERE name='Camera An Ninh Xoay 360°';
UPDATE products SET image='https://images.pexels.com/photos/10567240/pexels-photo-10567240.jpeg' WHERE name='Ổ Cắm Thông Minh WiFi';
UPDATE products SET image='https://images.pexels.com/photos/30469973/pexels-photo-30469973/free-photo-of-modern-gaming-desk-setup-with-rgb-lighting.jpeg' WHERE name='Đèn LED Dây Ambient RGB';
UPDATE products SET image='https://images.pexels.com/photos/6689288/pexels-photo-6689288.jpeg?h=1000&w=1500&fit=crop' WHERE name='Khóa Cửa Vân Tay Smart Lock';
UPDATE products SET image='https://images.pexels.com/photos/35471658/pexels-photo-35471658/free-photo-of-colorful-mechanical-keyboard-on-desk.jpeg' WHERE name='Bàn phím cơ Cyanstore Key 75';
UPDATE products SET image='https://images.pexels.com/photos/7184218/pexels-photo-7184218.jpeg?cs=srgb&dl=pexels-vitoriasantos-7184218.jpg&fm=jpg' WHERE name='Chuột Không Dây Công Thái Học';
UPDATE products SET image='https://images.pexels.com/photos/33072751/pexels-photo-33072751.jpeg?cs=srgb&dl=pexels-zion-33072751.jpg&fm=jpg' WHERE name='Đế Sạc Không Dây 3-in-1';
UPDATE products SET image='https://images.pexels.com/photos/38648941/pexels-photo-38648941/free-photo-of-portable-power-bank-on-minimalist-tech-desk.jpeg' WHERE name='Pin Sạc Dự Phòng 20.000mAh';
UPDATE products SET image='https://images.pexels.com/photos/4195406/pexels-photo-4195406.jpeg?cs=srgb&dl=pexels-karola-g-4195406.jpg&fm=jpg' WHERE name='Hub Chuyển Đổi Type-C 8-in-1';
UPDATE products SET image='https://images.pexels.com/photos/4792717/pexels-photo-4792717.jpeg?cs=srgb&dl=pexels-anete-lusina-4792717.jpg&fm=jpg' WHERE name='Giá Đỡ Laptop Nhôm Nguyên Khối';
UPDATE products SET image='https://images.pexels.com/photos/13620268/pexels-photo-13620268.jpeg?auto=compress&w=1260&h=750&dpr=1' WHERE name='Đèn Thanh Treo Màn Hình';
COMMIT;

-- Verify matched products.
SELECT name, image FROM products WHERE name IN (
'Kính Mát Gọng Acetate Tinh Chế','Túi Xách Da Mini Khóa Kim Loại','Túi Tote Vải Canvas Tối Giản','Balo Da Đô Thị Chống Nước','Ví Da Gập Đôi Khâu Tay','Thắt Lưng Da Bò Khóa Bạc','Mũ Lưỡi Trai Vải Twill','Tai nghe Cyanstore Sound One','Tai nghe True Wireless Pro','Loa Bluetooth Di Động Mini','Loa Soundbar Rạp Hát Tại Gia','Tai nghe Studio Kiểm Âm','Micro Thu Âm USB Podcast','Đồng hồ Cyanstore Chrono S','Vòng Đeo Tay Theo Dõi Sức Khỏe','Đồng Hồ Thể Thao GPS Titan','Kính Thông Minh AR Nhẹ Nhàng','Đèn bàn Cyanstore Halo Desk','Robot Hút Bụi Lau Nhà AI','Máy Lọc Không Khí HEPA','Camera An Ninh Xoay 360°','Ổ Cắm Thông Minh WiFi','Đèn LED Dây Ambient RGB','Khóa Cửa Vân Tay Smart Lock','Bàn phím cơ Cyanstore Key 75','Chuột Không Dây Công Thái Học','Đế Sạc Không Dây 3-in-1','Pin Sạc Dự Phòng 20.000mAh','Hub Chuyển Đổi Type-C 8-in-1','Giá Đỡ Laptop Nhôm Nguyên Khối','Đèn Thanh Treo Màn Hình');
