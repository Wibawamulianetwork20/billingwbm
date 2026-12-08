CREATE TABLE IF NOT EXISTS payment_invoices (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  order_id VARCHAR(64) NOT NULL,
  public_token CHAR(64) NOT NULL,
  customer_id VARCHAR(50) NOT NULL,
  customer_name VARCHAR(120) NOT NULL,
  customer_whatsapp VARCHAR(20) DEFAULT NULL,
  description VARCHAR(190) NOT NULL,
  amount INT UNSIGNED NOT NULL,
  total_amount INT UNSIGNED DEFAULT NULL,
  apiqris_id VARCHAR(80) DEFAULT NULL,
  qr_image_url TEXT DEFAULT NULL,
  status ENUM('creating','pending','paid','expired','cancelled','error') NOT NULL DEFAULT 'creating',
  expires_at DATETIME DEFAULT NULL,
  paid_at DATETIME DEFAULT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_order_id (order_id),
  UNIQUE KEY uq_public_token (public_token),
  KEY idx_customer (customer_id),
  KEY idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS webhook_events (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  event_key VARCHAR(120) NOT NULL,
  event_type VARCHAR(40) NOT NULL,
  order_id VARCHAR(64) DEFAULT NULL,
  payload_json MEDIUMTEXT NOT NULL,
  received_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_event_key (event_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
