<?php
/**
 * ARCHIVO: editar.php (ACTUALIZADO CON AUTENTICACIÓN)
 * DESCRIPCIÓN: Formulario para ACTUALIZAR (UPDATE) usuarios existentes
 * ACTIVIDAD 3: Actualizar Registros
 */

// Verificar sesión
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php?error=Debes iniciar sesión");
    exit();
}

include 'conexion.php';

// Verificar que se recibió un ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php?error=" . urlencode("ID de usuario no especificado"));
    exit();
}

$id = intval($_GET['id']);

// Consultar los datos del usuario
$sql = "SELECT * FROM usuarios WHERE id = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();

// Verificar si el usuario existe
if ($resultado->num_rows == 0) {
    header("Location: index.php?error=" . urlencode("Usuario no encontrado"));
    exit();
}

$usuario = $resultado->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>✏️ Editar Usuario</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>✏️ Editar Usuario</h1>
            <p class="subtitulo">ACTIVIDAD 3: Actualizar Registros (UPDATE)</p>
        </header>

        <!-- Mostrar mensaje de error si existe -->
        <?php if(isset($_GET['error'])): ?>
            <div class="mensaje-error">
                ❌ <?php echo htmlspecialchars($_GET['error']); ?>
            </div>
        <?php endif; ?>

        <!-- Información del usuario -->
        <div class="info-usuario">
            <p><strong>Editando:</strong> <?php echo htmlspecialchars($usuario['nombre']); ?></p>
            <p><strong>ID:</strong> <?php echo $usuario['id']; ?></p>
        </div>

        <div class="formulario-contenedor">
            <form method="POST" action="actualizar.php" class="formulario">
                
                <!-- Campo oculto con el ID -->
                <input type="hidden" name="id" value="<?php echo $usuario['id']; ?>">

                <!-- Campo Nombre -->
                <div class="form-group">
                    <label for="nombre">
                        👤 Nombre Completo:
                        <span class="requerido">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="nombre"
                        name="nombre" 
                        value="<?php echo htmlspecialchars($usuario['nombre']); ?>"
                        placeholder="Ej: Juan Pérez García"
                        required
                        minlength="3"
                        maxlength="100">
                    <small>Mínimo 3 caracteres</small>
                </div>

                <!-- Campo Correo -->
                <div class="form-group">
                    <label for="correo">
                        📧 Correo Electrónico:
                        <span class="requerido">*</span>
                    </label>
                    <input 
                        type="email" 
                        id="correo"
                        name="correo" 
                        value="<?php echo htmlspecialchars($usuario['correo']); ?>"
                        placeholder="Ej: juan.perez@ejemplo.com"
                        required
                        maxlength="100">
                    <small>Debe ser un correo válido</small>
                </div>

                <!-- Campo Edad -->
                <div class="form-group">
                    <label for="edad">
                        🎂 Edad:
                        <span class="requerido">*</span>
                    </label>
                    <input 
                        type="number" 
                        id="edad"
                        name="edad" 
                        value="<?php echo $usuario['edad']; ?>"
                        placeholder="Ej: 25"
                        required
                        min="1"
                        max="120">
                    <small>Debe estar entre 1 y 120 años</small>
                </div>

                <!-- Información de fecha -->
                <div class="nota-info">
                    📅 <strong>Fecha de registro original:</strong> 
                    <?php echo date('d/m/Y', strtotime($usuario['fecha_registro'])); ?>
                    <br>
                    <small>Esta fecha no se modificará</small>
                </div>

                <!-- Botones -->
                <div class="botones-form">
                    <button type="submit" class="btn-primary">
                        💾 Guardar Cambios
                    </button>
                    <a href="index.php" class="btn-secundario">
                        ❌ Cancelar
                    </a>
                </div>

            </form>
        </div>

        <!-- Instrucciones -->
        <div class="instrucciones">
            <h3>📝 Instrucciones:</h3>
            <ol>
                <li>Modifica los campos que desees actualizar</li>
                <li>Todos los campos marcados con <span class="requerido">*</span> son obligatorios</li>
                <li>Haz clic en "Guardar Cambios" para actualizar la información</li>
                <li>Si no deseas hacer cambios, haz clic en "Cancelar"</li>
            </ol>
        </div>

        <footer>
            <p><a href="index.php">← Volver al listado</a></p>
        </footer>
    </div>

    <script>
        // Validación adicional en el cliente
        document.querySelector('.formulario').addEventListener('submit', function(e) {
            const nombre = document.getElementById('nombre').value.trim();
            const edad = parseInt(document.getElementById('edad').value);

            if (nombre.length < 3) {
                alert('⚠️ El nombre debe tener al menos 3 caracteres');
                e.preventDefault();
                return false;
            }

            if (edad < 1 || edad > 120) {
                alert('⚠️ La edad debe estar entre 1 y 120 años');
                e.preventDefault();
                return false;
            }
        });
    </script>
</body>
</html>
<?php
$conexion->close();
?>