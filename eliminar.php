<?php
/**
 * ARCHIVO: eliminar.php (ACTUALIZADO CON AUTENTICACIÓN)
 * DESCRIPCIÓN: Elimina usuarios de la base de datos
 * ACTIVIDAD 4: Eliminar Registros (DELETE)
 */

// Verificar sesión
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php?error=Debes iniciar sesión");
    exit();
}

include 'conexion.php';

// Verificar que se recibió un ID por GET
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php?error=" . urlencode("ID de usuario no especificado"));
    exit();
}

$id = intval($_GET['id']);

// Validar que el ID sea válido
if ($id <= 0) {
    header("Location: index.php?error=" . urlencode("ID de usuario inválido"));
    exit();
}

// Verificar si el usuario existe y obtener su información
$sql_verificar = "SELECT u.nombre, u.cuenta_id, c.usuario 
                  FROM usuarios u 
                  LEFT JOIN cuentas c ON u.cuenta_id = c.id
                  WHERE u.id = ?";
$stmt_verificar = $conexion->prepare($sql_verificar);
$stmt_verificar->bind_param("i", $id);
$stmt_verificar->execute();
$resultado = $stmt_verificar->get_result();

if ($resultado->num_rows == 0) {
    header("Location: index.php?error=" . urlencode("El usuario no existe o ya fue eliminado"));
    exit();
}

$usuario = $resultado->fetch_assoc();
$nombre_usuario = $usuario['nombre'];
$cuenta_id = $usuario['cuenta_id'];

// Iniciar transacción
$conexion->begin_transaction();

try {
    // 1. Eliminar el usuario de la tabla usuarios
    $sql_eliminar_usuario = "DELETE FROM usuarios WHERE id = ?";
    $stmt_eliminar_usuario = $conexion->prepare($sql_eliminar_usuario);
    $stmt_eliminar_usuario->bind_param("i", $id);
    $stmt_eliminar_usuario->execute();
    
    // 2. Si tiene cuenta asociada, eliminarla también
    if ($cuenta_id !== null) {
        // Al eliminar la cuenta, se eliminan automáticamente:
        // - Sesiones (por FOREIGN KEY CASCADE)
        // - Logs de acceso relacionados (si tuviera CASCADE)
        $sql_eliminar_cuenta = "DELETE FROM cuentas WHERE id = ?";
        $stmt_eliminar_cuenta = $conexion->prepare($sql_eliminar_cuenta);
        $stmt_eliminar_cuenta->bind_param("i", $cuenta_id);
        $stmt_eliminar_cuenta->execute();
    }
    
    // 3. Registrar la eliminación en el log
    $usuario_actual = $_SESSION['usuario'];
    $cuenta_actual = $_SESSION['usuario_id'];
    $ip = $_SERVER['REMOTE_ADDR'];
    $user_agent = $_SERVER['HTTP_USER_AGENT'];
    $mensaje = "Usuario '$nombre_usuario' (ID: $id) eliminado por " . $usuario_actual;
    
    $sql_log = "INSERT INTO log_accesos (cuenta_id, usuario_intento, tipo_evento, ip_address, user_agent, mensaje) 
               VALUES (?, ?, 'cambio_password', ?, ?, ?)";
    $stmt_log = $conexion->prepare($sql_log);
    $stmt_log->bind_param("issss", $cuenta_actual, $usuario_actual, $ip, $user_agent, $mensaje);
    $stmt_log->execute();
    
    // Confirmar transacción
    $conexion->commit();
    
    // Redirigir con mensaje de éxito
    $mensaje_exito = "Usuario '$nombre_usuario' eliminado exitosamente";
    header("Location: index.php?mensaje=" . urlencode($mensaje_exito));
    
} catch (Exception $e) {
    // Revertir cambios en caso de error
    $conexion->rollback();
    
    $mensaje_error = "Error al eliminar el usuario: " . $e->getMessage();
    header("Location: index.php?error=" . urlencode($mensaje_error));
}

// Cerrar statements
$stmt_verificar->close();
if (isset($stmt_eliminar_usuario)) $stmt_eliminar_usuario->close();
if (isset($stmt_eliminar_cuenta)) $stmt_eliminar_cuenta->close();
if (isset($stmt_log)) $stmt_log->close();

// Cerrar conexión
$conexion->close();

exit();
?>