<?php
/**
 * ARCHIVO: conexion.php
 * DESCRIPCIÓN: Establece la conexión con la base de datos MySQL
 * INSTRUCCIONES: 
 * 1. Este archivo debe estar en la raíz de tu carpeta 'crud'
 * 2. Asegúrate de que XAMPP esté corriendo (Apache y MySQL activos)
 * 3. Modifica los datos si tu configuración es diferente
 */

// Configuración de la base de datos
$servidor = "localhost";      // Servidor de base de datos
$usuario = "root";            // Usuario de MySQL (por defecto en XAMPP)
$password = "";               // Contraseña (vacía por defecto en XAMPP)
$base_datos = "crud_usuarios"; // Nombre de la base de datos

// Crear conexión
$conexion = new mysqli($servidor, $usuario, $password, $base_datos);

// Verificar conexión
if ($conexion->connect_error) {
    die("❌ Error de conexión: " . $conexion->connect_error);
}

// Establecer charset para caracteres especiales (ñ, acentos, etc.)
$conexion->set_charset("utf8");

// Mensaje opcional para debugging (comentar en producción)
// echo "✅ Conexión exitosa a la base de datos";
?>