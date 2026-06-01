CREATE DATABASE IF NOT EXISTS `gym_waves` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `gym_waves`;

CREATE TABLE IF NOT EXISTS `personals` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `specialty` VARCHAR(120) NOT NULL,
  `phone` VARCHAR(30) NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `athletes` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `enrollment_date` DATE NOT NULL,
  `amount_paid` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `status_paid` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `personals` (`name`, `specialty`, `phone`) VALUES
('Lucas Silva', 'Treino funcional', '2199999-0000'),
('Mariana Costa', 'Musculação', '2198888-1111');

INSERT INTO `athletes` (`name`, `enrollment_date`, `amount_paid`, `status_paid`) VALUES
('Ana Pereira', '2026-05-01', 250.00, 1),
('Bruno Santos', '2026-04-20', 0.00, 0);
