<?php
/**
 * ARCHIVO: index.php (CORREGIDO)
 * DESCRIPCIÓN: Página principal CON autenticación - SIN bucle de redirección
 * INSTRUCCIONES:
 * 1. REEMPLAZA completamente tu index.php actual con este archivo
 * 2. Este archivo verifica sesión correctamente
 */

// Iniciar sesión
session_start();

// Verificar si el usuario está logueado
if (!isset($_SESSION['usuario_id'])) {
    // NO está logueado, redirigir al login
    header("Location: login.php");
    exit();
}

// Si llegó aquí, SÍ está logueado
include 'conexion.php';

// Obtener información del usuario logueado
$usuario_logueado = $_SESSION['usuario'];
$nombre_completo = $_SESSION['nombre_completo'];
$rol = $_SESSION['rol'];

// Actualizar última actividad
$_SESSION['ultima_actividad'] = time();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📋 Gestión de Usuarios - CRUD</title>
    <link rel="stylesheet" href="estilo.css">
    <style>
        /* Barra de usuario */
        .user-bar {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: -30px -30px 30px -30px;
            border-radius: 15px 15px 0 0;
            flex-wrap: wrap;
            gap: 15px;
        }
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .user-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: #667eea;
            font-weight: bold;
        }
        .user-details h3 {
            margin: 0;
            font-size: 18px;
        }
        .user-details p {
            margin: 0;
            font-size: 14px;
            opacity: 0.9;
        }
        .user-role {
            background: rgba(255,255,255,0.2);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
            margin-left: 10px;
        }
        .btn-logout {
            background: rgba(255,255,255,0.2);
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 8px;
            border: 2px solid white;
            font-weight: bold;
            transition: all 0.3s;
        }
        .btn-logout:hover {
            background: white;
            color: #667eea;
        }
        .estadisticas-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }
        .stat-card h3 {
            margin: 0;
            font-size: 36px;
            font-weight: bold;
        }
        .stat-card p {
            margin: 5px 0 0 0;
            opacity: 0.9;
            font-size: 14px;
        }
        @media (max-width: 768px) {
            .user-bar {
                padding: 15px;
            }
            .user-avatar {
                width: 40px;
                height: 40px;
                font-size: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Barra de Usuario -->
        <div class="user-bar">
            <div class="user-info">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($nombre_completo, 0, 1)); ?>
                </div>
                <div class="user-details">
                    <h3><?php echo htmlspecialchars($nombre_completo); ?></h3>
                    <p>
                        @<?php echo htmlspecialchars($usuario_logueado); ?>
                        <span class="user-role">
                            <?php 
                            if ($rol == 'admin') echo '👑 Administrador';
                            elseif ($rol == 'moderador') echo '⚡ Moderador';
                            else echo '👤 Usuario';
                            ?>
                        </span>
                    </p>
                </div>
            </div>
            <a href="logout.php" class="btn-logout" onclick="return confirm('¿Cerrar sesión?')">
                🚪 Cerrar Sesión
            </a>
        </div>

        <header>
            <h1>📋 Sistema de Gestión de Usuarios</h1>
            <p class="subtitulo">CRUD Completo con Autenticación</p>
        </header>

        <!-- Mensaje de éxito/error -->
        <?php if(isset($_GET['mensaje'])): ?>
            <div class="mensaje-exito">
                ✅ <?php echo htmlspecialchars($_GET['mensaje']); ?>
            </div>
        <?php endif; ?>

        <?php if(isset($_GET['error'])): ?>
            <div class="mensaje-error">
                ❌ <?php echo htmlspecialchars($_GET['error']); ?>
            </div>
        <?php endif; ?>

        <!-- Estadísticas -->
        <?php
        $sql_total = "SELECT COUNT(*) as total FROM usuarios";
        $resultado_total = $conexion->query($sql_total);
        $total_usuarios = $resultado_total->fetch_assoc()['total'];

        $sql_hoy = "SELECT COUNT(*) as total FROM usuarios WHERE fecha_registro = CURDATE()";
        $resultado_hoy = $conexion->query($sql_hoy);
        $registros_hoy = $resultado_hoy->fetch_assoc()['total'];

        $sql_activos = "SELECT COUNT(*) as total FROM cuentas WHERE activo = 1";
        $resultado_activos = $conexion->query($sql_activos);
        $cuentas_activas = $resultado_activos->fetch_assoc()['total'];
        ?>

        <div class="estadisticas-cards">
            <div class="stat-card">
                <h3><?php echo $total_usuarios; ?></h3>
                <p>👥 Total Usuarios</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $registros_hoy; ?></h3>
                <p>📅 Registros Hoy</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $cuentas_activas; ?></h3>
                <p>✅ Cuentas Activas</p>
            </div>
        </div>

        <!-- Botón para crear nuevo usuario -->
        <div class="acciones">
            <a href="crear.php" class="btn-primary">
                ➕ Agregar Nuevo Usuario
            </a>
        </div>

        <!-- Tabla de usuarios -->
        <div class="tabla-contenedor">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Usuario</th>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Edad</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th>Fecha Registro</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Consultar usuarios con sus cuentas
                    $sql = "SELECT 
                                u.id,
                                u.nombre,
                                u.correo,
                                u.edad,
                                u.fecha_registro,
                                c.usuario,
                                c.rol,
                                c.activo,
                                c.ultimo_login
                            FROM usuarios u
                            LEFT JOIN cuentas c ON u.cuenta_id = c.id
                            ORDER BY u.id DESC";
                    $resultado = $conexion->query($sql);

                    if ($resultado->num_rows > 0) {
                        while ($usuario = $resultado->fetch_assoc()):
                    ?>
                    <tr>
                        <td><?php echo $usuario['id']; ?></td>
                        <td>
                            <strong>@<?php echo htmlspecialchars($usuario['usuario'] ?? 'N/A'); ?></strong>
                        </td>
                        <td><?php echo htmlspecialchars($usuario['nombre']); ?></td>
                        <td><?php echo htmlspecialchars($usuario['correo']); ?></td>
                        <td><?php echo $usuario['edad']; ?> años</td>
                        <td>
                            <?php 
                            $rol_usuario = $usuario['rol'] ?? 'usuario';
                            if ($rol_usuario == 'admin') echo '👑 Admin';
                            elseif ($rol_usuario == 'moderador') echo '⚡ Mod';
                            else echo '👤 Usuario';
                            ?>
                        </td>
                        <td>
                            <?php 
                            if ($usuario['activo'] == 1) {
                                echo '<span style="color: green; font-weight: bold;">✅ Activo</span>';
                            } else {
                                echo '<span style="color: red; font-weight: bold;">❌ Inactivo</span>';
                            }
                            ?>
                        </td>
                        <td><?php echo date('d/m/Y', strtotime($usuario['fecha_registro'])); ?></td>
                        <td class="acciones-tabla">
                            <a href="editar.php?id=<?php echo $usuario['id']; ?>" class="btn-editar" title="Editar usuario">
                                ✏️ Editar
                            </a>
                            <a href="eliminar.php?id=<?php echo $usuario['id']; ?>" 
                               class="btn-eliminar" 
                               onclick="return confirm('⚠️ ¿Estás seguro de eliminar a <?php echo htmlspecialchars($usuario['nombre']); ?>?\n\nEsta acción no se puede deshacer.')"
                               title="Eliminar usuario">
                                🗑️ Eliminar
                            </a>
                        </td>
                    </tr>
                    <?php 
                        endwhile;
                    } else {
                        echo '<tr><td colspan="9" class="sin-datos">
                                📭 No hay usuarios registrados. 
                                <br><a href="crear.php">Crea el primero aquí</a>
                              </td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <!-- Estadísticas adicionales -->
        <div class="estadisticas">
            <p>
                <strong>Total de usuarios:</strong> <?php echo $resultado->num_rows; ?> |
                <strong>Sesión:</strong> <?php echo htmlspecialchars($nombre_completo); ?> (<?php echo ucfirst($rol); ?>) |
                <strong>Hora:</strong> <?php echo date('d/m/Y H:i:s'); ?>
            </p>
        </div>

        <footer>
            <p>Sistema CRUD con Autenticación | <a href="logout.php" style="color: #667eea;">Cerrar Sesión</a></p>
        </footer>
    </div>

    <script>
        // Auto-ocultar mensajes después de 5 segundos
        setTimeout(function() {
            const mensajes = document.querySelectorAll('.mensaje-exito, .mensaje-error');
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