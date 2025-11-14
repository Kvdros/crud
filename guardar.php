<?php
/**
 * ARCHIVO: guardar.php (ACTUALIZADO CON AUTENTICACIÓN)
 * DESCRIPCIÓN: Procesa el formulario de crear.php y guarda el usuario en la BD
 * ACTIVIDAD 1: Crear Registros (CREATE)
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
    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $edad = intval($_POST['edad']);
    
    // Obtener fecha actual para el registro
    $fecha_registro = date('Y-m-d');
    
    // Validación adicional en el servidor
    $errores = [];
    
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
        header("Location: crear.php?error=" . urlencode($mensaje_error));
        exit();
    }
    
    // Verificar si el correo ya existe
    $sql_verificar = "SELECT id FROM usuarios WHERE correo = ?";
    $stmt_verificar = $conexion->prepare($sql_verificar);
    $stmt_verificar->bind_param("s", $correo);
    $stmt_verificar->execute();
    $resultado_verificar = $stmt_verificar->get_result();
    
    if ($resultado_verificar->num_rows > 0) {
        header("Location: crear.php?error=" . urlencode("El correo ya está registrado"));
        exit();
    }
    
    // Preparar la consulta SQL con prepared statements (seguridad contra SQL injection)
    $sql = "INSERT INTO usuarios (nombre, correo, edad, fecha_registro) VALUES (?, ?, ?, ?)";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("ssis", $nombre, $correo, $edad, $fecha_registro);
    
    // Ejecutar la consulta
    if ($stmt->execute()) {
        // Éxito: Redirigir a index.php con mensaje de éxito
        $mensaje = "Usuario '$nombre' creado exitosamente";
        header("Location: index.php?mensaje=" . urlencode($mensaje));
        exit();
    } else {
        // Error: Redirigir a crear.php con mensaje de error
        $mensaje_error = "Error al guardar el usuario: " . $conexion->error;
        header("Location: crear.php?error=" . urlencode($mensaje_error));
        exit();
    }
    
    // Cerrar statement
    $stmt->close();
    
} else {
    // Si se intenta acceder directamente sin POST, redirigir
    header("Location: crear.php");
    exit();
}

// Cerrar conexión
$conexion->close();
?>