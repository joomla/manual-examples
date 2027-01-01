CREATE TABLE IF NOT EXISTS `#__example_landmarks` (
    `id`        INT(11)     NOT NULL AUTO_INCREMENT,
    `title`     VARCHAR(40) NOT NULL,
    `description` TEXT      NOT NULL,
    `published` TINYINT(4)  NOT NULL DEFAULT 1,
    `access`    TINYINT(4)  NOT NULL DEFAULT 0,
    `picture`   TEXT        NOT NULL,
    `latitude`  FLOAT       NOT NULL DEFAULT 0.0,
    `longitude` FLOAT       NOT NULL DEFAULT 0.0,
    `params`    TEXT        NOT NULL,
    `reference` VARCHAR(100),
    PRIMARY KEY (`id`),
    INDEX `idx_title` (`title`),
    INDEX `idx_published` (`published`),
    INDEX `idx_access` (`access`),
    INDEX `idx_latitude` (`latitude`),
    INDEX `idx_reference` (`reference`)
);

INSERT INTO `#__example_landmarks` (`title`, `description`, `published`, `access`, `picture`, `latitude`, `longitude`, `params`) VALUES
('The Eiffel Tower', '', 1, 1, '', 48.858222, 2.2945, '{}'),
('The Giant\'s Causeway', '', 1, 1, '', 55.240833, -6.511667, '{}');