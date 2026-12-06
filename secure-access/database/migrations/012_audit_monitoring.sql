-- v0.9.7: tenant-scoped audit log search and monitoring.
ALTER TABLE audit_logs
  ADD KEY idx_audit_customer_created_id (customer_id,created_at,id),
  ADD KEY idx_audit_action_created (action,created_at);

INSERT IGNORE INTO permissions(code,description) VALUES
('audit.read','View tenant-scoped security and access audit events');

INSERT IGNORE INTO role_permissions(role_id,permission_id)
SELECT r.id,p.id FROM roles r JOIN permissions p
WHERE r.code IN ('SUPER_ADMIN','IT_ADMIN','IT_SYSTEM','IT_HELPDESK','ONSITE')
  AND p.code='audit.read';
