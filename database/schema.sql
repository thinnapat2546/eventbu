CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin','borrower','advisor','store','staff') NOT NULL DEFAULT 'borrower',
    faculty VARCHAR(150) DEFAULT NULL,
    major VARCHAR(150) DEFAULT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NULL
);

CREATE TABLE IF NOT EXISTS equipment (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) NOT NULL UNIQUE,
    name VARCHAR(190) NOT NULL,
    category VARCHAR(100) NOT NULL,
    unit VARCHAR(50) NOT NULL,
    total_qty INT NOT NULL DEFAULT 0,
    available_qty INT NOT NULL DEFAULT 0,
    location_name VARCHAR(120) DEFAULT NULL,
    image_path VARCHAR(255) DEFAULT NULL,
    barcode_value VARCHAR(120) DEFAULT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    deleted_at DATETIME DEFAULT NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NULL
);

CREATE TABLE IF NOT EXISTS stock_movements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    equipment_id INT NOT NULL,
    request_id INT DEFAULT NULL,
    movement_type ENUM('checkout','checkin','adjustment') NOT NULL,
    qty INT NOT NULL,
    note VARCHAR(255) DEFAULT NULL,
    created_by INT DEFAULT NULL,
    created_at DATETIME NOT NULL
);

CREATE TABLE IF NOT EXISTS audit_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT DEFAULT NULL,
    user_name VARCHAR(150) DEFAULT NULL,
    action VARCHAR(120) NOT NULL,
    entity_type VARCHAR(120) NOT NULL,
    entity_id INT DEFAULT NULL,
    meta_json LONGTEXT DEFAULT NULL,
    created_at DATETIME NOT NULL
);

INSERT INTO equipment (code, name, category, unit, total_qty, available_qty, location_name, barcode_value, created_at)
VALUES
('LGT-001','Moving Head 230W','แสง','ตัว',10,8,'คลัง A1','LGT-001',NOW()),
('AUD-014','ลำโพง Active 15 นิ้ว','เสียง','ใบ',8,6,'คลัง B2','AUD-014',NOW())
ON DUPLICATE KEY UPDATE updated_at = NOW();
