-- v1.0: shared API request throttling across PHP-FPM workers and replicas.
CREATE TABLE IF NOT EXISTS api_rate_limits (
  scope_key CHAR(64) NOT NULL PRIMARY KEY,
  window_started_at DATETIME NOT NULL,
  request_count INT UNSIGNED NOT NULL DEFAULT 0,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY idx_api_rate_updated (updated_at)
) ENGINE=InnoDB;
