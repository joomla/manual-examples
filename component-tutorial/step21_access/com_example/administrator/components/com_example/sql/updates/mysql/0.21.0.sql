ALTER TABLE `#__example_landmarks` 
ADD COLUMN `access` TINYINT(4) NOT NULL DEFAULT 0 AFTER `published`;
CREATE INDEX `idx_access` ON `#__example_landmarks` (`access`);
UPDATE `#__example_landmarks` 
SET `access` = 1;