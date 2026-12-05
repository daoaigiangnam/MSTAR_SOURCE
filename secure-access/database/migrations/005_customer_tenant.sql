-- v0.6: customer tenant administration and scoped memberships.
-- Additive migration; safe to apply to existing v0.5 databases.
ALTER TABLE customer_members
  ADD KEY idx_customer_members_user_customer (user_id, customer_id);

ALTER TABLE customer_branches
  ADD UNIQUE KEY uq_customer_branch_name (customer_id, name),
  ADD KEY idx_customer_branches_customer_status (customer_id, status);

ALTER TABLE customers
  ADD COLUMN contact_name VARCHAR(190) NULL AFTER name,
  ADD COLUMN contact_email VARCHAR(190) NULL AFTER contact_name,
  ADD COLUMN contact_phone VARCHAR(50) NULL AFTER contact_email,
  ADD COLUMN notes VARCHAR(1000) NULL AFTER contact_phone;

-- Existing customer_members are preserved. No implicit customer access is
-- granted to ordinary users; platform administrators retain global scope.
