-- Asignación de módulos por usuario.
-- Crea la tabla usuario_modulos y, para no cambiar lo que cada cuenta ya veía,
-- asigna los 20 módulos a todos los usuarios que no son administradores.
-- El administrador no necesita filas: siempre tiene acceso a todos los módulos.
-- Se puede ejecutar más de una vez sin duplicar datos.
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `usuario_modulos` (
  `usuario_id` INT UNSIGNED NOT NULL,
  `modulo_id` TINYINT UNSIGNED NOT NULL,
  `asignado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`usuario_id`, `modulo_id`),
  KEY `ix_usuario_modulos_modulo` (`modulo_id`),
  CONSTRAINT `fk_usuario_modulos_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_usuario_modulos_modulo` FOREIGN KEY (`modulo_id`) REFERENCES `modulos` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `usuario_modulos` (`usuario_id`, `modulo_id`)
SELECT u.`id`, m.`id`
FROM `usuarios` u
CROSS JOIN `modulos` m
WHERE u.`rol` <> 'admin'
  AND NOT EXISTS (SELECT 1 FROM `usuario_modulos` x WHERE x.`usuario_id` = u.`id`);
