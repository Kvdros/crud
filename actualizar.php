<?php
/**
 * ARCHIVO: actualizar.php (ACTUALIZADO CON AUTENTICACIÓN)
 * DESCRIPCIÓN: Procesa el formulario de editar.php y actualiza el usuario en la BD
 * ACTIVIDAD 3: Actualizar Registros (UPDATE)
 */

// Verificar sesión
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php?error=Debes iniciar sesión");
    exit();
}

// Incluir archivo de conexión
include 'conexion.php';

// Verificar que la petición sea POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Recibir y limpiar datos del formulario
    $id = intval($_POST['id']);
    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $edad = intval($_POST['edad']);
    
    // Validación adicional en el servidor
    $errores = [];
    
    // Validar ID
    if ($id <= 0) {
        $errores[] = "ID de usuario inválido";
    }
    
    // Validar nombre
    if (empty($nombre)) {
        $errores[] = "El nombre es obligatorio";
    } elseif (strlen($nombre) < 3) {
        $errores[] = "El nombre debe tener al menos 3 caracteres";
    }
    
    // Validar correo
    if (empty($correo)) {
        $errores[] = "El correo es obligatorio";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "El correo no es válido";
    }
    
    // Validar edad
    if ($edad < 1 || $edad > 120) {
        $errores[] = "La edad debe estar entre 1 y 120 años";
    }
    
    // Si hay errores, redirigir con mensaje de error
    if (count($errores) > 0) {
        $mensaje_error = implode(", ", $errores);
        header("Location: editar.php?id=$id&error=" . urlencode($mensaje_error));
        exit();
    }
    
    // Verificar si el usuario existe
    $sql_verificar = "SELECT id FROM usuarios WHERE id = ?";
    $stmt_verificar = $conexion->prepare($sql_verificar);
    $stmt_verificar->bind_param("i", $id);
    $stmt_verificar->execute();
    $resultado_verificar = $stmt_verificar->get_result();
    
    if ($resultado_verificar->num_rows == 0) {
        header("Location: index.php?error=" . urlencode("Usuario no encontrado"));
        exit();
    }
    
    // Verificar si el correo ya existe en otro usuario
    $sql_correo = "SELECT id FROM usuarios WHERE correo = ? AND id != ?";
    $stmt_correo = $conexion->prepare($sql_correo);
    $stmt_correo->bind_param("si", $correo, $id);
    $stmt_correo->execute();
    $resultado_correo = $stmt_correo->get_result();
    
    if ($resultado_correo->num_rows > 0) {
        header("Location: editar.php?id=$id&error=" . urlencode("El correo ya está registrado por otro usuario"));
        exit();
    }
    
    // Preparar la consulta SQL con prepared statements (seguridad contra SQL injection)
    $sql = "UPDATE usuarios SET nombre = ?, correo = ?, edad = ? WHERE id = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("ssii", $nombre, $correo, $edad, $id);
    
    // Ejecutar la consulta
    if ($stmt->execute()) {
        // Verificar si se modificó algún registro
        if ($stmt->affected_rows > 0) {
            // Éxito: Redirigir a index.php con mensaje de éxito
            $mensaje = "Usuario '$nombre' actualizado exitosamente";
            header("Location: index.php?mensaje=" . urlencode($mensaje));
        } else {
            // No hubo cambios (los datos eran iguales)
            $mensaje = "No se realizaron cambios en el usuario '$nombre'";
            header("Location: index.php?mensaje=" . urlencode($mensaje));
        }
        exit();
    } else {
        // Error: Redirigir a editar.php con mensaje de error
        $mensaje_error = "Error al actualizar el usuario: " . $conexion->error;
        header("Location: editar.php?id=$id&error=" . urlencode($mensaje_error));
        exit();
    }
    
    // Cerrar statement
    $stmt->close();
    
} else {
    // Si se intenta acceder directamente sin POST, redirigir
    header("Location: index.php");
    exit();
}

// Cerrar conexión
$conexion->close();
?>