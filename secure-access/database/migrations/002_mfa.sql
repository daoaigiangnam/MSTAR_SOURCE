CREATE TABLE IF NOT EXISTS mfa_devices (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NOT NULL,
  secret_ciphertext TEXT NOT NULL,
  last_counter BIGINT NOT NULL DEFAULT -1,
  status ENUM('active','revoked') NOT NULL DEFAULT 'active',
  confirmed_at DATETIME(6) NOT NULL,
  last_used_at DATETIME(6) NULL,
  created_at DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  KEY idx_mfa_user_status (user_id,status),
  CONSTRAINT fk_mfa_device_user FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;
