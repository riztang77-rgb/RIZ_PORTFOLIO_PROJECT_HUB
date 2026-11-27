-- Jalankan SEKALI pada database sistem_haji_modern yang sudah ada.
ALTER TABLE jamaah
    ADD COLUMN email_verified_at DATETIME NULL DEFAULT NULL,
    ADD COLUMN phone_verified_at DATETIME NULL DEFAULT NULL;

CREATE TABLE verification_codes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    jamaah_id INT NOT NULL,
    type ENUM('email','phone') NOT NULL,
    destination VARCHAR(150) NOT NULL,
    code_hash VARCHAR(255) NOT NULL,
    expires_at DATETIME NOT NULL,
    used_at DATETIME NULL DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_verification_lookup (jamaah_id, type, used_at),
    FOREIGN KEY (jamaah_id) REFERENCES jamaah(id) ON DELETE CASCADE
) ENGINE=InnoDB;
