CREATE DATABASE IF NOT EXISTS ateeq_db;
USE ateeq_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user','admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE recipes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    ingredients TEXT NOT NULL,
    steps TEXT NOT NULL,
    coffee_type VARCHAR(50),
    difficulty ENUM('easy','medium','hard') DEFAULT 'easy',
    prep_time INT,
    image_url VARCHAR(255),
    author_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (username, full_name, email, password, role) 
VALUES 
('admin', 'مدير النظام', 'admin@ateeq.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

INSERT INTO recipes (title, description, ingredients, steps, coffee_type, difficulty, prep_time, author_id) VALUES
('قهوة سعودية', 'وصفة القهوة السعودية الأصيلة مع الهيل', 'بن سعودي\nهيل مطحون\nماء\nزعفران (اختياري)', 'حمص البن بشكل خفيف\nأضف الهيل أثناء الغلي\nاتركها تغلي لمدة 10 دقائق\nقدم في دلة تقليدية', 'سعودية', 'easy', 10, 1),
('لاتيه', 'قهوة الإسبريسو مع الحليب', 'إسبريسو\nحليب\nشوكولاتة\nفانيليا', 'جهز الإسبريسو\nرغوة الحليب\nارسم الشكل المطلوب\nأضف النكهات', 'لاتيه', 'hard', 15, 1),
('إسبريسو إيطالي', 'وصفة الإسبريسو الإيطالية التقليدية', 'بن إسبريسو إيطالي\nماء ساخن', 'اطحن البن ناعماً\nاضغط البن في البورتافلتر\nاستخرج الإسبريسو لمدة 25-30 ثانية', 'إسبريسو', 'medium', 5, 1),
('قهوة مقطرة', 'قهوة باردة تحضر بالتقطير', 'بن مطحون متوسط\nماء ساخن\nفلتر قهوة', 'ضع الفلتر في المقطرة\nأضف البن المطحون\nاسكب الماء ببطء\nانتظر حتى اكتمال التقطير', 'مقطرة', 'easy', 8, 1);