-- v0.8: encrypted credential vault. No secret material is stored in plaintext.
CREATE TABLE IF NOT EXISTS credentials (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  customer_id BIGINT UNSIGNED NOT NULL,
  asset_id BIGINT UNSIGNED NOT NULL,
  label VARCHAR(190) NOT NULL,
  credential_type ENUM('password','ssh_key','api_token','other') NOT NULL,
  secret_ciphertext MEDIUMBLOB NOT NULL,
  secret_nonce BINARY(12) NOT NULL,
  secret_tag BINARY(16) NOT NULL,
  wrapped_dek BINARY(32) NOT NULL,
  wrapped_dek_nonce BINARY(12) NOT NULL,
  wrapped_dek_tag BINARY(16) NOT NULL,
  kek_version VARCHAR(40) NOT NULL,
  secret_version INT UNSIGNED NOT NULL DEFAULT 1,
  status ENUM('active','revoked') NOT NULL DEFAULT 'active',
  expires_at DATETIME(6) NULL,
  created_by BIGINT UNSIGNED NOT NULL,
  updated_by BIGINT UNSIGNED NULL,
  created_at DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  updated_at DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  revoked_at DATETIME(6) NULL,
  UNIQUE KEY uq_credentials_customer_id (customer_id,id),
  KEY idx_credentials_asset_status (customer_id,asset_id,status),
  CONSTRAINT fk_credential_asset FOREIGN KEY (customer_id,asset_id) REFERENCES assets(customer_id,id),
  CONSTRAINT fk_credential_creator FOREIGN KEY (created_by) REFERENCES users(id),
  CONSTRAINT fk_credential_updater FOREIGN KEY (updated_by) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS credential_user_grants (
  credential_id BIGINT UNSIGNED NOT NULL,
  customer_id BIGINT UNSIGNED NOT NULL,
  user_id BIGINT UNSIGNED NOT NULL,
  can_view_metadata BOOLEAN NOT NULL DEFAULT TRUE,
  can_use BOOLEAN NOT NULL DEFAULT FALSE,
  can_manage BOOLEAN NOT NULL DEFAULT FALSE,
  granted_by BIGINT UNSIGNED NOT NULL,
  created_at DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  PRIMARY KEY (credential_id,user_id),
  KEY idx_credential_grants_customer_user (customer_id,user_id),
  CONSTRAINT fk_credential_grant_credential FOREIGN KEY (customer_id,credential_id) REFERENCES credentials(customer_id,id) ON DELETE CASCADE,
  CONSTRAINT fk_credential_grant_user FOREIGN KEY (user_id) REFERENCES users(id),
  CONSTRAINT fk_credential_grant_actor FOREIGN KEY (granted_by) REFERENCES users(id)
) ENGINE=InnoDB;

INSERT IGNORE INTO permissions(code,description) VALUES
('credentials.read','View credential metadata'),
('credentials.use','Use credentials through approved integrations'),
('credentials.manage','Create, rotate, revoke and grant credentials');

INSERT IGNORE INTO role_permissions(role_id,permission_id)
SELECT r.id,p.id FROM roles r JOIN permissions p
WHERE r.code='SUPER_ADMIN' AND p.code IN ('credentials.read','credentials.use','credentials.manage');

INSERT IGNORE INTO role_permissions(role_id,permission_id)
SELECT r.id,p.id FROM roles r JOIN permissions p
WHERE r.code='IT_ADMIN' AND p.code IN ('credentials.read','credentials.use','credentials.manage');

INSERT IGNORE INTO role_permissions(role_id,permission_id)
SELECT r.id,p.id FROM roles r JOIN permissions p
WHERE r.code='IT_SYSTEM' AND p.code IN ('credentials.read','credentials.use');

-- IT_HELPDESK and ONSITE receive no default credential permission.
