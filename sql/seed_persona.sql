-- Crea la tabla persona si no existe y agrega un docente de prueba
CREATE TABLE IF NOT EXISTS public.persona (
    id_persona serial PRIMARY KEY,
    nro_doc character varying(8) NOT NULL UNIQUE,
    nombres character varying(100) NOT NULL,
    apellidos character varying(100)
);

-- Docente de prueba para autocompletado
INSERT INTO public.persona (nro_doc, nombres, apellidos)
VALUES ('12345678', 'Juan', 'Pérez')
ON CONFLICT (nro_doc) DO NOTHING;

-- Puedes agregar más docentes si lo deseas
-- INSERT INTO public.persona (nro_doc, nombres, apellidos) VALUES ('87654321', 'Ana', 'García');
