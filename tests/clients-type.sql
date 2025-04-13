-- 1) Drop the 'type' column from 'jobs'
ALTER TABLE `jobs`
  DROP COLUMN `type`;

-- 2) Add the 'type' column to 'agencies'
ALTER TABLE `agencies`
  ADD COLUMN `type` VARCHAR(255) NOT NULL;