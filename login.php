<?php
/**
 * ARCHIVO: login.php (CORREGIDO)
 * DESCRIPCIÓN: Página de inicio de sesión - SIN bucle de redirección
 */

// Iniciar sesión
session_start();

// Si ya está logueado, redirigir SOLO UNA VEZ
if (isset($_SESSION['usuario_id']) && !empty($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit();
}

include 'conexion.php';

$error = '';
$mensaje = '';

// Mostrar mensaje si viene del logout
if (isset($_GET['mensaje'])) {
    $mensaje = htmlspecialchars($_GET['mensaje']);
}

// Mostrar error si viene de verificar_sesion
if (isset($_GET['error'])) {
    $error = htmlspecialchars($_GET['error']);
}

// Procesar formulario de login
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $usuario = trim($_POST['usuario']);
    $password = $_POST['password'];
    
    if (empty($usuario) || empty($password)) {
        $error = "Por favor, completa todos los campos";
    } else {
        // Buscar usuario
        $sql = "SELECT * FROM cuentas WHERE usuario = ? AND activo = 1";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("s", $usuario);
        $stmt->execute();
        $resultado = $stmt->get_result();
        
        if ($resultado->num_rows == 1) {
            $cuenta = $resultado->fetch_assoc();
            
            // Verificar contraseña
            if (password_verify($password, $cuenta['password'])) {
                // Login exitoso - Crear sesión
                $_SESSION['usuario_id'] = $cuenta['id'];
                $_SESSION['usuario'] = $cuenta['usuario'];
                $_SESSION['nombre_completo'] = $cuenta['nombre_completo'];
                $_SESSION['rol'] = $cuenta['rol'];
                $_SESSION['email'] = $cuenta['email'];
                $_SESSION['ultima_actividad'] = time();
                
                // Actualizar último login
                $sql_update = "UPDATE cuentas SET ultimo_login = NOW() WHERE id = ?";
                $stmt_update = $conexion->prepare($sql_update);
                $stmt_update->bind_param("i", $cuenta['id']);
                $stmt_update->execute();
                
                // Registrar en log
                $ip = $_SERVER['REMOTE_ADDR'];
                $user_agent = $_SERVER['HTTP_USER_AGENT'];
                $sql_log = "INSERT INTO log_accesos (cuenta_id, usuario_intento, tipo_evento, ip_address, user_agent) 
                           VALUES (?, ?, 'login_exitoso', ?, ?)";
                $stmt_log = $conexion->prepare($sql_log);
                $stmt_log->bind_param("isss", $cuenta['id'], $usuario, $ip, $user_agent);
                $stmt_log->execute();
                
                // Crear token de sesión
                $token = bin2hex(random_bytes(32));
                $sql_sesion = "INSERT INTO sesiones (cuenta_id, token, ip_address, user_agent) 
                              VALUES (?, ?, ?, ?)";
                $stmt_sesion = $conexion->prepare($sql_sesion);
                $stmt_sesion->bind_param("isss", $cuenta['id'], $token, $ip, $user_agent);
                $stmt_sesion->execute();
                
                $_SESSION['token'] = $token;
                
                // Redirigir al index
                header("Location: index.php");
                exit();
            } else {
                $error = "Usuario o contraseña incorrectos";
                
                // Log de intento fallido
                $ip = $_SERVER['REMOTE_ADDR'];
                $user_agent = $_SERVER['HTTP_USER_AGENT'];
                $sql_log = "INSERT INTO log_accesos (usuario_intento, tipo_evento, ip_address, user_agent, mensaje) 
                           VALUES (?, 'login_fallido', ?, ?, 'Contraseña incorrecta')";
                $stmt_log = $conexion->prepare($sql_log);
                $stmt_log->bind_param("sss", $usuario, $ip, $user_agent);
                $stmt_log->execute();
            }
        } else {
            $error = "Usuario o contraseña incorrectos";
            
            // Log de intento fallido
            $ip = $_SERVER['REMOTE_ADDR'];
            $user_agent = $_SERVER['HTTP_USER_AGENT'];
            $sql_log = "INSERT INTO log_accesos (usuario_intento, tipo_evento, ip_address, user_agent, mensaje) 
                       VALUES (?, 'login_fallido', ?, ?, 'Usuario no existe')";
            $stmt_log = $conexion->prepare($sql_log);
            $stmt_log->bind_param("sss", $usuario, $ip, $user_agent);
            $stmt_log->execute();
        }
    }
}

// Verificar si hay mensaje de registro exitoso
if (isset($_GET['registro']) && $_GET['registro'] == 'exitoso') {
    $mensaje = "✅ Registro exitoso. Ya puedes iniciar sesión.";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🔐 Iniciar Sesión - Sistema CRUD</title>
    <link rel="stylesheet" href="estilo.css">
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }
        .login-container {
            max-width: 450px;
            width: 100%;
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
        }
        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .login-header h1 {
            color: #667eea;
            font-size: 2em;
            margin-bottom: 10px;
        }
        .login-header p {
            color: #666;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: bold;
        }
        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s;
        }
        .form-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        .btn-login {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }
        .registro-link {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
        }
        .registro-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: bold;
        }
        .registro-link a:hover {
            text-decoration: underline;
        }
        .credenciales-prueba {
            background: #fff3cd;
            border: 1px solid #ffc107;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            font-size: 14px;
        }
        .credenciales-prueba h4 {
            margin-top: 0;
            color: #856404;
        }
        .credenciales-prueba code {
            background: #ffe5a0;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: monospace;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h1>🔐 Iniciar Sesión</h1>
            <p>Sistema de Gestión de Usuarios</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="mensaje-error">
                ❌ <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($mensaje)): ?>
            <div class="mensaje-exito">
                ✅ <?php echo $mensaje; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="form-group">
                <label for="usuario">👤 Usuario:</label>
                <input 
                    type="text" 
                    id="usuario" 
                    name="usuario" 
                    placeholder="Ingresa tu usuario"
                    required
                    autofocus
                    value="<?php echo isset($_POST['usuario']) ? htmlspecialchars($_POST['usuario']) : ''; ?>">
            </div>

            <div class="form-group">
                <label for="password">🔑 Contraseña:</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    placeholder="Ingresa tu contraseña"
                    required>
            </div>

            <button type="submit" name="login" class="btn-login">
                🚀 Iniciar Sesión
            </button>
        </form>

        <div class="registro-link">
            <p>¿No tienes una cuenta? <a href="registro.php">Regístrate aquí</a></p>
        </div>

        <!-- Credenciales de prueba -->
        <div class="credenciales-prueba">
            <h4>🧪 Credenciales de Prueba:</h4>
            <p><strong>Administrador:</strong></p>
            <p>Usuario: <code>admin</code> | Contraseña: <code>Admin123!</code></p>
            <p style="margin-top: 10px;"><strong>Usuarios automáticos:</strong></p>
            <p>Usuario: <code>nombre.apellido</code> | Contraseña: <code>Usuario123!</code></p>
            <p style="font-size: 12px; color: #856404; margin-top: 10px;">
                <em>Ejemplo: Juan Pérez → usuario: juan.perez</em>
            </p>
        </div>
    </div>

    <script>
        // Limpiar mensajes después de 5 segundos
        setTimeout(function() {
            const mensajes = document.querySelectorAll('.mensaje-error, .mensaje-exito');
            mensajes.forEach(function(mensaje) {
                mensaje.style.transition = 'opacity 0.5s';
                mensaje.style.opacity = '0';
                setTimeout(function() {
                    mensaje.remove();
                }, 500);
            });
        }, 5000);
    </script>
</body>
</html>
<?php
$conexion->close();
?>