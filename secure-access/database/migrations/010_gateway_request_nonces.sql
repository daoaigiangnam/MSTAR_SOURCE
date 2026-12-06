-- v0.9.2: replay protection for signed Gateway-to-Control-Plane requests.
CREATE TABLE IF NOT EXISTS gateway_request_nonces (
  nonce BINARY(32) NOT NULL PRIMARY KEY,
  expires_at DATETIME(6) NOT NULL,
  created_at DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  KEY idx_gateway_request_nonce_expiry (expires_at)
) ENGINE=InnoDB;
