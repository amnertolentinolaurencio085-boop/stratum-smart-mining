SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
CREATE DATABASE IF NOT EXISTS `stratum_mining` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `stratum_mining`;

DROP TABLE IF EXISTS `usuario_modulos`, `usuarios`, `auditoria`, `configuraciones`, `modulos`, `m01_topografia`, `m02_flota`, `m03_voladuras`, `m04_despacho`, `m05_telemetria`, `m06_mantenimiento`, `m07_bloques`, `m08_sondajes`, `m09_chancado`, `m10_flotacion`, `m11_relaves`, `m12_hseq`, `m13_geotecnia`, `m14_turnos`, `m15_almacen`, `m16_costos`, `m17_documentos`, `m18_impresion`, `m19_trazabilidad_qr`, `m20_analytics`, `estados`;

CREATE TABLE `estados` (
  `id` TINYINT UNSIGNED NOT NULL,
  `nombre` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `estados` VALUES (1,'Operativo'),(2,'En proceso'),(3,'Completado'),(4,'Atención'),(5,'Inactivo');

CREATE TABLE `modulos` (
  `id` TINYINT UNSIGNED NOT NULL,
  `slug` VARCHAR(60) NOT NULL,
  `nombre` VARCHAR(120) NOT NULL,
  `descripcion` VARCHAR(200) NOT NULL,
  `tabla` VARCHAR(60) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `modulos` VALUES
  (1, 'm01-topografia', 'Gemelo digital topográfico 3D', 'Modelo del terreno, bancos y producción', 'm01_topografia'),
  (2, 'm02-flota', 'Simulación cinemática 3D de flota', 'Rutas, velocidades y ciclos de acarreo', 'm02_flota'),
  (3, 'm03-voladuras', 'Planificación de voladuras 3D', 'Mallas de perforación y zonas de trabajo', 'm03_voladuras'),
  (4, 'm04-despacho', 'Despacho automático', 'Asignación de equipos y destinos', 'm04_despacho'),
  (5, 'm05-telemetria', 'Telemetría CANBus e IoT', 'Lecturas, combustible y sensores', 'm05_telemetria'),
  (6, 'm06-mantenimiento', 'Mantenimiento predictivo', 'Órdenes, inspecciones y disponibilidad', 'm06_mantenimiento'),
  (7, 'm07-bloques', 'Modelo de bloques y geoestadística', 'Ley mineral, volumen y clasificación', 'm07_bloques'),
  (8, 'm08-sondajes', 'Sondajes y muestras', 'Perforación, ensayos y muestreo', 'm08_sondajes'),
  (9, 'm09-chancado', 'Planta de chancado', 'Alimentación, granulometría y rendimiento', 'm09_chancado'),
  (10, 'm10-flotacion', 'Flotación y lixiviación', 'Recuperación y variables de proceso', 'm10_flotacion'),
  (11, 'm11-relaves', 'Relaves y depósitos', 'Inspecciones, capacidad y niveles', 'm11_relaves'),
  (12, 'm12-hseq', 'HSEQ e incidentes', 'Eventos, investigaciones y acciones', 'm12_hseq'),
  (13, 'm13-geotecnia', 'Monitoreo geotécnico de taludes', 'Desplazamientos y puntos de control', 'm13_geotecnia'),
  (14, 'm14-turnos', 'Turnos y roster', 'Personal, jornadas y asignaciones', 'm14_turnos'),
  (15, 'm15-almacen', 'Almacén crítico y repuestos OTR', 'Existencias y movimientos de repuestos', 'm15_almacen'),
  (16, 'm16-costos', 'Costos por tonelada movida', 'Costos de operación y producción', 'm16_costos'),
  (17, 'm17-documentos', 'Reportes PDF administrativos', 'Diez reportes con trazabilidad documental', 'm17_documentos'),
  (18, 'm18-impresion', 'Impresión térmica e industrial', 'Etiquetas y tickets de operación', 'm18_impresion'),
  (19, 'm19-trazabilidad-qr', 'Trazabilidad por código QR', 'Identificación de equipos y muestras', 'm19_trazabilidad_qr'),
  (20, 'm20-analytics', 'Exportación y analytics', 'Indicadores y exportación de registros', 'm20_analytics');

CREATE TABLE `configuraciones` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `modulo_id` TINYINT UNSIGNED NOT NULL,
  `parametro` VARCHAR(100) NOT NULL,
  `valor` VARCHAR(1000) NOT NULL,
  `version` INT UNSIGNED NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_config` (`modulo_id`, `parametro`, `version`),
  CONSTRAINT `fk_config_modulo` FOREIGN KEY (`modulo_id`) REFERENCES `modulos` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `usuarios` (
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
INSERT INTO `usuarios` (`nombre`, `usuario`, `password_hash`, `rol`) VALUES
('Administrador del sistema', 'admin', '$2y$10$Mo.Zvn0o6FneEh8STLF1neYHtwbttzOiiJUswStTiBHg8BGHOaOgG', 'admin'),
('Operador de mina', 'operador', '$2y$10$vk/k6GmRqu3m6/0MWAfL8eG8ugkKCQLi0MefKfrlOgkVDVA8L2UBS', 'operador'),
('Consulta gerencial', 'consulta', '$2y$10$14gibe3rWE1L7NkLaW3CNO5RH5MEntDRsG4gkHn/FNUZKCkYwFXqu', 'consulta');

-- Asignación de módulos por usuario (el administrador siempre ve los 20 y no necesita filas)
CREATE TABLE `usuario_modulos` (
  `usuario_id` INT UNSIGNED NOT NULL,
  `modulo_id` TINYINT UNSIGNED NOT NULL,
  `asignado_en` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`usuario_id`, `modulo_id`),
  KEY `ix_usuario_modulos_modulo` (`modulo_id`),
  CONSTRAINT `fk_usuario_modulos_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_usuario_modulos_modulo` FOREIGN KEY (`modulo_id`) REFERENCES `modulos` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `usuario_modulos` (`usuario_id`, `modulo_id`)
SELECT u.`id`, m.`id` FROM `usuarios` u CROSS JOIN `modulos` m WHERE u.`rol` <> 'admin';

CREATE TABLE `auditoria` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `modulo_id` TINYINT UNSIGNED NULL,
  `accion` VARCHAR(20) NOT NULL,
  `registro_id` INT UNSIGNED NULL,
  `detalle` VARCHAR(200) NOT NULL,
  `usuario` VARCHAR(60) NULL,
  `ip` VARCHAR(45) NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `ix_auditoria_fecha` (`created_at`),
  CONSTRAINT `fk_auditoria_modulo` FOREIGN KEY (`modulo_id`) REFERENCES `modulos` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `m01_topografia` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `codigo` VARCHAR(40) NOT NULL,
  `descripcion` VARCHAR(500) NOT NULL,
  `estado_id` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `responsable` VARCHAR(120) NULL,
  `banco` VARCHAR(150) NULL COMMENT 'Banco',
  `turno` VARCHAR(80) NULL COMMENT 'Turno',
  `toneladas` DECIMAL(14,3) NULL COMMENT 'Toneladas',
  `fecha` DATE NULL COMMENT 'Fecha',
  `tipo_de_material` VARCHAR(80) NULL COMMENT 'Tipo de material',
  `equipo_de_carguio` VARCHAR(150) NULL COMMENT 'Equipo de carguío',
  `densidad` DECIMAL(14,3) NULL COMMENT 'Densidad',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_m01_topografia_codigo` (`codigo`),
  KEY `ix_m01_topografia_estado` (`estado_id`),
  CONSTRAINT `fk_m01_topografia_estado` FOREIGN KEY (`estado_id`) REFERENCES `estados` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Gemelo digital topográfico 3D';

CREATE TABLE `m02_flota` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `codigo` VARCHAR(40) NOT NULL,
  `descripcion` VARCHAR(500) NOT NULL,
  `estado_id` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `responsable` VARCHAR(120) NULL,
  `equipo` VARCHAR(150) NULL COMMENT 'Equipo',
  `ruta` VARCHAR(150) NULL COMMENT 'Ruta',
  `velocidad_km_h` DECIMAL(14,3) NULL COMMENT 'Velocidad km/h',
  `tiempo_de_ciclo_min` DECIMAL(14,3) NULL COMMENT 'Tiempo de ciclo min',
  `operador` VARCHAR(150) NULL COMMENT 'Operador',
  `horometro` DECIMAL(14,3) NULL COMMENT 'Horómetro',
  `combustible` DECIMAL(14,3) NULL COMMENT 'Combustible',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_m02_flota_codigo` (`codigo`),
  KEY `ix_m02_flota_estado` (`estado_id`),
  CONSTRAINT `fk_m02_flota_estado` FOREIGN KEY (`estado_id`) REFERENCES `estados` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Simulación cinemática 3D de flota';

CREATE TABLE `m03_voladuras` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `codigo` VARCHAR(40) NOT NULL,
  `descripcion` VARCHAR(500) NOT NULL,
  `estado_id` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `responsable` VARCHAR(120) NULL,
  `banco` VARCHAR(150) NULL COMMENT 'Banco',
  `filas` DECIMAL(14,3) NULL COMMENT 'Filas',
  `columnas` DECIMAL(14,3) NULL COMMENT 'Columnas',
  `espaciado_m` DECIMAL(14,3) NULL COMMENT 'Espaciado m',
  `burden` DECIMAL(14,3) NULL COMMENT 'Burden',
  `profundidad_de_taladro` DECIMAL(14,3) NULL COMMENT 'Profundidad de taladro',
  `diametro` VARCHAR(80) NULL COMMENT 'Diámetro',
  `explosivo` VARCHAR(80) NULL COMMENT 'Explosivo',
  `fecha_de_disparo` DATE NULL COMMENT 'Fecha de disparo',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_m03_voladuras_codigo` (`codigo`),
  KEY `ix_m03_voladuras_estado` (`estado_id`),
  CONSTRAINT `fk_m03_voladuras_estado` FOREIGN KEY (`estado_id`) REFERENCES `estados` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Planificación de voladuras 3D';

CREATE TABLE `m04_despacho` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `codigo` VARCHAR(40) NOT NULL,
  `descripcion` VARCHAR(500) NOT NULL,
  `estado_id` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `responsable` VARCHAR(120) NULL,
  `equipo` VARCHAR(150) NULL COMMENT 'Equipo',
  `origen` VARCHAR(150) NULL COMMENT 'Origen',
  `destino` VARCHAR(150) NULL COMMENT 'Destino',
  `carga_t` DECIMAL(14,3) NULL COMMENT 'Carga t',
  `material` VARCHAR(80) NULL COMMENT 'Material',
  `hora_de_salida` TIME NULL COMMENT 'Hora de salida',
  `prioridad` VARCHAR(80) NULL COMMENT 'Prioridad',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_m04_despacho_codigo` (`codigo`),
  KEY `ix_m04_despacho_estado` (`estado_id`),
  CONSTRAINT `fk_m04_despacho_estado` FOREIGN KEY (`estado_id`) REFERENCES `estados` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Despacho automático';

CREATE TABLE `m05_telemetria` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `codigo` VARCHAR(40) NOT NULL,
  `descripcion` VARCHAR(500) NOT NULL,
  `estado_id` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `responsable` VARCHAR(120) NULL,
  `equipo` VARCHAR(150) NULL COMMENT 'Equipo',
  `sensor` VARCHAR(80) NULL COMMENT 'Sensor',
  `valor` DECIMAL(14,3) NULL COMMENT 'Valor',
  `unidad` VARCHAR(150) NULL COMMENT 'Unidad',
  `fecha_y_hora` DATETIME NULL COMMENT 'Fecha y hora',
  `umbral_de_alerta` DECIMAL(14,3) NULL COMMENT 'Umbral de alerta',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_m05_telemetria_codigo` (`codigo`),
  KEY `ix_m05_telemetria_estado` (`estado_id`),
  CONSTRAINT `fk_m05_telemetria_estado` FOREIGN KEY (`estado_id`) REFERENCES `estados` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Telemetría CANBus e IoT';

CREATE TABLE `m06_mantenimiento` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `codigo` VARCHAR(40) NOT NULL,
  `descripcion` VARCHAR(500) NOT NULL,
  `estado_id` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `responsable` VARCHAR(120) NULL,
  `equipo` VARCHAR(150) NULL COMMENT 'Equipo',
  `intervencion` VARCHAR(80) NULL COMMENT 'Intervención',
  `fecha_programada` DATE NULL COMMENT 'Fecha programada',
  `prioridad` VARCHAR(80) NULL COMMENT 'Prioridad',
  `horas_estimadas` DECIMAL(14,3) NULL COMMENT 'Horas estimadas',
  `tecnico_responsable` VARCHAR(150) NULL COMMENT 'Técnico responsable',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_m06_mantenimiento_codigo` (`codigo`),
  KEY `ix_m06_mantenimiento_estado` (`estado_id`),
  CONSTRAINT `fk_m06_mantenimiento_estado` FOREIGN KEY (`estado_id`) REFERENCES `estados` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Mantenimiento predictivo';

CREATE TABLE `m07_bloques` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `codigo` VARCHAR(40) NOT NULL,
  `descripcion` VARCHAR(500) NOT NULL,
  `estado_id` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `responsable` VARCHAR(120) NULL,
  `bloque` VARCHAR(150) NULL COMMENT 'Bloque',
  `ley_pct` DECIMAL(14,3) NULL COMMENT 'Ley %',
  `volumen_m3` DECIMAL(14,3) NULL COMMENT 'Volumen m³',
  `densidad` DECIMAL(14,3) NULL COMMENT 'Densidad',
  `clasificacion` VARCHAR(80) NULL COMMENT 'Clasificación',
  `litologia` VARCHAR(150) NULL COMMENT 'Litología',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_m07_bloques_codigo` (`codigo`),
  KEY `ix_m07_bloques_estado` (`estado_id`),
  CONSTRAINT `fk_m07_bloques_estado` FOREIGN KEY (`estado_id`) REFERENCES `estados` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Modelo de bloques y geoestadística';

CREATE TABLE `m08_sondajes` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `codigo` VARCHAR(40) NOT NULL,
  `descripcion` VARCHAR(500) NOT NULL,
  `estado_id` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `responsable` VARCHAR(120) NULL,
  `sondaje` VARCHAR(150) NULL COMMENT 'Sondaje',
  `profundidad_m` DECIMAL(14,3) NULL COMMENT 'Profundidad m',
  `codigo_muestra` VARCHAR(150) NULL COMMENT 'Código muestra',
  `resultado` VARCHAR(150) NULL COMMENT 'Resultado',
  `tipo` VARCHAR(80) NULL COMMENT 'Tipo',
  `azimut` DECIMAL(14,3) NULL COMMENT 'Azimut',
  `inclinacion` DECIMAL(14,3) NULL COMMENT 'Inclinación',
  `laboratorio` VARCHAR(150) NULL COMMENT 'Laboratorio',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_m08_sondajes_codigo` (`codigo`),
  KEY `ix_m08_sondajes_estado` (`estado_id`),
  CONSTRAINT `fk_m08_sondajes_estado` FOREIGN KEY (`estado_id`) REFERENCES `estados` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Sondajes y muestras';

CREATE TABLE `m09_chancado` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `codigo` VARCHAR(40) NOT NULL,
  `descripcion` VARCHAR(500) NOT NULL,
  `estado_id` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `responsable` VARCHAR(120) NULL,
  `planta` VARCHAR(80) NULL COMMENT 'Planta',
  `alimentacion_t_h` DECIMAL(14,3) NULL COMMENT 'Alimentación t/h',
  `granulometria_mm` DECIMAL(14,3) NULL COMMENT 'Granulometría mm',
  `horas_operativas` DECIMAL(14,3) NULL COMMENT 'Horas operativas',
  `consumo_de_energia` DECIMAL(14,3) NULL COMMENT 'Consumo de energía',
  `disponibilidad` DECIMAL(14,3) NULL COMMENT 'Disponibilidad',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_m09_chancado_codigo` (`codigo`),
  KEY `ix_m09_chancado_estado` (`estado_id`),
  CONSTRAINT `fk_m09_chancado_estado` FOREIGN KEY (`estado_id`) REFERENCES `estados` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Planta de chancado';

CREATE TABLE `m10_flotacion` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `codigo` VARCHAR(40) NOT NULL,
  `descripcion` VARCHAR(500) NOT NULL,
  `estado_id` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `responsable` VARCHAR(120) NULL,
  `celda` VARCHAR(150) NULL COMMENT 'Celda',
  `recuperacion_pct` DECIMAL(14,3) NULL COMMENT 'Recuperación %',
  `ph` DECIMAL(14,3) NULL COMMENT 'pH',
  `ley_de_cabeza` DECIMAL(14,3) NULL COMMENT 'Ley de cabeza',
  `ley_de_concentrado` DECIMAL(14,3) NULL COMMENT 'Ley de concentrado',
  `flujo` DECIMAL(14,3) NULL COMMENT 'Flujo',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_m10_flotacion_codigo` (`codigo`),
  KEY `ix_m10_flotacion_estado` (`estado_id`),
  CONSTRAINT `fk_m10_flotacion_estado` FOREIGN KEY (`estado_id`) REFERENCES `estados` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Flotación y lixiviación';

CREATE TABLE `m11_relaves` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `codigo` VARCHAR(40) NOT NULL,
  `descripcion` VARCHAR(500) NOT NULL,
  `estado_id` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `responsable` VARCHAR(120) NULL,
  `deposito` VARCHAR(150) NULL COMMENT 'Depósito',
  `nivel_m` DECIMAL(14,3) NULL COMMENT 'Nivel m',
  `observacion` TEXT NULL COMMENT 'Observación',
  `revancha` DECIMAL(14,3) NULL COMMENT 'Revancha',
  `volumen_almacenado` DECIMAL(14,3) NULL COMMENT 'Volumen almacenado',
  `inspector` VARCHAR(150) NULL COMMENT 'Inspector',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_m11_relaves_codigo` (`codigo`),
  KEY `ix_m11_relaves_estado` (`estado_id`),
  CONSTRAINT `fk_m11_relaves_estado` FOREIGN KEY (`estado_id`) REFERENCES `estados` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Relaves y depósitos';

CREATE TABLE `m12_hseq` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `codigo` VARCHAR(40) NOT NULL,
  `descripcion` VARCHAR(500) NOT NULL,
  `estado_id` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `responsable` VARCHAR(120) NULL,
  `ubicacion` VARCHAR(150) NULL COMMENT 'Ubicación',
  `severidad` VARCHAR(80) NULL COMMENT 'Severidad',
  `accion_correctiva` TEXT NULL COMMENT 'Acción correctiva',
  `tipo_de_evento` VARCHAR(80) NULL COMMENT 'Tipo de evento',
  `fecha_del_evento` DATE NULL COMMENT 'Fecha del evento',
  `responsable_accion` VARCHAR(150) NULL COMMENT 'Responsable',
  `personas_involucradas` DECIMAL(14,3) NULL COMMENT 'Personas involucradas',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_m12_hseq_codigo` (`codigo`),
  KEY `ix_m12_hseq_estado` (`estado_id`),
  CONSTRAINT `fk_m12_hseq_estado` FOREIGN KEY (`estado_id`) REFERENCES `estados` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='HSEQ e incidentes';

CREATE TABLE `m13_geotecnia` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `codigo` VARCHAR(40) NOT NULL,
  `descripcion` VARCHAR(500) NOT NULL,
  `estado_id` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `responsable` VARCHAR(120) NULL,
  `punto_de_control` VARCHAR(150) NULL COMMENT 'Punto de control',
  `desplazamiento_mm` DECIMAL(14,3) NULL COMMENT 'Desplazamiento mm',
  `observacion` TEXT NULL COMMENT 'Observación',
  `velocidad` DECIMAL(14,3) NULL COMMENT 'Velocidad',
  `instrumento` VARCHAR(80) NULL COMMENT 'Instrumento',
  `nivel_de_alerta` VARCHAR(80) NULL COMMENT 'Nivel de alerta',
  `fecha_de_lectura` DATE NULL COMMENT 'Fecha de lectura',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_m13_geotecnia_codigo` (`codigo`),
  KEY `ix_m13_geotecnia_estado` (`estado_id`),
  CONSTRAINT `fk_m13_geotecnia_estado` FOREIGN KEY (`estado_id`) REFERENCES `estados` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Monitoreo geotécnico de taludes';

CREATE TABLE `m14_turnos` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `codigo` VARCHAR(40) NOT NULL,
  `descripcion` VARCHAR(500) NOT NULL,
  `estado_id` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `responsable` VARCHAR(120) NULL,
  `responsable_turno` VARCHAR(150) NULL COMMENT 'Responsable',
  `turno` VARCHAR(80) NULL COMMENT 'Turno',
  `fecha` DATE NULL COMMENT 'Fecha',
  `guardia` VARCHAR(80) NULL COMMENT 'Guardia',
  `cargo` VARCHAR(150) NULL COMMENT 'Cargo',
  `personal_asignado` DECIMAL(14,3) NULL COMMENT 'Personal asignado',
  `area` VARCHAR(150) NULL COMMENT 'Área',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_m14_turnos_codigo` (`codigo`),
  KEY `ix_m14_turnos_estado` (`estado_id`),
  CONSTRAINT `fk_m14_turnos_estado` FOREIGN KEY (`estado_id`) REFERENCES `estados` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Turnos y roster';

CREATE TABLE `m15_almacen` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `codigo` VARCHAR(40) NOT NULL,
  `descripcion` VARCHAR(500) NOT NULL,
  `estado_id` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `responsable` VARCHAR(120) NULL,
  `repuesto` VARCHAR(150) NULL COMMENT 'Repuesto',
  `cantidad` DECIMAL(14,3) NULL COMMENT 'Cantidad',
  `unidad` VARCHAR(80) NULL COMMENT 'Unidad',
  `movimiento` VARCHAR(80) NULL COMMENT 'Movimiento',
  `numero_de_parte` VARCHAR(150) NULL COMMENT 'Número de parte',
  `ubicacion_en_almacen` VARCHAR(150) NULL COMMENT 'Ubicación en almacén',
  `costo_unitario` DECIMAL(14,3) NULL COMMENT 'Costo unitario',
  `fecha` DATE NULL COMMENT 'Fecha',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_m15_almacen_codigo` (`codigo`),
  KEY `ix_m15_almacen_estado` (`estado_id`),
  CONSTRAINT `fk_m15_almacen_estado` FOREIGN KEY (`estado_id`) REFERENCES `estados` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Almacén crítico y repuestos OTR';

CREATE TABLE `m16_costos` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `codigo` VARCHAR(40) NOT NULL,
  `descripcion` VARCHAR(500) NOT NULL,
  `estado_id` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `responsable` VARCHAR(120) NULL,
  `centro_de_costo` VARCHAR(80) NULL COMMENT 'Centro de costo',
  `importe_usd` DECIMAL(14,3) NULL COMMENT 'Importe USD',
  `toneladas` DECIMAL(14,3) NULL COMMENT 'Toneladas',
  `periodo` CHAR(7) NULL COMMENT 'Período',
  `tipo_de_costo` VARCHAR(80) NULL COMMENT 'Tipo de costo',
  `observacion` TEXT NULL COMMENT 'Observación',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_m16_costos_codigo` (`codigo`),
  KEY `ix_m16_costos_estado` (`estado_id`),
  CONSTRAINT `fk_m16_costos_estado` FOREIGN KEY (`estado_id`) REFERENCES `estados` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Costos por tonelada movida';

CREATE TABLE `m17_documentos` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `codigo` VARCHAR(40) NOT NULL,
  `descripcion` VARCHAR(500) NOT NULL,
  `estado_id` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `responsable` VARCHAR(120) NULL,
  `tipo_de_documento` VARCHAR(80) NULL COMMENT 'Tipo de documento',
  `observacion` TEXT NULL COMMENT 'Observación',
  `fecha_de_emision` DATE NULL COMMENT 'Fecha de emisión',
  `elaborado_por` VARCHAR(150) NULL COMMENT 'Elaborado por',
  `aprobado_por` VARCHAR(150) NULL COMMENT 'Aprobado por',
  `version` DECIMAL(14,3) NULL COMMENT 'Versión',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_m17_documentos_codigo` (`codigo`),
  KEY `ix_m17_documentos_estado` (`estado_id`),
  CONSTRAINT `fk_m17_documentos_estado` FOREIGN KEY (`estado_id`) REFERENCES `estados` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Reportes PDF administrativos';

CREATE TABLE `m18_impresion` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `codigo` VARCHAR(40) NOT NULL,
  `descripcion` VARCHAR(500) NOT NULL,
  `estado_id` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `responsable` VARCHAR(120) NULL,
  `recurso` VARCHAR(150) NULL COMMENT 'Recurso',
  `codigo_de_etiqueta` VARCHAR(150) NULL COMMENT 'Código de etiqueta',
  `cantidad` DECIMAL(14,3) NULL COMMENT 'Cantidad',
  `formato` VARCHAR(80) NULL COMMENT 'Formato',
  `impresora` VARCHAR(150) NULL COMMENT 'Impresora',
  `fecha` DATE NULL COMMENT 'Fecha',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_m18_impresion_codigo` (`codigo`),
  KEY `ix_m18_impresion_estado` (`estado_id`),
  CONSTRAINT `fk_m18_impresion_estado` FOREIGN KEY (`estado_id`) REFERENCES `estados` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Impresión térmica e industrial';

CREATE TABLE `m19_trazabilidad_qr` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `codigo` VARCHAR(40) NOT NULL,
  `descripcion` VARCHAR(500) NOT NULL,
  `estado_id` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `responsable` VARCHAR(120) NULL,
  `tipo_de_recurso` VARCHAR(80) NULL COMMENT 'Tipo de recurso',
  `codigo_de_recurso` VARCHAR(150) NULL COMMENT 'Código de recurso',
  `ubicacion` VARCHAR(150) NULL COMMENT 'Ubicación',
  `responsable_recurso` VARCHAR(150) NULL COMMENT 'Responsable',
  `fecha_de_registro` DATE NULL COMMENT 'Fecha de registro',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_m19_trazabilidad_qr_codigo` (`codigo`),
  KEY `ix_m19_trazabilidad_qr_estado` (`estado_id`),
  CONSTRAINT `fk_m19_trazabilidad_qr_estado` FOREIGN KEY (`estado_id`) REFERENCES `estados` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Trazabilidad por código QR';

CREATE TABLE `m20_analytics` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `codigo` VARCHAR(40) NOT NULL,
  `descripcion` VARCHAR(500) NOT NULL,
  `estado_id` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `responsable` VARCHAR(120) NULL,
  `indicador` VARCHAR(150) NULL COMMENT 'Indicador',
  `valor` VARCHAR(150) NULL COMMENT 'Valor',
  `periodo` VARCHAR(150) NULL COMMENT 'Período',
  `meta` VARCHAR(150) NULL COMMENT 'Meta',
  `unidad` VARCHAR(150) NULL COMMENT 'Unidad',
  `tendencia` VARCHAR(80) NULL COMMENT 'Tendencia',
  `fuente` VARCHAR(150) NULL COMMENT 'Fuente',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_m20_analytics_codigo` (`codigo`),
  KEY `ix_m20_analytics_estado` (`estado_id`),
  CONSTRAINT `fk_m20_analytics_estado` FOREIGN KEY (`estado_id`) REFERENCES `estados` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Exportación y analytics';

SET FOREIGN_KEY_CHECKS = 1;

INSERT INTO `m01_topografia` (`codigo`, `descripcion`, `estado_id`, `responsable`, `created_at`, `banco`, `turno`, `toneladas`, `fecha`, `tipo_de_material`, `equipo_de_carguio`, `densidad`) VALUES
  ('BN-240', 'Banco norte · nivel 240', '1', 'M. Huamán · Supervisor de mina', '2026-11-10 16:36:00', 'Norte 240', 'Día', '8240', NULL, NULL, NULL, NULL),
  ('BN-220', 'Banco central · nivel 220', '1', 'L. Mamani · Planificador de mantenimiento', '2026-11-10 16:36:00', 'Central 220', 'Día', '6180', NULL, NULL, NULL, NULL),
  ('BS-200', 'Banco sur · nivel 200', '2', 'R. Condori · Geólogo de producción', '2026-11-10 16:36:00', 'Sur 200', 'Día', '4260', NULL, NULL, NULL, NULL),
  ('BN-260', 'Banco norte · nivel 260', '1', 'A. Torres · Ingeniero de seguridad', '2026-11-09 16:36:00', 'Norte 260', 'Noche', '7350', NULL, NULL, NULL, NULL),
  ('BC-210', 'Banco central · nivel 210', '2', 'Operador demo', '2026-11-09 16:36:00', 'Central 210', 'Noche', '5420', NULL, NULL, NULL, NULL),
  ('BS-180', 'Banco sur · nivel 180', '3', 'J. Quispe · Jefe de turno', '2026-11-08 16:36:00', 'Sur 180', 'Día', '3980', NULL, NULL, NULL, NULL);
INSERT INTO `m02_flota` (`codigo`, `descripcion`, `estado_id`, `responsable`, `created_at`, `equipo`, `ruta`, `velocidad_km_h`, `tiempo_de_ciclo_min`, `operador`, `horometro`, `combustible`) VALUES
  ('CAT-01', 'Camión minero CAT 793F', '1', 'L. Mamani · Planificador de mantenimiento', '2026-11-10 16:43:00', 'CAT-01', 'Banco norte → Chancadora', '32', '18', NULL, NULL, NULL),
  ('CAT-02', 'Camión minero CAT 793F', '1', 'R. Condori · Geólogo de producción', '2026-11-10 16:50:00', 'CAT-02', 'Banco norte → Chancadora', '28', '22', NULL, NULL, NULL),
  ('CAT-03', 'Camión minero CAT 797F', '4', 'A. Torres · Ingeniero de seguridad', '2026-11-10 16:57:00', 'CAT-03', 'Banco norte → Chancadora', '0', '0', NULL, NULL, NULL),
  ('CAT-04', 'Camión minero CAT 793F', '1', 'Operador demo', '2026-11-10 16:04:00', 'CAT-04', 'Banco norte → Chancadora', '30', '20', NULL, NULL, NULL),
  ('EX-01', 'Excavadora hidráulica', '1', 'J. Quispe · Jefe de turno', '2026-11-10 13:43:00', 'EX-01', 'Banco norte → Chancadora', '8', '0', NULL, NULL, NULL),
  ('CAT-05', 'Camión minero CAT 797F', '2', 'M. Huamán · Supervisor de mina', '2026-11-10 16:11:00', 'CAT-05', 'Banco norte → Chancadora', '0', '0', NULL, NULL, NULL);
INSERT INTO `m03_voladuras` (`codigo`, `descripcion`, `estado_id`, `responsable`, `created_at`, `banco`, `filas`, `columnas`, `espaciado_m`, `burden`, `profundidad_de_taladro`, `diametro`, `explosivo`, `fecha_de_disparo`) VALUES
  ('VOL-001', 'Malla de producción · banco norte 240', '2', 'R. Condori · Geólogo de producción', '2026-11-10 09:43:00', 'Norte 240', '7', '5', '6.5', NULL, NULL, NULL, NULL, NULL),
  ('VOL-002', 'Malla de precorte · talud este', '1', 'A. Torres · Ingeniero de seguridad', '2026-11-09 09:50:00', 'Este 230', '4', '12', '2.5', NULL, NULL, NULL, NULL, NULL),
  ('VOL-003', 'Malla de producción · banco central 220', '3', 'Operador demo', '2026-11-07 09:57:00', 'Central 220', '8', '6', '7.0', NULL, NULL, NULL, NULL, NULL),
  ('VOL-004', 'Malla de amortiguación · banco sur', '2', 'J. Quispe · Jefe de turno', '2026-11-11 09:04:00', 'Sur 200', '5', '9', '4.5', NULL, NULL, NULL, NULL, NULL),
  ('VOL-005', 'Voladura secundaria de bolones', '5', 'M. Huamán · Supervisor de mina', '2026-11-06 09:11:00', 'Norte 260', '2', '3', '3.0', NULL, NULL, NULL, NULL, NULL);
INSERT INTO `m04_despacho` (`codigo`, `descripcion`, `estado_id`, `responsable`, `created_at`, `equipo`, `origen`, `destino`, `carga_t`, `material`, `hora_de_salida`, `prioridad`) VALUES
  ('DSP-001', 'Acarreo de mineral · banco norte', '2', 'A. Torres · Ingeniero de seguridad', '2026-11-10 09:43:00', 'CAT-01', 'Banco norte', 'Chancadora', '240', NULL, NULL, NULL),
  ('DSP-002', 'Acarreo de estéril · banco central', '1', 'Operador demo', '2026-11-10 09:50:00', 'CAT-02', 'Banco central', 'Botadero sur', '220', NULL, NULL, NULL),
  ('DSP-003', 'Acarreo de mineral · banco sur', '1', 'J. Quispe · Jefe de turno', '2026-11-10 09:57:00', 'CAT-04', 'Banco sur', 'Chancadora', '235', NULL, NULL, NULL),
  ('DSP-004', 'Acarreo de estéril · banco norte', '3', 'M. Huamán · Supervisor de mina', '2026-11-09 09:04:00', 'CAT-01', 'Banco norte', 'Botadero norte', '228', NULL, NULL, NULL),
  ('DSP-005', 'Mineral de baja ley a acopio', '2', 'L. Mamani · Planificador de mantenimiento', '2026-11-10 09:11:00', 'CAT-05', 'Banco central', 'Acopio de baja ley', '310', NULL, NULL, NULL),
  ('DSP-006', 'Traslado de equipo a taller', '4', 'R. Condori · Geólogo de producción', '2026-11-10 09:18:00', 'CAT-03', 'Rampa principal', 'Taller de camiones', '0', NULL, NULL, NULL);
INSERT INTO `m05_telemetria` (`codigo`, `descripcion`, `estado_id`, `responsable`, `created_at`, `equipo`, `sensor`, `valor`, `unidad`, `fecha_y_hora`, `umbral_de_alerta`) VALUES
  ('IOT-001', 'Temperatura de motor · CAT-03', '4', 'Operador demo', '2026-11-10 09:43:00', 'CAT-03', 'Temperatura', '104', '°C', NULL, NULL),
  ('IOT-002', 'Nivel de combustible · CAT-01', '1', 'J. Quispe · Jefe de turno', '2026-11-10 09:50:00', 'CAT-01', 'Combustible', '72', '%', NULL, NULL),
  ('IOT-003', 'Presión de neumático · CAT-02', '1', 'M. Huamán · Supervisor de mina', '2026-11-10 09:57:00', 'CAT-02', 'Presión neumático', '102', 'psi', NULL, NULL),
  ('IOT-004', 'Consumo de diésel · CAT-04', '1', 'L. Mamani · Planificador de mantenimiento', '2026-11-10 09:04:00', 'CAT-04', 'Consumo', '176', 'L/h', NULL, NULL),
  ('IOT-005', 'Vibración de motor · EX-01', '2', 'R. Condori · Geólogo de producción', '2026-11-10 09:11:00', 'EX-01', 'Vibración', '7.8', 'mm/s', NULL, NULL),
  ('IOT-006', 'Carga útil · CAT-01', '1', 'A. Torres · Ingeniero de seguridad', '2026-11-09 09:18:00', 'CAT-01', 'Carga útil', '228', 't', NULL, NULL);
INSERT INTO `m06_mantenimiento` (`codigo`, `descripcion`, `estado_id`, `responsable`, `created_at`, `equipo`, `intervencion`, `fecha_programada`, `prioridad`, `horas_estimadas`, `tecnico_responsable`) VALUES
  ('OT-001', 'Inspección de sistema de refrigeración', '4', 'J. Quispe · Jefe de turno', '2026-11-10 16:43:00', 'CAT-03', 'Inspección', '2026-11-10', 'Alta', NULL, NULL),
  ('OT-002', 'Mantenimiento preventivo de 500 h', '2', 'M. Huamán · Supervisor de mina', '2026-11-10 16:50:00', 'CAT-05', 'Servicio 500 h', '2026-11-11', 'Media', NULL, NULL),
  ('OT-003', 'Cambio de neumáticos traseros', '3', 'L. Mamani · Planificador de mantenimiento', '2026-11-08 16:57:00', 'CAT-02', 'Cambio de neumáticos', '2026-11-08', 'Media', NULL, NULL),
  ('OT-004', 'Análisis de aceite de motor', '2', 'R. Condori · Geólogo de producción', '2026-11-10 16:04:00', 'CAT-04', 'Muestreo de aceite', '2026-11-12', 'Baja', NULL, NULL),
  ('OT-005', 'Reparación de cilindro de levante', '1', 'A. Torres · Ingeniero de seguridad', '2026-11-10 16:11:00', 'EX-01', 'Correctivo hidráulico', '2026-11-13', 'Alta', NULL, NULL),
  ('OT-006', 'Calibración de sistema de pesaje', '2', 'Operador demo', '2026-11-11 16:18:00', 'CAT-01', 'Calibración', '2026-11-14', 'Media', NULL, NULL);
INSERT INTO `m07_bloques` (`codigo`, `descripcion`, `estado_id`, `responsable`, `created_at`, `bloque`, `ley_pct`, `volumen_m3`, `densidad`, `clasificacion`, `litologia`) VALUES
  ('BLK-1024', 'Bloque de mineral alta ley', '1', 'M. Huamán · Supervisor de mina', '2026-11-09 12:04:00', 'N240-12-08', '0.92', '15625', NULL, NULL, NULL),
  ('BLK-1025', 'Bloque de mineral ley media', '1', 'L. Mamani · Planificador de mantenimiento', '2026-11-09 12:11:00', 'N240-12-09', '0.61', '15625', NULL, NULL, NULL),
  ('BLK-1026', 'Bloque de baja ley', '2', 'R. Condori · Geólogo de producción', '2026-11-08 12:18:00', 'C220-07-03', '0.28', '15625', NULL, NULL, NULL),
  ('BLK-1027', 'Bloque de estéril', '5', 'A. Torres · Ingeniero de seguridad', '2026-11-08 12:25:00', 'S200-04-11', '0.05', '15625', NULL, NULL, NULL),
  ('BLK-1028', 'Bloque de mineral oxidado', '2', 'Operador demo', '2026-11-07 12:32:00', 'N260-03-02', '0.74', '12500', NULL, NULL, NULL),
  ('BLK-1029', 'Bloque en revisión de ley', '4', 'J. Quispe · Jefe de turno', '2026-11-10 12:39:00', 'C210-09-06', '0.47', '15625', NULL, NULL, NULL);
INSERT INTO `m08_sondajes` (`codigo`, `descripcion`, `estado_id`, `responsable`, `created_at`, `sondaje`, `profundidad_m`, `codigo_muestra`, `resultado`, `tipo`, `azimut`, `inclinacion`, `laboratorio`) VALUES
  ('DDH-031', 'Sondaje diamantino · sector norte', '3', 'L. Mamani · Planificador de mantenimiento', '2026-11-05 09:43:00', 'DDH-031', '412', 'M-031-118', '0.84 % Cu', NULL, NULL, NULL, NULL),
  ('DDH-032', 'Sondaje diamantino · sector central', '2', 'R. Condori · Geólogo de producción', '2026-11-09 09:50:00', 'DDH-032', '287', 'M-032-064', 'En laboratorio', NULL, NULL, NULL, NULL),
  ('RC-104', 'Sondaje de aire reverso · banco sur', '3', 'A. Torres · Ingeniero de seguridad', '2026-11-07 16:04:00', 'RC-104', '150', 'M-104-022', '0.31 % Cu', NULL, NULL, NULL, NULL),
  ('RC-105', 'Sondaje de aire reverso · banco este', '1', 'Operador demo', '2026-11-10 16:11:00', 'RC-105', '96', 'M-105-010', 'Pendiente', NULL, NULL, NULL, NULL),
  ('DDH-033', 'Sondaje de condenación · botadero', '5', 'J. Quispe · Jefe de turno', '2026-11-04 09:57:00', 'DDH-033', '220', 'M-033-040', 'Estéril', NULL, NULL, NULL, NULL);
INSERT INTO `m09_chancado` (`codigo`, `descripcion`, `estado_id`, `responsable`, `created_at`, `planta`, `alimentacion_t_h`, `granulometria_mm`, `horas_operativas`, `consumo_de_energia`, `disponibilidad`) VALUES
  ('CH-P01', 'Chancadora primaria · turno día', '1', 'R. Condori · Geólogo de producción', '2026-11-10 16:43:00', 'Chancadora primaria', '2450', '180', NULL, NULL, NULL),
  ('CH-P02', 'Chancadora primaria · turno noche', '1', 'A. Torres · Ingeniero de seguridad', '2026-11-09 16:50:00', 'Chancadora primaria', '2310', '185', NULL, NULL, NULL),
  ('CH-S01', 'Chancadora secundaria · línea 1', '2', 'Operador demo', '2026-11-10 16:43:00', 'Chancadora secundaria', '1180', '45', NULL, NULL, NULL),
  ('CH-S02', 'Chancadora secundaria · línea 2', '4', 'J. Quispe · Jefe de turno', '2026-11-10 16:50:00', 'Chancadora secundaria', '640', '52', NULL, NULL, NULL),
  ('CH-T01', 'Chancadora terciaria', '1', 'M. Huamán · Supervisor de mina', '2026-11-10 16:43:00', 'Chancadora terciaria', '890', '12', NULL, NULL, NULL);
INSERT INTO `m10_flotacion` (`codigo`, `descripcion`, `estado_id`, `responsable`, `created_at`, `celda`, `recuperacion_pct`, `ph`, `ley_de_cabeza`, `ley_de_concentrado`, `flujo`) VALUES
  ('FL-R01', 'Celda rougher 1', '1', 'A. Torres · Ingeniero de seguridad', '2026-11-10 16:43:00', 'Rougher 1', '88.4', '10.5', NULL, NULL, NULL),
  ('FL-R02', 'Celda rougher 2', '1', 'Operador demo', '2026-11-10 16:50:00', 'Rougher 2', '86.9', '10.6', NULL, NULL, NULL),
  ('FL-C01', 'Celda cleaner 1', '2', 'J. Quispe · Jefe de turno', '2026-11-10 16:43:00', 'Cleaner 1', '91.2', '11.2', NULL, NULL, NULL),
  ('LX-P01', 'Pila de lixiviación norte', '1', 'M. Huamán · Supervisor de mina', '2026-11-09 16:43:00', 'Pila norte', '72.5', '1.8', NULL, NULL, NULL),
  ('LX-P02', 'Pila de lixiviación sur', '4', 'L. Mamani · Planificador de mantenimiento', '2026-11-09 16:50:00', 'Pila sur', '61.3', '2.4', NULL, NULL, NULL);
INSERT INTO `m11_relaves` (`codigo`, `descripcion`, `estado_id`, `responsable`, `created_at`, `deposito`, `nivel_m`, `observacion`, `revancha`, `volumen_almacenado`, `inspector`) VALUES
  ('REL-01', 'Depósito de relaves principal', '1', 'Operador demo', '2026-11-10 16:43:00', 'Relavera principal', '3842.6', 'Revancha conforme', NULL, NULL, NULL),
  ('REL-02', 'Muro de arranque · sector oeste', '2', 'J. Quispe · Jefe de turno', '2026-11-09 16:50:00', 'Relavera principal', '3840.1', 'Compactación en curso', NULL, NULL, NULL),
  ('REL-03', 'Piscina de recuperación de agua', '1', 'M. Huamán · Supervisor de mina', '2026-11-10 16:57:00', 'Piscina de agua clara', '3835.4', 'Bombeo normal', NULL, NULL, NULL),
  ('REL-04', 'Piezómetro PZ-07', '4', 'L. Mamani · Planificador de mantenimiento', '2026-11-10 16:04:00', 'Relavera principal', '3838.9', 'Nivel freático sobre umbral', NULL, NULL, NULL),
  ('REL-05', 'Canal de coronamiento', '3', 'R. Condori · Geólogo de producción', '2026-11-07 16:11:00', 'Canal perimetral', '3846.0', 'Limpieza completada', NULL, NULL, NULL);
INSERT INTO `m12_hseq` (`codigo`, `descripcion`, `estado_id`, `responsable`, `created_at`, `ubicacion`, `severidad`, `accion_correctiva`, `tipo_de_evento`, `fecha_del_evento`, `responsable_accion`, `personas_involucradas`) VALUES
  ('HSEQ-001', 'Señalización pendiente en acceso sur', '4', 'J. Quispe · Jefe de turno', '2026-11-10 12:43:00', 'Acceso sur', 'Baja', 'Reponer señalización', NULL, NULL, NULL, NULL),
  ('HSEQ-002', 'Casi accidente · interacción camión-camioneta', '4', 'M. Huamán · Supervisor de mina', '2026-11-09 12:50:00', 'Rampa principal km 2', 'Alta', 'Reforzar distancia de seguridad y radio', NULL, NULL, NULL, NULL),
  ('HSEQ-003', 'Derrame menor de aceite hidráulico', '3', 'L. Mamani · Planificador de mantenimiento', '2026-11-08 12:57:00', 'Frente de carguío norte', 'Media', 'Contención y limpieza con kit', NULL, NULL, NULL, NULL),
  ('HSEQ-004', 'Polvo en suspensión sobre límite', '2', 'R. Condori · Geólogo de producción', '2026-11-10 12:04:00', 'Camino a botadero', 'Media', 'Aumentar riego con camión aljibe', NULL, NULL, NULL, NULL),
  ('HSEQ-005', 'Inspección de EPP en taller', '1', 'A. Torres · Ingeniero de seguridad', '2026-11-10 12:11:00', 'Taller de camiones', 'Baja', 'Sin observaciones', NULL, NULL, NULL, NULL);
INSERT INTO `m13_geotecnia` (`codigo`, `descripcion`, `estado_id`, `responsable`, `created_at`, `punto_de_control`, `desplazamiento_mm`, `observacion`, `velocidad`, `instrumento`, `nivel_de_alerta`, `fecha_de_lectura`) VALUES
  ('GEO-001', 'Control de desplazamiento · talud este', '1', 'M. Huamán · Supervisor de mina', '2026-11-10 09:43:00', 'PE-04', '1.2', 'Lectura simulada', NULL, NULL, NULL, NULL),
  ('GEO-002', 'Prisma de monitoreo · talud norte', '1', 'L. Mamani · Planificador de mantenimiento', '2026-11-10 09:50:00', 'PN-02', '0.8', 'Estable', NULL, NULL, NULL, NULL),
  ('GEO-003', 'Radar de talud · sector oeste', '2', 'R. Condori · Geólogo de producción', '2026-11-10 09:57:00', 'RT-01', '4.6', 'Velocidad en aumento leve', NULL, NULL, NULL, NULL),
  ('GEO-004', 'Grieta de tracción · berma 230', '4', 'A. Torres · Ingeniero de seguridad', '2026-11-10 09:04:00', 'GT-230', '12.4', 'Restringir acceso a la berma', NULL, NULL, NULL, NULL),
  ('GEO-005', 'Inclinómetro INC-03', '1', 'Operador demo', '2026-11-09 09:11:00', 'INC-03', '0.3', 'Sin variación', NULL, NULL, NULL, NULL);
INSERT INTO `m14_turnos` (`codigo`, `descripcion`, `estado_id`, `responsable`, `created_at`, `responsable_turno`, `turno`, `fecha`, `guardia`, `cargo`, `personal_asignado`, `area`) VALUES
  ('TUR-A01', 'Guardia A · turno día', '1', 'L. Mamani · Planificador de mantenimiento', '2026-11-10 09:43:00', 'J. Quispe', 'Día 07:00-19:00', '2026-11-10', NULL, NULL, NULL, NULL),
  ('TUR-B01', 'Guardia B · turno noche', '1', 'R. Condori · Geólogo de producción', '2026-11-10 09:43:00', 'M. Huamán', 'Noche 19:00-07:00', '2026-11-10', NULL, NULL, NULL, NULL),
  ('TUR-C01', 'Guardia C · descanso', '5', 'A. Torres · Ingeniero de seguridad', '2026-11-10 09:43:00', 'R. Condori', 'Descanso', '2026-11-10', NULL, NULL, NULL, NULL),
  ('TUR-A02', 'Guardia A · turno día', '2', 'Operador demo', '2026-11-11 09:50:00', 'J. Quispe', 'Día 07:00-19:00', '2026-11-11', NULL, NULL, NULL, NULL),
  ('TUR-B02', 'Guardia B · turno noche', '2', 'J. Quispe · Jefe de turno', '2026-11-11 09:50:00', 'M. Huamán', 'Noche 19:00-07:00', '2026-11-11', NULL, NULL, NULL, NULL),
  ('TUR-MT1', 'Cuadrilla de mantenimiento', '1', 'M. Huamán · Supervisor de mina', '2026-11-10 09:43:00', 'L. Mamani', 'Día 07:00-19:00', '2026-11-10', NULL, NULL, NULL, NULL);
INSERT INTO `m15_almacen` (`codigo`, `descripcion`, `estado_id`, `responsable`, `created_at`, `repuesto`, `cantidad`, `unidad`, `movimiento`, `numero_de_parte`, `ubicacion_en_almacen`, `costo_unitario`, `fecha`) VALUES
  ('OTR-001', 'Neumático radial 40.00R57', '1', 'R. Condori · Geólogo de producción', '2026-11-10 09:43:00', 'Neumático OTR', '12', 'unidad', 'Ingreso', NULL, NULL, NULL, NULL),
  ('OTR-002', 'Filtro de aire primario', '1', 'A. Torres · Ingeniero de seguridad', '2026-11-09 09:50:00', 'Filtro de aire', '48', 'unidad', 'Ingreso', NULL, NULL, NULL, NULL),
  ('OTR-003', 'Dientes de balde de cargador', '2', 'Operador demo', '2026-11-10 09:57:00', 'Diente de balde', '14', 'unidad', 'Salida', NULL, NULL, NULL, NULL),
  ('OTR-004', 'Aceite hidráulico ISO 46', '1', 'J. Quispe · Jefe de turno', '2026-11-08 09:04:00', 'Aceite hidráulico', '2400', 'L', 'Ingreso', NULL, NULL, NULL, NULL),
  ('OTR-005', 'Neumático 59/80R63 · stock crítico', '4', 'M. Huamán · Supervisor de mina', '2026-11-10 09:11:00', 'Neumático OTR', '2', 'unidad', 'Salida', NULL, NULL, NULL, NULL);
INSERT INTO `m16_costos` (`codigo`, `descripcion`, `estado_id`, `responsable`, `created_at`, `centro_de_costo`, `importe_usd`, `toneladas`, `periodo`, `tipo_de_costo`, `observacion`) VALUES
  ('CC-001', 'Operación de acarreo · turno día', '1', 'A. Torres · Ingeniero de seguridad', '2026-11-10 16:43:00', 'Acarreo', '44832', '18680', NULL, NULL, NULL),
  ('CC-002', 'Perforación · turno día', '1', 'Operador demo', '2026-11-10 16:50:00', 'Perforación', '12400', '0', NULL, NULL, NULL),
  ('CC-003', 'Voladura · turno día', '1', 'J. Quispe · Jefe de turno', '2026-11-10 16:57:00', 'Voladura', '18750', '0', NULL, NULL, NULL),
  ('CC-004', 'Carguío · turno día', '1', 'M. Huamán · Supervisor de mina', '2026-11-10 16:04:00', 'Carguío', '15900', '0', NULL, NULL, NULL),
  ('CC-005', 'Mantenimiento de flota', '2', 'L. Mamani · Planificador de mantenimiento', '2026-11-10 16:11:00', 'Mantenimiento', '21300', '0', NULL, NULL, NULL);
INSERT INTO `m17_documentos` (`codigo`, `descripcion`, `estado_id`, `responsable`, `created_at`, `tipo_de_documento`, `observacion`, `fecha_de_emision`, `elaborado_por`, `aprobado_por`, `version`) VALUES
  ('DOC-001', 'Informe diario de producción', '3', 'Operador demo', '2026-11-10 09:43:00', 'Informe de producción', 'Enviado a gerencia de operaciones', NULL, NULL, NULL, NULL),
  ('DOC-002', 'Reporte HSEQ semanal', '2', 'J. Quispe · Jefe de turno', '2026-11-10 09:50:00', 'Reporte HSEQ', 'En revisión por supervisión', NULL, NULL, NULL, NULL),
  ('DOC-003', 'Balance metalúrgico mensual', '2', 'M. Huamán · Supervisor de mina', '2026-11-09 09:57:00', 'Balance metalúrgico', 'Pendiente de cierre de mes', NULL, NULL, NULL, NULL),
  ('DOC-004', 'Acta de voladura VOL-003', '3', 'L. Mamani · Planificador de mantenimiento', '2026-11-07 09:04:00', 'Acta de voladura', 'Firmada por jefe de perforación', NULL, NULL, NULL, NULL),
  ('DOC-005', 'Plan semanal de mantenimiento', '1', 'R. Condori · Geólogo de producción', '2026-11-10 09:11:00', 'Plan de mantenimiento', 'Vigente semana 46', NULL, NULL, NULL, NULL);
INSERT INTO `m18_impresion` (`codigo`, `descripcion`, `estado_id`, `responsable`, `created_at`, `recurso`, `codigo_de_etiqueta`, `cantidad`, `formato`, `impresora`, `fecha`) VALUES
  ('ETQ-001', 'Etiquetas de muestras de sondaje', '3', 'J. Quispe · Jefe de turno', '2026-11-05 09:43:00', 'Muestras DDH-031', 'LBL-M031', '120', NULL, NULL, NULL),
  ('ETQ-002', 'Tickets de pesaje de camiones', '1', 'M. Huamán · Supervisor de mina', '2026-11-10 09:50:00', 'Balanza de camiones', 'TKT-PES', '350', NULL, NULL, NULL),
  ('ETQ-003', 'Etiquetas de repuestos críticos', '2', 'L. Mamani · Planificador de mantenimiento', '2026-11-10 09:57:00', 'Almacén OTR', 'LBL-OTR', '60', NULL, NULL, NULL),
  ('ETQ-004', 'Credenciales de visitantes', '1', 'R. Condori · Geólogo de producción', '2026-11-09 09:04:00', 'Garita principal', 'VIS-2026', '40', NULL, NULL, NULL),
  ('ETQ-005', 'Bloqueo y etiquetado (LOTO)', '2', 'A. Torres · Ingeniero de seguridad', '2026-11-10 09:11:00', 'Taller de camiones', 'LOTO-T1', '25', NULL, NULL, NULL);
INSERT INTO `m19_trazabilidad_qr` (`codigo`, `descripcion`, `estado_id`, `responsable`, `created_at`, `tipo_de_recurso`, `codigo_de_recurso`, `ubicacion`, `responsable_recurso`, `fecha_de_registro`) VALUES
  ('QR-EQ-01', 'QR de camión CAT-01', '1', 'M. Huamán · Supervisor de mina', '2026-11-10 12:43:00', 'Equipo', 'CAT-01', 'Frente de carguío norte', NULL, NULL),
  ('QR-EQ-02', 'QR de cargador frontal L-99', '1', 'L. Mamani · Planificador de mantenimiento', '2026-11-10 12:50:00', 'Equipo', 'L-99', 'Fondo del rajo', NULL, NULL),
  ('QR-MU-01', 'QR de muestra M-031-118', '3', 'R. Condori · Geólogo de producción', '2026-11-06 12:43:00', 'Muestra', 'M-031-118', 'Laboratorio químico', NULL, NULL),
  ('QR-RP-01', 'QR de neumático OTR', '2', 'A. Torres · Ingeniero de seguridad', '2026-11-09 12:43:00', 'Repuesto', 'OTR-001', 'Almacén OTR', NULL, NULL),
  ('QR-PT-01', 'QR de punto de control PE-04', '1', 'Operador demo', '2026-11-10 12:43:00', 'Punto geotécnico', 'PE-04', 'Talud este', NULL, NULL);
INSERT INTO `m20_analytics` (`codigo`, `descripcion`, `estado_id`, `responsable`, `created_at`, `indicador`, `valor`, `periodo`, `meta`, `unidad`, `tendencia`, `fuente`) VALUES
  ('KPI-001', 'Disponibilidad física de flota', '1', 'L. Mamani · Planificador de mantenimiento', '2026-11-10 09:43:00', 'Disponibilidad física', '87.5 %', 'Noviembre 2026', NULL, NULL, NULL, NULL),
  ('KPI-002', 'Utilización efectiva de flota', '1', 'R. Condori · Geólogo de producción', '2026-11-10 09:50:00', 'Utilización', '78.2 %', 'Noviembre 2026', NULL, NULL, NULL, NULL),
  ('KPI-003', 'Tiempo de ciclo promedio', '2', 'A. Torres · Ingeniero de seguridad', '2026-11-10 09:57:00', 'Tiempo de ciclo', '21.4 min', 'Semana 46', NULL, NULL, NULL, NULL),
  ('KPI-004', 'Rendimiento de diésel', '1', 'Operador demo', '2026-11-09 09:04:00', 'Consumo específico', '0.42 L/t', 'Noviembre 2026', NULL, NULL, NULL, NULL),
  ('KPI-005', 'Recuperación metalúrgica', '1', 'J. Quispe · Jefe de turno', '2026-11-03 09:11:00', 'Recuperación global', '87.1 %', 'Octubre 2026', NULL, NULL, NULL, NULL),
  ('KPI-006', 'Índice de frecuencia de incidentes', '4', 'M. Huamán · Supervisor de mina', '2026-11-10 09:18:00', 'IF HSEQ', '1.8', 'Año 2026', NULL, NULL, NULL, NULL);

INSERT INTO `configuraciones` (`modulo_id`, `parametro`, `valor`, `version`) VALUES
  (1, 'Altura de banco', '15 m', 1),
  (1, 'Ángulo de talud global', '45°', 2),
  (2, 'Velocidad máxima en rampa', '35 km/h', 1),
  (2, 'Velocidad máxima cargado en pendiente', '18 km/h', 1),
  (3, 'Factor de carga', '0.35 kg/t', 1),
  (3, 'Diámetro de perforación', '251 mm', 1),
  (4, 'Criterio de asignación', 'Menor tiempo de espera', 2),
  (4, 'Capacidad nominal de camión', '240 t', 1),
  (5, 'Frecuencia de lectura', '30 s', 1),
  (5, 'Umbral de temperatura de motor', '100 °C', 1),
  (6, 'Intervalo de servicio preventivo', '500 h', 1),
  (6, 'Disponibilidad objetivo', '88 %', 1),
  (7, 'Ley de corte', '0.30 % Cu', 3),
  (7, 'Tamaño de bloque', '25 × 25 × 15 m', 1),
  (8, 'Longitud de muestra', '2 m', 1),
  (8, 'Laboratorio de ensayos', 'Laboratorio químico interno', 1),
  (9, 'Capacidad nominal primaria', '2500 t/h', 1),
  (9, 'Tamaño objetivo de producto', '< 12 mm', 1),
  (10, 'pH objetivo rougher', '10.5', 2),
  (10, 'Dosis de colector', '25 g/t', 1),
  (11, 'Revancha mínima', '2 m', 1),
  (11, 'Frecuencia de inspección', 'Diaria', 1),
  (12, 'Plazo de investigación', '48 h', 1),
  (12, 'Matriz de riesgo', '5 × 5', 1),
  (13, 'Umbral de alerta de desplazamiento', '10 mm/día', 1),
  (13, 'Frecuencia de lectura de prismas', '1 h', 1),
  (14, 'Sistema de turnos', '4×4', 1),
  (14, 'Duración de turno', '12 h', 1),
  (15, 'Stock mínimo de neumáticos OTR', '4 unidades', 1),
  (15, 'Punto de reposición de filtros', '30 unidades', 1),
  (16, 'Moneda de reporte', 'USD', 1),
  (16, 'Costo objetivo por tonelada', '3.20 USD/t', 2),
  (17, 'Formato de reporte', 'PDF A4', 1),
  (17, 'Firma digital', 'SHA-256', 1),
  (18, 'Tamaño de etiqueta', '100 × 50 mm', 1),
  (18, 'Impresora predeterminada', 'Térmica de almacén', 1),
  (19, 'Prefijo de código', 'STR-', 1),
  (19, 'Nivel de corrección QR', 'M', 1),
  (20, 'Período de cálculo', 'Mensual', 1),
  (20, 'Formato de exportación', 'CSV UTF-8', 1);

INSERT INTO `auditoria` (`modulo_id`, `accion`, `detalle`) VALUES (NULL, 'INSTALAR', 'Base de datos creada con datos de prueba');
