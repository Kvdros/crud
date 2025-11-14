<?php
/**
 * ARCHIVO: registro.php
 * DESCRIPCIÓN: Página de registro de nuevos usuarios
 * INSTRUCCIONES:
 * 1. Colocar en la carpeta /crud/
 * 2. Los nuevos usuarios se registran aquí
 * 3. Acceder desde: http://localhost/crud/registro.php
 */

session_start();

// Si ya está logueado, redirigir al index
if (isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit();
}

include 'conexion.php';

$errores = [];
$mensaje = '';

// Procesar formulario de registro
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['registro'])) {
    // Recibir y limpiar datos
    $usuario = trim($_POST['usuario']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $nombre_completo = trim($_POST['nombre_completo']);
    $nombre = trim($_POST['nombre']);
    $edad = intval($_POST['edad']);
    
    // Validaciones
    if (empty($usuario)) {
        $errores[] = "El nombre de usuario es obligatorio";
    } elseif (strlen($usuario) < 4) {
        $errores[] = "El usuario debe tener al menos 4 caracteres";
    } elseif (!preg_match('/^[a-zA-Z0-9._]+$/', $usuario)) {
        $errores[] = "El usuario solo puede contener letras, números, puntos y guiones bajos";
    }
    
    if (empty($email)) {
        $errores[] = "El correo electrónico es obligatorio";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "El correo electrónico no es válido";
    }
    
    if (empty($password)) {
        $errores[] = "La contraseña es obligatoria";
    } elseif (strlen($password) < 8) {
        $errores[] = "La contraseña debe tener al menos 8 caracteres";
    } elseif (!preg_match('/[A-Z]/', $password)) {
        $errores[] = "La contraseña debe contener al menos una mayúscula";
    } elseif (!preg_match('/[a-z]/', $password)) {
        $errores[] = "La contraseña debe contener al menos una minúscula";
    } elseif (!preg_match('/[0-9]/', $password)) {
        $errores[] = "La contraseña debe contener al menos un número";
    }
    
    if ($password !== $confirm_password) {
        $errores[] = "Las contraseñas no coinciden";
    }
    
    if (empty($nombre_completo)) {
        $errores[] = "El nombre completo es obligatorio";
    }
    
    if (empty($nombre)) {
        $errores[] = "El nombre es obligatorio";
    }
    
    if ($edad < 1 || $edad > 120) {
        $errores[] = "La edad debe estar entre 1 y 120 años";
    }
    
    // Verificar si el usuario ya existe
    if (empty($errores)) {
        $sql = "SELECT id FROM cuentas WHERE usuario = ? OR email = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("ss", $usuario, $email);
        $stmt->execute();
        $resultado = $stmt->get_result();
        
        if ($resultado->num_rows > 0) {
            $errores[] = "El usuario o correo electrónico ya están registrados";
        }
    }
    
    // Si no hay errores, registrar usuario
    if (empty($errores)) {
        // Hashear contraseña
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        
        // Iniciar transacción
        $conexion->begin_transaction();
        
        try {
            // Insertar en tabla cuentas
            $sql_cuenta = "INSERT INTO cuentas (usuario, password, email, nombre_completo, rol, activo) 
                          VALUES (?, ?, ?, ?, 'usuario', 1)";
            $stmt_cuenta = $conexion->prepare($sql_cuenta);
            $stmt_cuenta->bind_param("ssss", $usuario, $password_hash, $email, $nombre_completo);
            $stmt_cuenta->execute();
            $cuenta_id = $conexion->insert_id;
            
            // Insertar en tabla usuarios
            $fecha_registro = date('Y-m-d');
            $sql_usuario = "INSERT INTO usuarios (cuenta_id, nombre, correo, edad, fecha_registro) 
                           VALUES (?, ?, ?, ?, ?)";
            $stmt_usuario = $conexion->prepare($sql_usuario);
            $stmt_usuario->bind_param("issis", $cuenta_id, $nombre, $email, $edad, $fecha_registro);
            $stmt_usuario->execute();
            
            // Registrar en log
            $ip = $_SERVER['REMOTE_ADDR'];
            $user_agent = $_SERVER['HTTP_USER_AGENT'];
            $sql_log = "INSERT INTO log_accesos (cuenta_id, usuario_intento, tipo_evento, ip_address, user_agent) 
                       VALUES (?, ?, 'registro', ?, ?)";
            $stmt_log = $conexion->prepare($sql_log);
            $stmt_log->bind_param("isss", $cuenta_id, $usuario, $ip, $user_agent);
            $stmt_log->execute();
            
            // Confirmar transacción
            $conexion->commit();
            
            // Redirigir a login con mensaje de éxito
            header("Location: login.php?registro=exitoso");
            exit();
            
        } catch (Exception $e) {
            // Revertir cambios en caso de error
            $conexion->rollback();
            $errores[] = "Error al registrar usuario: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📝 Registro - Sistema CRUD</title>
    <link rel="stylesheet" href="estilo.css">
    <style>
        .registro-container {
            max-width: 600px;
            margin: 50px auto;
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
        }
        .registro-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .registro-header h1 {
            color: #667eea;
            font-size: 2em;
            margin-bottom: 10px;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .password-strength {
            margin-top: 5px;
            font-size: 13px;
        }
        .strength-weak { color: #f44336; }
        .strength-medium { color: #ff9800; }
        .strength-strong { color: #4CAF50; }
        .requisitos {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-top: 10px;
            font-size: 13px;
        }
        .requisitos ul {
            margin: 10px 0 0 20px;
            padding: 0;
        }
        .requisitos li {
            margin: 5px 0;
        }
        .requisito-cumplido { color: #4CAF50; }
        .requisito-pendiente { color: #999; }
        @media (max-width: 600px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="registro-container">
        <div class="registro-header">
            <h1>📝 Crear Cuenta</h1>
            <p>Completa el formulario para registrarte</p>
        </div>

        <?php if (!empty($errores)): ?>
            <div class="mensaje-error">
                <strong>❌ Errores encontrados:</strong>
                <ul style="margin: 10px 0 0 20px;">
                    <?php foreach ($errores as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="registro.php" id="formRegistro">
            
            <!-- Información de la Cuenta -->
            <h3 style="color: #667eea; margin-bottom: 20px;">🔐 Información de Acceso</h3>
            
            <div class="form-group">
                <label for="usuario">👤 Nombre de Usuario: <span class="requerido">*</span></label>
                <input 
                    type="text" 
                    id="usuario" 
                    name="usuario" 
                    placeholder="Ej: juan.perez"
                    required
                    minlength="4"
                    pattern="[a-zA-Z0-9._]+"
                    value="<?php echo isset($_POST['usuario']) ? htmlspecialchars($_POST['usuario']) : ''; ?>">
                <small>Mínimo 4 caracteres. Solo letras, números, puntos y guiones bajos</small>
            </div>

            <div class="form-group">
                <label for="email">📧 Correo Electrónico: <span class="requerido">*</span></label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    placeholder="Ej: usuario@ejemplo.com"
                    required
                    value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="password">🔑 Contraseña: <span class="requerido">*</span></label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        placeholder="Mínimo 8 caracteres"
                        required
                        minlength="8">
                    <div id="passwordStrength" class="password-strength"></div>
                </div>

                <div class="form-group">
                    <label for="confirm_password">🔑 Confirmar Contraseña: <span class="requerido">*</span></label>
                    <input 
                        type="password" 
                        id="confirm_password" 
                        name="confirm_password" 
                        placeholder="Repite tu contraseña"
                        required
                        minlength="8">
                </div>
            </div>

            <div class="requisitos">
                <strong>📋 Requisitos de la contraseña:</strong>
                <ul id="passwordRequirements">
                    <li id="req-length" class="requisito-pendiente">Mínimo 8 caracteres</li>
                    <li id="req-upper" class="requisito-pendiente">Una letra mayúscula</li>
                    <li id="req-lower" class="requisito-pendiente">Una letra minúscula</li>
                    <li id="req-number" class="requisito-pendiente">Un número</li>
                </ul>
            </div>

            <!-- Información Personal -->
            <h3 style="color: #667eea; margin: 30px 0 20px;">👨‍💼 Información Personal</h3>

            <div class="form-group">
                <label for="nombre_completo">📝 Nombre Completo: <span class="requerido">*</span></label>
                <input 
                    type="text" 
                    id="nombre_completo" 
                    name="nombre_completo" 
                    placeholder="Ej: Juan Pérez García"
                    required
                    value="<?php echo isset($_POST['nombre_completo']) ? htmlspecialchars($_POST['nombre_completo']) : ''; ?>">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="nombre">👤 Nombre: <span class="requerido">*</span></label>
                    <input 
                        type="text" 
                        id="nombre" 
                        name="nombre" 
                        placeholder="Ej: Juan"
                        required
                        value="<?php echo isset($_POST['nombre']) ? htmlspecialchars($_POST['nombre']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="edad">🎂 Edad: <span class="requerido">*</span></label>
                    <input 
                        type="number" 
                        id="edad" 
                        name="edad" 
                        placeholder="Ej: 25"
                        required
                        min="1"
                        max="120"
                        value="<?php echo isset($_POST['edad']) ? htmlspecialchars($_POST['edad']) : ''; ?>">
                </div>
            </div>

            <button type="submit" name="registro" class="btn-primary" style="margin-top: 20px;">
                ✅ Crear Cuenta
            </button>
        </form>

        <div class="registro-link">
            <p>¿Ya tienes una cuenta? <a href="login.php">Inicia sesión aquí</a></p>
        </div>
    </div>

    <script>
        // Validación de contraseña en tiempo real
        const passwordInput = document.getElementById('password');
        const confirmPasswordInput = document.getElementById('confirm_password');
        const strengthDiv = document.getElementById('passwordStrength');

        passwordInput.addEventListener('input', function() {
            const password = this.value;
            let strength = 0;
            let message = '';
            let className = '';

            // Verificar requisitos
            const hasLength = password.length >= 8;
            const hasUpper = /[A-Z]/.test(password);
            const hasLower = /[a-z]/.test(password);
            const hasNumber = /[0-9]/.test(password);

            // Actualizar visualización de requisitos
            document.getElementById('req-length').className = hasLength ? 'requisito-cumplido' : 'requisito-pendiente';
            document.getElementById('req-upper').className = hasUpper ? 'requisito-cumplido' : 'requisito-pendiente';
            document.getElementById('req-lower').className = hasLower ? 'requisito-cumplido' : 'requisito-pendiente';
            document.getElementById('req-number').className = hasNumber ? 'requisito-cumplido' : 'requisito-pendiente';

            // Calcular fuerza
            if (hasLength) strength++;
            if (hasUpper) strength++;
            if (hasLower) strength++;
            if (hasNumber) strength++;

            // Mensaje de fuerza
            if (password.length === 0) {
                message = '';
            } else if (strength < 2) {
                message = '❌ Débil';
                className = 'strength-weak';
            } else if (strength < 4) {
                message = '⚠️ Media';
                className = 'strength-medium';
            } else {
                message = '✅ Fuerte';
                className = 'strength-strong';
            }

            strengthDiv.textContent = message;
            strengthDiv.className = 'password-strength ' + className;
        });

        // Validar que las contraseñas coincidan
        document.getElementById('formRegistro').addEventListener('submit', function(e) {
            const password = passwordInput.value;
            const confirmPassword = confirmPasswordInput.value;

            if (password !== confirmPassword) {
                e.preventDefault();
                alert('❌ Las contraseñas no coinciden');
                confirmPasswordInput.focus();
                return false;
            }

            // Validar requisitos mínimos
            if (password.length < 8 || !/[A-Z]/.test(password) || 
                !/[a-z]/.test(password) || !/[0-9]/.test(password)) {
                e.preventDefault();
                alert('❌ La contraseña no cumple con todos los requisitos');
                passwordInput.focus();
                return false;
            }
        });

        // Auto-llenar nombre completo desde nombre de usuario
        document.getElementById('usuario').addEventListener('blur', function() {
            const nombreCompletoInput = document.getElementById('nombre_completo');
            if (nombreCompletoInput.value === '') {
                const usuario = this.value;
                // Convertir juan.perez a Juan Perez
                const palabras = usuario.split(/[._]/).map(palabra => 
                    palabra.charAt(0).toUpperCase() + palabra.slice(1)
                );
                nombreCompletoInput.value = palabras.join(' ');
            }
        });
    </script>
</body>
</html>
<?php
$conexion->close();
?>