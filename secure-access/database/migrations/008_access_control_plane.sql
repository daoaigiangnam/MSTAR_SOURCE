-- Foundation v0.9: SSH access request and approval control plane.
ALTER TABLE access_sessions
  MODIFY COLUMN status ENUM('requested','authorized','launching','active','terminating','terminated','expired','failed','revoked','denied') NOT NULL DEFAULT 'requested',
  ADD COLUMN credential_id BIGINT UNSIGNED NULL AFTER asset_id,
  ADD COLUMN requested_reason VARCHAR(1000) NOT NULL DEFAULT '' AFTER protocol,
  ADD COLUMN approved_by BIGINT UNSIGNED NULL AFTER requested_reason,
  ADD COLUMN approved_at DATETIME(6) NULL AFTER approved_by,
  ADD COLUMN denial_reason VARCHAR(1000) NULL AFTER approved_at,
  ADD COLUMN terminated_by BIGINT UNSIGNED NULL AFTER denial_reason,
  ADD COLUMN termination_reason VARCHAR(500) NULL AFTER terminated_by,
  ADD COLUMN gateway_session_ref VARCHAR(128) NULL AFTER termination_reason,
  ADD COLUMN last_activity_at DATETIME(6) NULL AFTER gateway_session_ref,
  ADD KEY idx_access_sessions_customer_status (customer_id,status,created_at),
  ADD KEY idx_access_sessions_credential (customer_id,credential_id),
  ADD CONSTRAINT fk_access_session_credential FOREIGN KEY (customer_id,credential_id) REFERENCES credentials(customer_id,id),
  ADD CONSTRAINT fk_access_session_approver FOREIGN KEY (approved_by) REFERENCES users(id),
  ADD CONSTRAINT fk_access_session_terminator FOREIGN KEY (terminated_by) REFERENCES users(id);

INSERT IGNORE INTO permissions(code,description) VALUES
('access.approve','Approve or deny privileged access requests'),
('access.read','View privileged access requests and session records');

INSERT IGNORE INTO role_permissions(role_id,permission_id)
SELECT r.id,p.id FROM roles r JOIN permissions p
WHERE r.code IN ('SUPER_ADMIN','IT_ADMIN')
  AND p.code IN ('access.approve','access.read');

INSERT IGNORE INTO role_permissions(role_id,permission_id)
SELECT r.id,p.id FROM roles r JOIN permissions p
WHERE r.code IN ('IT_SYSTEM','IT_HELPDESK','ONSITE') AND p.code='access.read';
