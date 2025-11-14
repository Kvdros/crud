<?php
/**
 * ARCHIVO: crear.php (ACTUALIZADO CON AUTENTICACIÓN)
 * DESCRIPCIÓN: Formulario para CREAR (CREATE) nuevos usuarios
 * ACTIVIDAD 1: Crear Registros
 */

// Verificar sesión
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php?error=Debes iniciar sesión");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>➕ Crear Nuevo Usuario</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>➕ Agregar Nuevo Usuario</h1>
            <p class="subtitulo">ACTIVIDAD 1: Crear Registros (CREATE)</p>
        </header>

        <div class="formulario-contenedor">
            <form method="POST" action="guardar.php" class="formulario">
                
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
                        placeholder="Ej: 25"
                        required
                        min="1"
                        max="120">
                    <small>Debe estar entre 1 y 120 años</small>
                </div>

                <!-- Nota informativa -->
                <div class="nota-info">
                    ℹ️ <strong>Nota:</strong> La fecha de registro se asignará automáticamente.
                </div>

                <!-- Botones -->
                <div class="botones-form">
                    <button type="submit" class="btn-primary">
                        💾 Guardar Usuario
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
                <li>Completa todos los campos marcados con <span class="requerido">*</span></li>
                <li>Asegúrate de que el correo sea válido</li>
                <li>La edad debe ser un número entre 1 y 120</li>
                <li>Haz clic en "Guardar Usuario" para completar el registro</li>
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
            const correo = document.getElementById('correo').value.trim();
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