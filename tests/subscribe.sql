ALTER TABLE `users`
  ADD COLUMN `calendar_token` CHAR(36) NULL;


UPDATE `users`
SET `calendar_token` = UUID()
WHERE `calendar_token` IS NULL;


ALTER TABLE `users`
  MODIFY COLUMN `calendar_token` CHAR(36) NOT NULL,
  ADD UNIQUE INDEX `ux_users_calendar_token` (`calendar_token`);
