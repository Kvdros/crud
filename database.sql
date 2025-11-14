/**
 * ARCHIVO: database.sql
 * DESCRIPCIÓN: Script para crear la base de datos y la tabla de usuarios
 * INSTRUCCIONES DE INSTALACIÓN:
 * 
 * MÉTODO 1 - Usando phpMyAdmin (Recomendado):
 * 1. Abre XAMPP Control Panel
 * 2. Inicia Apache y MySQL
 * 3. Abre tu navegador y ve a: http://localhost/phpmyadmin
 * 4. Haz clic en la pestaña "SQL" en la parte superior
 * 5. Copia y pega TODO este código en el área de texto
 * 6. Haz clic en el botón "Continuar" o "Go"
 * 7. Deberías ver el mensaje: "La consulta se ha ejecutado correctamente"
 * 
 * MÉTODO 2 - Desde la línea de comandos:
 * 1. Abre la terminal/CMD
 * 2. Navega a la carpeta de MySQL de XAMPP:
 *    cd C:\xampp\mysql\bin (en Windows)
 * 3. Ejecuta: mysql -u root -p < ruta/al/archivo/database.sql
 * 4. Presiona Enter (la contraseña por defecto está vacía)
 */

-- ============================================
-- PASO 1: Crear la base de datos
-- ============================================
-- Si la base de datos ya existe, la elimina (¡CUIDADO EN PRODUCCIÓN!)
DROP DATABASE IF EXISTS crud_usuarios;

-- Crea una nueva base de datos con codificación UTF-8
CREATE DATABASE crud_usuarios 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

-- Selecciona la base de datos para usarla
USE crud_usuarios;

-- ============================================
-- PASO 2: Crear la tabla de usuarios
-- ============================================
CREATE TABLE usuarios (
    -- ID: Identificador único, auto-incrementable, llave primaria
    id INT AUTO_INCREMENT PRIMARY KEY,
    
    -- NOMBRE: Nombre completo del usuario (máximo 100 caracteres)
    nombre VARCHAR(100) NOT NULL,
    
    -- CORREO: Correo electrónico único (máximo 100 caracteres)
    correo VARCHAR(100) NOT NULL UNIQUE,
    
    -- EDAD: Edad del usuario (número entero)
    edad INT NOT NULL,
    
    -- FECHA_REGISTRO: Fecha en que se registró el usuario
    fecha_registro DATE NOT NULL,
    
    -- Índice para búsquedas rápidas por correo
    INDEX idx_correo (correo),
    
    -- Índice para búsquedas rápidas por nombre
    INDEX idx_nombre (nombre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- PASO 3: Insertar datos de prueba
-- ============================================
-- Estos son usuarios de ejemplo para que puedas probar la aplicación

INSERT INTO usuarios (nombre, correo, edad, fecha_registro) VALUES
('Juan Pérez García', 'juan.perez@ejemplo.com', 28, '2025-01-15'),
('María López Rodríguez', 'maria.lopez@ejemplo.com', 24, '2025-02-20'),
('Carlos Martínez Sánchez', 'carlos.martinez@ejemplo.com', 35, '2025-03-10'),
('Ana Fernández Torres', 'ana.fernandez@ejemplo.com', 31, '2025-04-05'),
('Pedro González Ramírez', 'pedro.gonzalez@ejemplo.com', 42, '2025-05-18'),
('Laura Jiménez Moreno', 'laura.jimenez@ejemplo.com', 27, '2025-06-22'),
('Miguel Ruiz Hernández', 'miguel.ruiz@ejemplo.com', 29, '2025-07-30'),
('Sofia Díaz Castro', 'sofia.diaz@ejemplo.com', 26, '2025-08-14'),
('Roberto Muñoz Ortiz', 'roberto.munoz@ejemplo.com', 38, '2025-09-08'),
('Carmen Romero Vargas', 'carmen.romero@ejemplo.com', 33, '2025-10-25');

-- ============================================
-- PASO 4: Verificar la instalación
-- ============================================
-- Consulta para ver todos los usuarios insertados
SELECT * FROM usuarios;

-- Consulta para contar el total de usuarios
SELECT COUNT(*) AS total_usuarios FROM usuarios;

-- ============================================
-- INFORMACIÓN DE LA BASE DE DATOS
-- ============================================
-- Base de datos: crud_usuarios
-- Tabla: usuarios
-- Total de registros de prueba: 10
-- Codificación: UTF-8 (utf8mb4)
-- Motor: InnoDB (soporta transacciones y llaves foráneas)

-- ============================================
-- NOTAS IMPORTANTES
-- ============================================
/**
 * 1. Esta base de datos usa utf8mb4 para soportar emojis y caracteres especiales
 * 2. El campo 'correo' tiene restricción UNIQUE (no se permiten correos duplicados)
 * 3. Todos los campos son NOT NULL (obligatorios)
 * 4. El ID se genera automáticamente con AUTO_INCREMENT
 * 5. Se crearon índices para mejorar el rendimiento en búsquedas
 */

-- ============================================
-- COMANDOS ÚTILES PARA MANTENIMIENTO
-- ============================================

-- Ver la estructura de la tabla:
-- DESCRIBE usuarios;

-- Eliminar todos los registros (mantiene la estructura):
-- TRUNCATE TABLE usuarios;

-- Eliminar la tabla completa:
-- DROP TABLE usuarios;

-- Eliminar la base de datos completa:
-- DROP DATABASE crud_usuarios;

-- Hacer respaldo de la base de datos:
-- En phpMyAdmin: Exportar > Método Rápido > SQL > Continuar

-- ============================================
-- ¡INSTALACIÓN COMPLETADA!
-- ============================================
-- Ahora puedes ejecutar tu aplicación PHP en:
-- http://localhost/crud/index.php