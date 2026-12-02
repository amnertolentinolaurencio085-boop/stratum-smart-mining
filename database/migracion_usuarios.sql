SET NAMES utf8mb4;
USE `stratum_mining`;

CREATE TABLE IF NOT EXISTS `usuarios` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(120) NOT NULL,
  `usuario` VARCHAR(60) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `rol` ENUM('admin','operador','consulta') NOT NULL DEFAULT 'consulta',
  `activo` TINYINT(1) NOT NULL DEFAULT 1,
  `intentos_fallidos` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `bloqueado_hasta` DATETIME NULL,
  `ultimo_acceso` DATETIME NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ux_usuarios_usuario` (`usuario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `usuarios` (`nombre`, `usuario`, `password_hash`, `rol`) VALUES
('Administrador del sistema', 'admin', '$2y$10$Mo.Zvn0o6FneEh8STLF1neYHtwbttzOiiJUswStTiBHg8BGHOaOgG', 'admin'),
('Operador de mina', 'operador', '$2y$10$vk/k6GmRqu3m6/0MWAfL8eG8ugkKCQLi0MefKfrlOgkVDVA8L2UBS', 'operador'),
('Consulta gerencial', 'consulta', '$2y$10$14gibe3rWE1L7NkLaW3CNO5RH5MEntDRsG4gkHn/FNUZKCkYwFXqu', 'consulta');

ALTER TABLE `auditoria` ADD COLUMN IF NOT EXISTS `usuario` VARCHAR(60) NULL AFTER `detalle`;
