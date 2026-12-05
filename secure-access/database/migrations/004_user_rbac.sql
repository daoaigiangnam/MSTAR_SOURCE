-- Foundation v0.4: additive RBAC permission catalog and role grants.
INSERT IGNORE INTO permissions (code, description) VALUES
('users.read','View platform users'),
('users.manage','Create, update, disable and assign platform users'),
('customers.read','View customer records'),
('customers.manage','Manage customer records'),
('assets.read','View customer assets'),
('assets.manage','Manage customer assets'),
('access.request','Request privileged asset access'),
('access.terminate','Terminate privileged access sessions'),
('audit.read','View security audit records');

-- Least-privilege baseline. SUPER_ADMIN receives the full platform permission set.
INSERT IGNORE INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id FROM roles r JOIN permissions p
WHERE r.code = 'SUPER_ADMIN';

-- IT_ADMIN can administer users, customers, assets and audit, but cannot grant
-- SUPER_ADMIN privileges through the application.
INSERT IGNORE INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id FROM roles r JOIN permissions p
WHERE r.code = 'IT_ADMIN'
  AND p.code IN ('users.read','users.manage','customers.read','customers.manage',
                 'assets.read','assets.manage','access.request','access.terminate','audit.read');

INSERT IGNORE INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id FROM roles r JOIN permissions p
WHERE r.code = 'IT_SYSTEM'
  AND p.code IN ('customers.read','assets.read','access.request','access.terminate');

INSERT IGNORE INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id FROM roles r JOIN permissions p
WHERE r.code = 'IT_HELPDESK'
  AND p.code IN ('customers.read','assets.read','access.request');

INSERT IGNORE INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id FROM roles r JOIN permissions p
WHERE r.code = 'ONSITE'
  AND p.code IN ('customers.read','assets.read','access.request');

-- Preserve the existing bootstrap-admin path while making SUPER_ADMIN grants explicit.
INSERT IGNORE INTO user_roles (user_id, role_id)
SELECT u.id, r.id
FROM users u
JOIN roles r ON r.code = 'SUPER_ADMIN'
WHERE u.is_admin = TRUE;
