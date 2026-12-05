# Database ERD and MySQL 8 Design

## 1. Conventions

- MySQL 8.0, InnoDB, utf8mb4.
- Use UTC for stored timestamps.
- Use BIGINT UNSIGNED identifiers for relational entities; UUID/opaque identifiers for public session references.
- All customer-owned records require a validated customer scope.
- Store password hashes using Argon2id via a vetted implementation.
- Store credentials and TOTP seeds only as authenticated ciphertext.
- Do not store root/KEK material in this database.
- Use migrations; never modify production schema manually.
- Audit records are append-only at the application layer and exported to protected storage.

## 2. Entity groups

### Identity
users, teams, roles, permissions, user_roles, role_permissions, user_teams, user_mfa_devices, mfa_challenges, mfa_recovery_codes, user_sessions, login_attempts.

### Customers
customers, customer_branches, customer_members, customer_contacts.

### Assets
asset_types, asset_categories, assets, asset_endpoints, asset_metadata, asset_tags, asset_tag_assignments.

### Vault
credentials, credential_versions, asset_credentials, credential_events, key_versions.

### Authorization
access_policies, access_policy_conditions, access_requests, access_approvals.

### Gateway and sessions
gateways, access_sessions, session_events, session_recordings, gateway_capabilities.

### Audit and offboarding
audit_logs, security_events, offboarding_requests, revocation_tasks, credential_rotation_tasks.

## 3. ERD

```mermaid
erDiagram
  USERS ||--o{ USER_ROLES : assigned
  ROLES ||--o{ USER_ROLES : grants
  ROLES ||--o{ ROLE_PERMISSIONS : includes
  PERMISSIONS ||--o{ ROLE_PERMISSIONS : defines
  USERS ||--o{ CUSTOMER_MEMBERS : member
  CUSTOMERS ||--o{ CUSTOMER_MEMBERS : has
  CUSTOMERS ||--o{ CUSTOMER_BRANCHES : has
  CUSTOMERS ||--o{ ASSETS : owns
  ASSET_TYPES ||--o{ ASSETS : classifies
  ASSETS ||--o{ ASSET_ENDPOINTS : exposes
  ASSETS ||--o{ ASSET_CREDENTIALS : uses
  CREDENTIALS ||--o{ ASSET_CREDENTIALS : assigned
  USERS ||--o{ USER_MFA_DEVICES : registers
  USERS ||--o{ ACCESS_POLICIES : subject
  ASSETS ||--o{ ACCESS_POLICIES : protected
  USERS ||--o{ ACCESS_SESSIONS : starts
  ASSETS ||--o{ ACCESS_SESSIONS : target
  GATEWAYS ||--o{ ACCESS_SESSIONS : handles
  ACCESS_SESSIONS ||--o{ SESSION_EVENTS : produces
  USERS ||--o{ AUDIT_LOGS : generates
  USERS ||--o{ OFFBOARDING_REQUESTS : subject
  OFFBOARDING_REQUESTS ||--o{ REVOCATION_TASKS : contains
```

## 4. Tenant-integrity rules

- Add customer_id to every customer-scoped table even when derivable, where this improves query safety and audit filtering.
- Use composite unique keys such as UNIQUE(customer_id, id) on parent records and composite foreign keys where feasible.
- Validate that branch_id belongs to the same customer_id as its asset.
- Validate that credential_id assigned to an asset belongs to the same customer_id.
- Every repository method that reads/writes customer data requires a TenantContext.
- Never accept a tenant ID as an authorization decision from the browser.

## 5. Initial DDL

The following is a starter migration, not the complete production schema. Additional migrations must add all entities above, composite tenant constraints, policy conditions, indexes, retention and operational tables.

```sql
CREATE DATABASE IF NOT EXISTS mtechcare_secure_access
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_0900_ai_ci;

USE mtechcare_secure_access;

CREATE TABLE users (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL,
  email VARCHAR(190) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  full_name VARCHAR(190) NOT NULL,
  status ENUM('active','locked','disabled') NOT NULL DEFAULT 'active',
  must_change_password BOOLEAN NOT NULL DEFAULT FALSE,
  last_login_at DATETIME(6) NULL,
  created_at DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  updated_at DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
    ON UPDATE CURRENT_TIMESTAMP(6),
  UNIQUE KEY uq_users_username (username),
  UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB;

CREATE TABLE roles (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE,
  description VARCHAR(500) NULL,
  created_at DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
) ENGINE=InnoDB;

CREATE TABLE permissions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(150) NOT NULL UNIQUE,
  description VARCHAR(500) NULL
) ENGINE=InnoDB;

CREATE TABLE user_roles (
  user_id BIGINT UNSIGNED NOT NULL,
  role_id BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (user_id, role_id),
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (role_id) REFERENCES roles(id)
) ENGINE=InnoDB;

CREATE TABLE role_permissions (
  role_id BIGINT UNSIGNED NOT NULL,
  permission_id BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (role_id, permission_id),
  FOREIGN KEY (role_id) REFERENCES roles(id),
  FOREIGN KEY (permission_id) REFERENCES permissions(id)
) ENGINE=InnoDB;

CREATE TABLE customers (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(50) NOT NULL UNIQUE,
  name VARCHAR(190) NOT NULL,
  status ENUM('active','inactive','suspended') NOT NULL DEFAULT 'active',
  created_at DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  updated_at DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
    ON UPDATE CURRENT_TIMESTAMP(6)
) ENGINE=InnoDB;

CREATE TABLE customer_branches (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  customer_id BIGINT UNSIGNED NOT NULL,
  name VARCHAR(190) NOT NULL,
  address VARCHAR(500) NULL,
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  UNIQUE KEY uq_branch_customer_id (customer_id, id),
  KEY idx_branch_customer (customer_id),
  CONSTRAINT fk_branch_customer FOREIGN KEY (customer_id)
    REFERENCES customers(id)
) ENGINE=InnoDB;

CREATE TABLE asset_types (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(50) NOT NULL UNIQUE,
  name VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE assets (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  customer_id BIGINT UNSIGNED NOT NULL,
  branch_id BIGINT UNSIGNED NULL,
  type_id BIGINT UNSIGNED NOT NULL,
  name VARCHAR(190) NOT NULL,
  hostname VARCHAR(190) NULL,
  management_ip VARCHAR(45) NULL,
  status ENUM('active','inactive','maintenance') NOT NULL DEFAULT 'active',
  created_at DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  updated_at DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
    ON UPDATE CURRENT_TIMESTAMP(6),
  UNIQUE KEY uq_assets_customer_id (customer_id, id),
  KEY idx_assets_customer (customer_id),
  KEY idx_assets_branch (customer_id, branch_id),
  CONSTRAINT fk_asset_customer FOREIGN KEY (customer_id)
    REFERENCES customers(id),
  CONSTRAINT fk_asset_branch_customer FOREIGN KEY (customer_id, branch_id)
    REFERENCES customer_branches(customer_id, id),
  CONSTRAINT fk_asset_type FOREIGN KEY (type_id) REFERENCES asset_types(id)
) ENGINE=InnoDB;

CREATE TABLE credentials (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  customer_id BIGINT UNSIGNED NOT NULL,
  name VARCHAR(190) NOT NULL,
  secret_ciphertext MEDIUMBLOB NOT NULL,
  wrapped_dek VARBINARY(512) NOT NULL,
  nonce VARBINARY(32) NOT NULL,
  auth_tag VARBINARY(32) NOT NULL,
  algorithm VARCHAR(40) NOT NULL DEFAULT 'AES-256-GCM',
  key_version INT UNSIGNED NOT NULL,
  status ENUM('active','disabled','rotation_required') NOT NULL DEFAULT 'active',
  created_at DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  updated_at DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
    ON UPDATE CURRENT_TIMESTAMP(6),
  UNIQUE KEY uq_credentials_customer_id (customer_id, id),
  KEY idx_credentials_customer (customer_id),
  CONSTRAINT fk_credential_customer FOREIGN KEY (customer_id)
    REFERENCES customers(id)
) ENGINE=InnoDB;

CREATE TABLE asset_credentials (
  customer_id BIGINT UNSIGNED NOT NULL,
  asset_id BIGINT UNSIGNED NOT NULL,
  credential_id BIGINT UNSIGNED NOT NULL,
  purpose VARCHAR(80) NOT NULL DEFAULT 'admin',
  created_at DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  PRIMARY KEY (asset_id, credential_id, purpose),
  CONSTRAINT fk_ac_asset FOREIGN KEY (customer_id, asset_id)
    REFERENCES assets(customer_id, id),
  CONSTRAINT fk_ac_credential FOREIGN KEY (customer_id, credential_id)
    REFERENCES credentials(customer_id, id)
) ENGINE=InnoDB;

CREATE TABLE gateways (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  gateway_code VARCHAR(100) NOT NULL UNIQUE,
  gateway_type ENUM('web','ssh','rdp') NOT NULL,
  status ENUM('active','disabled','quarantined') NOT NULL DEFAULT 'active',
  last_heartbeat_at DATETIME(6) NULL,
  created_at DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
) ENGINE=InnoDB;

CREATE TABLE access_sessions (
  id CHAR(36) PRIMARY KEY,
  user_id BIGINT UNSIGNED NOT NULL,
  customer_id BIGINT UNSIGNED NOT NULL,
  asset_id BIGINT UNSIGNED NOT NULL,
  gateway_id BIGINT UNSIGNED NULL,
  gateway_type ENUM('web','ssh','rdp') NOT NULL,
  status ENUM('requested','authorized','launching','active',
    'terminating','terminated','expired','failed','revoked')
    NOT NULL DEFAULT 'requested',
  started_at DATETIME(6) NULL,
  ended_at DATETIME(6) NULL,
  expires_at DATETIME(6) NOT NULL,
  created_at DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  KEY idx_sessions_user_status (user_id, status),
  KEY idx_sessions_customer_asset (customer_id, asset_id),
  KEY idx_sessions_expiry (expires_at),
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (customer_id, asset_id) REFERENCES assets(customer_id, id),
  FOREIGN KEY (gateway_id) REFERENCES gateways(id)
) ENGINE=InnoDB;

CREATE TABLE audit_logs (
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
  KEY idx_audit_correlation (correlation_id),
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (customer_id) REFERENCES customers(id)
) ENGINE=InnoDB;
```

## 6. Additional required migrations

Implement before production:
- user_teams, customer_members, user_mfa_devices, mfa_challenges, mfa_recovery_codes.
- user_sessions, login_attempts, customer_contacts.
- asset_endpoints, asset_metadata, tags, asset_tag_assignments.
- credential_versions, key_versions, credential_events.
- access_policies, policy_conditions, access_requests, approvals.
- gateway_capabilities, session_events, session_recordings.
- security_events, offboarding_requests, revocation_tasks, credential_rotation_tasks.

## 7. Indexing and operations

- Index all foreign keys and common tenant filters.
- Use pagination for customer and asset directories.
- Consider monthly partitioning or archival for high-volume audit/session events only after measuring volume.
- Use transaction boundaries for authorization/session creation.
- Use idempotency keys on session creation, revocation, and offboarding.
- Define backup, restore, and point-in-time recovery tests.
