<?php
/**
 * ARCHIVO: verificar_sesion.php
 * DESCRIPCIÓN: Verifica que el usuario esté autenticado
 * INSTRUCCIONES:
 * 1. Colocar en la carpeta /crud/
 * 2. Incluir este archivo al inicio de páginas protegidas
 * 3. Uso: include 'verificar_sesion.php';
 */

// Iniciar sesión si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar si el usuario está logueado
if (!isset($_SESSION['usuario_id']) || !isset($_SESSION['usuario'])) {
    // No está logueado, redirigir al login
    header("Location: login.php?error=Debes iniciar sesión para acceder");
    exit();
}

// Verificar tiempo de inactividad (30 minutos)
$tiempo_inactividad = 1800; // 30 minutos en segundos

if (isset($_SESSION['ultima_actividad'])) {
    $tiempo_transcurrido = time() - $_SESSION['ultima_actividad'];
    
    if ($tiempo_transcurrido > $tiempo_inactividad) {
        // Sesión expirada por inactividad
        include 'conexion.php';
        
        // Marcar sesión como expirada
        if (isset($_SESSION['token'])) {
            $token = $_SESSION['token'];
            $sql = "UPDATE sesiones SET estado = 'expirada' WHERE token = ?";
            $stmt = $conexion->prepare($sql);
            $stmt->bind_param("s", $token);
            $stmt->execute();
        }
        
        // Destruir sesión
        session_unset();
        session_destroy();
        
        // Redirigir al login
        header("Location: login.php?error=Tu sesión ha expirado por inactividad");
        exit();
    }
}

// Actualizar tiempo de última actividad
$_SESSION['ultima_actividad'] = time();

// Regenerar ID de sesión cada 15 minutos para mayor seguridad
if (!isset($_SESSION['creado'])) {
    $_SESSION['creado'] = time();
} else if (time() - $_SESSION['creado'] > 900) { // 15 minutos
    session_regenerate_id(true);
    $_SESSION['creado'] = time();
}

// Variables disponibles en todas las páginas protegidas:
// $_SESSION['usuario_id']      - ID del usuario
// $_SESSION['usuario']         - Nombre de usuario
// $_SESSION['nombre_completo'] - Nombre completo
// $_SESSION['rol']             - Rol (admin, usuario, moderador)
// $_SESSION['email']           - Email del usuario
?>