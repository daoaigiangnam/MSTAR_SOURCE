CREATE TABLE IF NOT EXISTS auth_rate_limits (
  scope_key CHAR(64) NOT NULL PRIMARY KEY,
  attempts INT UNSIGNED NOT NULL DEFAULT 0,
  window_started_at DATETIME NOT NULL,
  blocked_until DATETIME NULL,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY idx_auth_rate_blocked (blocked_until),
  KEY idx_auth_rate_updated (updated_at)
) ENGINE=InnoDB;
