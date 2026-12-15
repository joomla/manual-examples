ALTER TABLE `#__example_landmarks` 
ADD COLUMN `latitude` FLOAT NOT NULL DEFAULT 0.0,
ADD COLUMN `longitude` FLOAT NOT NULL DEFAULT 0.0;
UPDATE `#__example_landmarks` 
SET `latitude` = 48.858222,`longitude` = 2.2945
WHERE `title` = 'The Eiffel Tower';
UPDATE `#__example_landmarks` 
SET `latitude` = 55.240833,`longitude` = -6.511667
WHERE `title` = 'The Giant\'s Causeway';