-- Insertar relaciones de prueba entre OER y AER
-- Asegúrate de que estos IDs existan en tus tablas oer y aer

-- Primero, veamos qué OERs y AERs tenemos
-- SELECT id_oer, nombre FROM oer;
-- SELECT id_aer, nombre FROM aer;

-- Ahora insertamos algunas relaciones
-- Ajusta estos IDs según los que existan en tu base de datos
INSERT INTO aer_oer (id_oer, id_aer) VALUES (1, 1);
INSERT INTO aer_oer (id_oer, id_aer) VALUES (1, 2);
INSERT INTO aer_oer (id_oer, id_aer) VALUES (1, 3);
INSERT INTO aer_oer (id_oer, id_aer) VALUES (2, 4);
INSERT INTO aer_oer (id_oer, id_aer) VALUES (2, 5);
INSERT INTO aer_oer (id_oer, id_aer) VALUES (3, 6);
INSERT INTO aer_oer (id_oer, id_aer) VALUES (3, 7);

-- Si necesitas limpiar la tabla antes de insertar:
-- TRUNCATE TABLE aer_oer;
