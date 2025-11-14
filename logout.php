<?php
/**
 * ARCHIVO: logout.php
 * DESCRIPCIÓN: Cierra la sesión del usuario
 * INSTRUCCIONES:
 * 1. Colocar en la carpeta /crud/
 * 2. Este archivo cierra la sesión y limpia datos
 * 3. Se accede desde los botones "Cerrar Sesión"
 */

session_start();
include 'conexion.php';

// Verificar si hay sesión activa
if (isset($_SESSION['usuario_id'])) {
    $usuario_id = $_SESSION['usuario_id'];
    $usuario = $_SESSION['usuario'];
    
    // Actualizar estado de sesión en la base de datos
    if (isset($_SESSION['token'])) {
        $token = $_SESSION['token'];
        $sql = "UPDATE sesiones SET estado = 'cerrada' WHERE token = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("s", $token);
        $stmt->execute();
    }
    
    // Registrar logout en log de accesos
    $ip = $_SERVER['REMOTE_ADDR'];
    $user_agent = $_SERVER['HTTP_USER_AGENT'];
    $sql_log = "INSERT INTO log_accesos (cuenta_id, usuario_intento, tipo_evento, ip_address, user_agent) 
               VALUES (?, ?, 'logout', ?, ?)";
    $stmt_log = $conexion->prepare($sql_log);
    $stmt_log->bind_param("isss", $usuario_id, $usuario, $ip, $user_agent);
    $stmt_log->execute();
}

// Limpiar todas las variables de sesión
$_SESSION = array();

// Destruir la cookie de sesión si existe
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time()-3600, '/');
}

// Destruir la sesión
session_destroy();

// Cerrar conexión
$conexion->close();

// Redirigir al login con mensaje
header("Location: login.php?mensaje=Sesión cerrada correctamente");
exit();
?>