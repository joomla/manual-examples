CREATE TABLE IF NOT EXISTS `#__example_landmarks` (
    `id`        INT(11)     NOT NULL AUTO_INCREMENT,
    `title`     VARCHAR(40) NOT NULL,
    `description` TEXT      NOT NULL,
    `published` TINYINT(4)  NOT NULL DEFAULT 1,
    `picture`   TEXT        NOT NULL,
    `latitude`  FLOAT       NOT NULL DEFAULT 0.0,
    `longitude` FLOAT       NOT NULL DEFAULT 0.0,
    `params`    TEXT        NOT NULL,
    `reference` TEXT,
    PRIMARY KEY (`id`)
);

INSERT INTO `#__example_landmarks` (`title`, `description`, `published`, `picture`, `latitude`, `longitude`, `params`) VALUES
('The Eiffel Tower', '', 1, '', 48.858222, 2.2945, '{}'),
('The Giant\'s Causeway', '', 1, '', 55.240833, -6.511667, '{}');