-- v0.9.1: short-lived, one-time launch tickets. Raw bearer tokens are never persisted.
CREATE TABLE IF NOT EXISTS gateway_launch_tickets (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  access_session_id CHAR(36) NOT NULL,
  ticket_hash BINARY(32) NOT NULL,
  expires_at DATETIME(6) NOT NULL,
  consumed_at DATETIME(6) NULL,
  revoked_at DATETIME(6) NULL,
  created_at DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  UNIQUE KEY uq_gateway_ticket_hash (ticket_hash),
  KEY idx_gateway_ticket_session (access_session_id,expires_at),
  KEY idx_gateway_ticket_expiry (expires_at),
  CONSTRAINT fk_gateway_ticket_session FOREIGN KEY (access_session_id) REFERENCES access_sessions(id) ON DELETE CASCADE
) ENGINE=InnoDB;
