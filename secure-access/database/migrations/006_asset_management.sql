-- v0.7: extend asset inventory metadata and endpoint governance.
ALTER TABLE assets
  ADD COLUMN manufacturer VARCHAR(120) NULL AFTER name,
  ADD COLUMN model VARCHAR(120) NULL AFTER manufacturer,
  ADD COLUMN serial_number VARCHAR(120) NULL AFTER model,
  ADD COLUMN operating_system VARCHAR(190) NULL AFTER serial_number,
  ADD COLUMN environment ENUM('production','staging','development','dr') NULL AFTER operating_system,
  ADD COLUMN criticality ENUM('low','medium','high','critical') NOT NULL DEFAULT 'medium' AFTER environment,
  ADD COLUMN description TEXT NULL AFTER criticality;

ALTER TABLE asset_endpoints
  ADD COLUMN label VARCHAR(120) NULL AFTER protocol,
  ADD KEY idx_endpoint_customer_asset_primary (customer_id, asset_id, is_primary);
