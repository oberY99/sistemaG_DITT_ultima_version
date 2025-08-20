-- Script para agregar la columna `id` a la tabla `niveles_trl`

ALTER TABLE niveles_trl
ADD COLUMN id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY COMMENT 'Identificador único';
