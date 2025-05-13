CREATE TABLE blocked_days (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  user_id    INT NOT NULL,
  blocked_on DATE NOT NULL,
  created    DATETIME DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY(user_id, blocked_on)
);