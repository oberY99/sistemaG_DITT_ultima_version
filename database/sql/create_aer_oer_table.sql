-- Crear tabla pivote aer_oer
CREATE TABLE IF NOT EXISTS aer_oer (
    id_oer INT UNSIGNED NOT NULL,
    id_aer INT UNSIGNED NOT NULL,
    PRIMARY KEY (id_oer, id_aer),
    CONSTRAINT fk_aer_oer_oer FOREIGN KEY (id_oer) REFERENCES oer(id_oer) ON DELETE CASCADE,
    CONSTRAINT fk_aer_oer_aer FOREIGN KEY (id_aer) REFERENCES aer(id_aer) ON DELETE CASCADE
);

-- Insertar algunas relaciones de prueba
-- Ajusta estos IDs según los que existan en tu base de datos
INSERT INTO aer_oer (id_oer, id_aer) VALUES 
(1, 1), 
(1, 2), 
(2, 3), 
(3, 4);
