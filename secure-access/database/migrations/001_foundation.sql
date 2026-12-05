CREATE TABLE IF NOT EXISTS users (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL,
  email VARCHAR(190) NOT NULL,
  full_name VARCHAR(190) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  status ENUM('active','locked','disabled') NOT NULL DEFAULT 'active',
  is_admin BOOLEAN NOT NULL DEFAULT FALSE,
  last_login_at DATETIME(6) NULL,
  created_at DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  updated_at DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  UNIQUE KEY uq_users_username (username),
  UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS roles (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(80) NOT NULL UNIQUE,
  name VARCHAR(120) NOT NULL,
  description VARCHAR(500) NULL,
  created_at DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS permissions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(120) NOT NULL UNIQUE,
  description VARCHAR(500) NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS user_roles (
  user_id BIGINT UNSIGNED NOT NULL,
  role_id BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (user_id, role_id),
  CONSTRAINT fk_user_roles_user FOREIGN KEY (user_id) REFERENCES users(id),
  CONSTRAINT fk_user_roles_role FOREIGN KEY (role_id) REFERENCES roles(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS role_permissions (
  role_id BIGINT UNSIGNED NOT NULL,
  permission_id BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (role_id, permission_id),
  CONSTRAINT fk_role_permissions_role FOREIGN KEY (role_id) REFERENCES roles(id),
  CONSTRAINT fk_role_permissions_permission FOREIGN KEY (permission_id) REFERENCES permissions(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS customers (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(50) NOT NULL UNIQUE,
  name VARCHAR(190) NOT NULL,
  status ENUM('active','inactive','suspended') NOT NULL DEFAULT 'active',
  created_at DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  updated_at DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS customer_branches (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  customer_id BIGINT UNSIGNED NOT NULL,
  name VARCHAR(190) NOT NULL,
  address VARCHAR(500) NULL,
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  UNIQUE KEY uq_branch_customer_id (customer_id, id),
  CONSTRAINT fk_branch_customer FOREIGN KEY (customer_id) REFERENCES customers(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS customer_members (
  customer_id BIGINT UNSIGNED NOT NULL,
  user_id BIGINT UNSIGNED NOT NULL,
  role_id BIGINT UNSIGNED NULL,
  created_at DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  PRIMARY KEY (customer_id, user_id),
  CONSTRAINT fk_cm_customer FOREIGN KEY (customer_id) REFERENCES customers(id),
  CONSTRAINT fk_cm_user FOREIGN KEY (user_id) REFERENCES users(id),
  CONSTRAINT fk_cm_role FOREIGN KEY (role_id) REFERENCES roles(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS asset_types (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(50) NOT NULL UNIQUE,
  name VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS assets (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  customer_id BIGINT UNSIGNED NOT NULL,
  branch_id BIGINT UNSIGNED NULL,
  type_id BIGINT UNSIGNED NOT NULL,
  name VARCHAR(190) NOT NULL,
  hostname VARCHAR(190) NULL,
  management_ip VARCHAR(45) NULL,
  status ENUM('active','inactive','maintenance') NOT NULL DEFAULT 'active',
  created_at DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  updated_at DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  UNIQUE KEY uq_asset_customer_id (customer_id, id),
  KEY idx_assets_customer (customer_id),
  CONSTRAINT fk_asset_customer FOREIGN KEY (customer_id) REFERENCES customers(id),
  CONSTRAINT fk_asset_branch FOREIGN KEY (customer_id, branch_id) REFERENCES customer_branches(customer_id, id),
  CONSTRAINT fk_asset_type FOREIGN KEY (type_id) REFERENCES asset_types(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS asset_endpoints (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  customer_id BIGINT UNSIGNED NOT NULL,
  asset_id BIGINT UNSIGNED NOT NULL,
  protocol ENUM('https','http','ssh','rdp') NOT NULL,
  host VARCHAR(255) NOT NULL,
  port SMALLINT UNSIGNED NOT NULL,
  path VARCHAR(500) NULL,
  is_primary BOOLEAN NOT NULL DEFAULT FALSE,
  created_at DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  KEY idx_endpoint_asset (customer_id, asset_id),
  CONSTRAINT fk_endpoint_asset FOREIGN KEY (customer_id, asset_id) REFERENCES assets(customer_id, id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS access_policies (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  customer_id BIGINT UNSIGNED NOT NULL,
  user_id BIGINT UNSIGNED NOT NULL,
  asset_id BIGINT UNSIGNED NOT NULL,
  protocol ENUM('web','ssh','rdp') NOT NULL,
  is_allowed BOOLEAN NOT NULL DEFAULT TRUE,
  valid_from DATETIME(6) NULL,
  valid_until DATETIME(6) NULL,
  created_at DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  UNIQUE KEY uq_access_policy (user_id, asset_id, protocol),
  CONSTRAINT fk_policy_user FOREIGN KEY (user_id) REFERENCES users(id),
  CONSTRAINT fk_policy_asset FOREIGN KEY (customer_id, asset_id) REFERENCES assets(customer_id, id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS access_sessions (
  id CHAR(36) PRIMARY KEY,
  user_id BIGINT UNSIGNED NOT NULL,
  customer_id BIGINT UNSIGNED NOT NULL,
  asset_id BIGINT UNSIGNED NOT NULL,
  protocol ENUM('web','ssh','rdp') NOT NULL,
  status ENUM('requested','authorized','launching','active','terminating','terminated','expired','failed','revoked') NOT NULL DEFAULT 'requested',
  started_at DATETIME(6) NULL,
  ended_at DATETIME(6) NULL,
  expires_at DATETIME(6) NOT NULL,
  created_at DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  KEY idx_session_user_status (user_id, status),
  KEY idx_session_expiry (expires_at),
  CONSTRAINT fk_session_user FOREIGN KEY (user_id) REFERENCES users(id),
  CONSTRAINT fk_session_asset FOREIGN KEY (customer_id, asset_id) REFERENCES assets(customer_id, id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS audit_logs (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NULL,
  customer_id BIGINT UNSIGNED NULL,
  action VARCHAR(100) NOT NULL,
  resource_type VARCHAR(100) NOT NULL,
  resource_id VARCHAR(100) NULL,
  source_ip VARCHAR(45) NULL,
  result ENUM('success','failure') NOT NULL,
  correlation_id CHAR(36) NOT NULL,
  created_at DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  KEY idx_audit_user_date (user_id, created_at),
  KEY idx_audit_customer_date (customer_id, created_at),
  CONSTRAINT fk_audit_user FOREIGN KEY (user_id) REFERENCES users(id),
  CONSTRAINT fk_audit_customer FOREIGN KEY (customer_id) REFERENCES customers(id)
) ENGINE=InnoDB;

INSERT IGNORE INTO asset_types (code, name) VALUES
('MODEM','Modem'),('ROUTER','Router'),('FIREWALL','Firewall'),
('SWITCH','Switch'),('WIFI','Wi-Fi'),('SERVER','Server'),
('NAS','NAS'),('DOMAIN','Domain'),('WEBSITE','Website'),
('EMAIL','Email'),('CAMERA','Camera'),('DVR','DVR/NVR'),
('DATABASE','Database'),('CLOUD','Cloud'),('VPN','VPN'),('OTHER','Other');

INSERT IGNORE INTO roles (code, name, description) VALUES
('SUPER_ADMIN','Super Administrator','Platform administration'),
('IT_ADMIN','IT Administrator','IT operations administration'),
('IT_SYSTEM','IT System','Infrastructure access'),
('IT_HELPDESK','IT Help Desk','Support access'),
('ONSITE','Onsite Technician','Onsite support access');

INSERT IGNORE INTO permissions (code, description) VALUES
('users.read','View users'),('users.manage','Manage users'),
('customers.read','View customers'),('customers.manage','Manage customers'),
('assets.read','View assets'),('assets.manage','Manage assets'),
('access.request','Request access'),('access.terminate','Terminate sessions'),
('audit.read','View audit logs');
