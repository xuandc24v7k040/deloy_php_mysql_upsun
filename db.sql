CREATE DATABASE IF NOT EXISTS qlsinhvien
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE qlsinhvien;

CREATE TABLE sinhvien (
    id INT AUTO_INCREMENT PRIMARY KEY,
    mssv VARCHAR(20) NOT NULL,
    ho_ten VARCHAR(100) NOT NULL,
    ngay_sinh DATE NOT NULL,
    khoa VARCHAR(100) NOT NULL,
    mon_hoc VARCHAR(100) NOT NULL
);

INSERT INTO sinhvien (
    mssv,
    ho_ten,
    ngay_sinh,
    khoa,
    mon_hoc
)
VALUES
(
    'DC24V7K040',
    'Pham Truong Xuan',
    '2004-01-15',
    'Cong nghe thong tin',
    'Dien toan dam may'
),
(
    'DC24V7K041',
    'Nguyen Van A',
    '2004-05-20',
    'Cong nghe thong tin',
    'Lap trinh Web'
);