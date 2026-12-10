-- Migración: el rol "maestro" pasa a llamarse "profesor".
-- Ejecutar UNA vez sobre la base de datos del proyecto.
USE proyectointermodular;

-- 1) Permitir temporalmente los dos valores (si la columna es VARCHAR este paso la convierte en ENUM sin perder datos)
ALTER TABLE usuarios MODIFY rol ENUM('alumno','maestro','profesor') NOT NULL;

-- 2) Pasar los usuarios existentes al nuevo nombre
UPDATE usuarios SET rol = 'profesor' WHERE rol = 'maestro';

-- 3) Dejar solo los valores definitivos
ALTER TABLE usuarios MODIFY rol ENUM('alumno','profesor') NOT NULL;
