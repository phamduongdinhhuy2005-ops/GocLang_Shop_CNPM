CREATE DATABASE IF NOT EXISTS goclang_shop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE goclang_shop;

DROP TABLE IF EXISTS order_details;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS subscribers;
DROP TABLE IF EXISTS password_resets;
DROP TABLE IF EXISTS toppings;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  phone VARCHAR(20) NULL,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('admin','user') NOT NULL DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL
);

CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  description TEXT NULL,
  price DECIMAL(18,2) NOT NULL,
  image_url VARCHAR(2048) NULL,
  main_image_2_url VARCHAR(2048) NULL,
  sub_image_url VARCHAR(2048) NULL,
  category_id INT NOT NULL,
  stock_quantity INT NOT NULL DEFAULT 20,
  is_on_sale TINYINT(1) NOT NULL DEFAULT 0,
  discount_percent DECIMAL(5,2) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_products_categories FOREIGN KEY (category_id) REFERENCES categories(id)
);

CREATE TABLE toppings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NOT NULL,
  name VARCHAR(100) NOT NULL,
  price DECIMAL(18,2) NOT NULL DEFAULT 0,
  sort_order INT NOT NULL DEFAULT 0,
  active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_toppings_categories FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  guest_name VARCHAR(100) NULL,
  guest_email VARCHAR(255) NULL,
  guest_phone VARCHAR(20) NULL,
  order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  status ENUM('Pending','Confirmed','Processing','Ready','Completed','Cancelled') NOT NULL DEFAULT 'Pending',
  total_amount DECIMAL(18,2) NOT NULL,
  note TEXT NULL,
  shipping_address VARCHAR(255) NULL,
  payment_method VARCHAR(50) NOT NULL DEFAULT 'COD',
  CONSTRAINT fk_orders_users FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE order_details (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  quantity INT NOT NULL,
  unit_price DECIMAL(18,2) NOT NULL,
  item_note VARCHAR(500) NULL,
  CONSTRAINT fk_order_details_orders FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  CONSTRAINT fk_order_details_products FOREIGN KEY (product_id) REFERENCES products(id)
);

CREATE TABLE bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(255) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  booking_date DATE NOT NULL,
  booking_time TIME NOT NULL,
  guest_count INT NOT NULL DEFAULT 1,
  occasion VARCHAR(100) NULL,
  special_request VARCHAR(500) NULL,
  status ENUM('Pending','Confirmed','Cancelled') NOT NULL DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_bookings_users FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE subscribers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(255) NOT NULL UNIQUE,
  subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE password_resets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(255) NOT NULL,
  token VARCHAR(64) NOT NULL UNIQUE,
  expires_at DATETIME NOT NULL,
  used TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users(full_name,email,phone,password_hash,role) VALUES
('Quản Trị Viên','admin@goclang.vn','0900000000','__DEFAULT_ADMIN__','admin'),
('Khách Hàng Mẫu','user@goclang.vn','0912345678','__DEFAULT_USER__','user');

INSERT INTO categories(name) VALUES ('Trà & Thảo Mộc'),('Cà Phê'),('Bánh Sáng');

INSERT INTO toppings(category_id,name,price,sort_order,active) VALUES
(1,'Trân châu',7000,1,1),
(1,'Thạch cafe',7000,2,1),
(2,'Kem sữa',7000,1,1),
(2,'Trân châu',7000,2,1);

INSERT INTO products(name,description,price,image_url,main_image_2_url,sub_image_url,category_id,is_on_sale,discount_percent) VALUES
('Trà Hoa Cúc Mật Ong','Hoa cúc hữu cơ dịu nhẹ, pha cùng mật ong rừng địa phương và chút vani.',55000,'https://images.unsplash.com/photo-1597318181409-cf64d0b5d8a2?q=80&w=900&auto=format&fit=crop','https://images.unsplash.com/photo-1544787219-7f47ccb76574?q=80&w=900&auto=format&fit=crop','https://images.unsplash.com/photo-1556679343-c7306c1976bc?q=80&w=900&auto=format&fit=crop',1,0,NULL),
('Trà Hoa Atiso Đỏ','Cánh atiso đỏ giàu vitamin, hương thơm thanh nhẹ và màu sắc ấm áp.',58000,'https://images.unsplash.com/photo-1576092768241-dec231879fc3?q=80&w=900&auto=format&fit=crop','https://images.unsplash.com/photo-1544787219-7f47ccb76574?q=80&w=900&auto=format&fit=crop','https://images.unsplash.com/photo-1597318181409-cf64d0b5d8a2?q=80&w=900&auto=format&fit=crop',1,1,10),
('Earl Grey Hoàng Gia','Trà đen ướp tinh dầu bergamot, cổ điển và tinh tế.',55000,'https://images.unsplash.com/photo-1544787219-7f47ccb76574?q=80&w=900&auto=format&fit=crop','https://images.unsplash.com/photo-1576092768241-dec231879fc3?q=80&w=900&auto=format&fit=crop','https://images.unsplash.com/photo-1556679343-c7306c1976bc?q=80&w=900&auto=format&fit=crop',1,0,NULL),
('Trà Lài Ngọc Châu','Trà xanh cuộn tay ướp hoa lài tươi, hương dịu mà sâu.',65000,'https://images.unsplash.com/photo-1556679343-c7306c1976bc?q=80&w=900&auto=format&fit=crop','https://images.unsplash.com/photo-1597318181409-cf64d0b5d8a2?q=80&w=900&auto=format&fit=crop','https://images.unsplash.com/photo-1544787219-7f47ccb76574?q=80&w=900&auto=format&fit=crop',1,0,NULL),
('Cà Phê Trứng Hà Nội','Robusta đậm đà phủ lớp trứng đánh bông cùng sữa đặc.',65000,'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?q=80&w=900&auto=format&fit=crop','https://images.unsplash.com/photo-1510591509098-f4fdc6d0ff04?q=80&w=900&auto=format&fit=crop','https://images.unsplash.com/photo-1570968915860-54d5c301fa9f?q=80&w=900&auto=format&fit=crop',2,1,12),
('Espresso Truyền Thống','Blend Arabica và Robusta, crema vàng óng, đậm mà không gắt.',35000,'https://images.unsplash.com/photo-1510591509098-f4fdc6d0ff04?q=80&w=900&auto=format&fit=crop','https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?q=80&w=900&auto=format&fit=crop','https://images.unsplash.com/photo-1461023058943-07fcbe16d735?q=80&w=900&auto=format&fit=crop',2,0,NULL),
('Cold Brew 18 Giờ','Ủ lạnh 18 tiếng, vị mượt, ít đắng, thoảng hương chocolate.',50000,'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?q=80&w=900&auto=format&fit=crop','https://images.unsplash.com/photo-1510591509098-f4fdc6d0ff04?q=80&w=900&auto=format&fit=crop','https://images.unsplash.com/photo-1570968915860-54d5c301fa9f?q=80&w=900&auto=format&fit=crop',2,0,NULL),
('Latte Nhung','Sữa tươi đánh bọt mịn như nhung rót trên espresso.',45000,'https://images.unsplash.com/photo-1570968915860-54d5c301fa9f?q=80&w=900&auto=format&fit=crop','https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?q=80&w=900&auto=format&fit=crop','https://images.unsplash.com/photo-1461023058943-07fcbe16d735?q=80&w=900&auto=format&fit=crop',2,0,NULL),
('Croissant Hạnh Nhân','Nướng hai lần, nhân kem hạnh nhân, giòn tan và thơm lừng.',38000,'https://images.unsplash.com/photo-1555507036-ab1f4038808a?q=80&w=900&auto=format&fit=crop','https://images.unsplash.com/photo-1464305795204-6f5bbfc7fb81?q=80&w=900&auto=format&fit=crop','https://images.unsplash.com/photo-1509440159596-0249088772ff?q=80&w=900&auto=format&fit=crop',3,0,NULL),
('Bánh Trái Cây Mùa','Mứt trái cây theo mùa trên nền bánh ngàn lớp và kem trứng vani.',35000,'https://images.unsplash.com/photo-1464305795204-6f5bbfc7fb81?q=80&w=900&auto=format&fit=crop','https://images.unsplash.com/photo-1555507036-ab1f4038808a?q=80&w=900&auto=format&fit=crop','https://images.unsplash.com/photo-1509440159596-0249088772ff?q=80&w=900&auto=format&fit=crop',3,0,NULL),
('Bánh Mì Chua Và Mứt','Bánh mì chua thủ công nướng vàng, ăn kèm bơ lên men và mứt dâu.',42000,'https://images.unsplash.com/photo-1509440159596-0249088772ff?q=80&w=900&auto=format&fit=crop','https://images.unsplash.com/photo-1555507036-ab1f4038808a?q=80&w=900&auto=format&fit=crop','https://images.unsplash.com/photo-1464305795204-6f5bbfc7fb81?q=80&w=900&auto=format&fit=crop',3,0,NULL);
