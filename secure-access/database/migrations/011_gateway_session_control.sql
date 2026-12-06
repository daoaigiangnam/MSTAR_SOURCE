-- v0.9.6: Gateway heartbeat and administrator-initiated termination.
ALTER TABLE access_sessions
  ADD KEY idx_access_sessions_gateway_heartbeat (status,last_activity_at);

INSERT IGNORE INTO permissions(code,description) VALUES
('access.terminate','Terminate active privileged access sessions');

INSERT IGNORE INTO role_permissions(role_id,permission_id)
SELECT r.id,p.id FROM roles r JOIN permissions p
WHERE r.code IN ('SUPER_ADMIN','IT_ADMIN')
  AND p.code='access.terminate';
