-- Tạo CSDL và 3 bảng: category, publisher, book
CREATE DATABASE IF NOT EXISTS book_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE book_store;

DROP TABLE IF EXISTS book;
DROP TABLE IF EXISTS category;
DROP TABLE IF EXISTS publisher;

CREATE TABLE category (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL,
    description TEXT
) ENGINE=InnoDB;

CREATE TABLE publisher (
    id    INT AUTO_INCREMENT PRIMARY KEY,
    name  VARCHAR(150) NOT NULL,
    email VARCHAR(150)
) ENGINE=InnoDB;

-- author_id tham chiếu tới publisher.id (đề bài không có bảng Author)
-- Thêm cột price để phục vụ yêu cầu tìm kiếm theo giá
CREATE TABLE book (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    title       VARCHAR(200) NOT NULL,
    author_id   INT NULL,
    category_id INT NULL,
    quantity    INT NOT NULL DEFAULT 0,
    price       DECIMAL(12,0) NOT NULL DEFAULT 0,
    CONSTRAINT fk_book_publisher FOREIGN KEY (author_id)   REFERENCES publisher(id) ON DELETE SET NULL,
    CONSTRAINT fk_book_category  FOREIGN KEY (category_id) REFERENCES category(id)  ON DELETE SET NULL
) ENGINE=InnoDB;

-- Tài khoản người dùng (mật khẩu lưu dạng hash bằng password_hash)
CREATE TABLE IF NOT EXISTS users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    username   VARCHAR(50)  NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    role       ENUM('admin','user') NOT NULL DEFAULT 'user', -- admin: toàn quyền; user: chỉ xem
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO category (name, description) VALUES
('Văn học', 'Tiểu thuyết, truyện ngắn, thơ'),
('Công nghệ thông tin', 'Lập trình, mạng, cơ sở dữ liệu'),
('Kinh tế', 'Quản trị, tài chính, marketing');

INSERT INTO publisher (name, email) VALUES
('NXB Trẻ', 'nxbtre@gmail.com'),
('NXB Kim Đồng', 'nxbkimdong@gmail.com'),
('NXB Giáo dục', 'nxbgiaoduc@gmail.com');

INSERT INTO book (title, author_id, category_id, quantity, price) VALUES
('Mắt biếc', 1, 1, 20, 95000),
('Dế Mèn phiêu lưu ký', 2, 1, 35, 60000),
('Lập trình PHP căn bản', 3, 2, 15, 150000),
('Cơ sở dữ liệu MySQL', 3, 2, 10, 180000),
('Nhà giả kim', 1, 1, 25, 79000),
('Dạy con làm giàu', 1, 3, 12, 110000);
