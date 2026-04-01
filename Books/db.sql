-- إنشاء قاعدة البيانات
CREATE DATABASE bookstore;
USE bookstore;

-- إنشاء جدول الكتب
CREATE TABLE books (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  author VARCHAR(255) NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  image VARCHAR(255) NOT NULL,
  category VARCHAR(100) NOT NULL
);

-- إدخال بيانات أولية (عينات كتب)
INSERT INTO books (title, author, price, image, category) VALUES
('رواية البداية', 'أحمد علي', 120.00, 'book1.jpg', 'روايات'),
('مدخل إلى البرمجة', 'منى حسن', 200.00, 'book2.jpg', 'علوم'),
('رحلة في التاريخ', 'سامي يوسف', 150.00, 'book3.jpg', 'تاريخ'),
('التفكير الإيجابي', 'خالد محمد', 180.00, 'book4.jpg', 'تطوير الذات'),
('الثقافة العامة', 'ليلى أحمد', 130.00, 'book5.jpg', 'ثقافة'),
('الإسلام والحياة', 'محمود عبد الله', 170.00, 'book6.jpg', 'دين'),
('خيال علمي مستقبلي', 'يوسف الصديق', 220.00, 'book7.jpg', 'خيال'),
('مختارات أدبية', 'سعاد حسن', 140.00, 'book8.jpg', 'أدب');
