ALTER TABLE `agencies` 
ADD COLUMN `deleted` datetime DEFAULT NULL COMMENT 'soft delete';
