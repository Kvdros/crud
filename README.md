# 📚 Sistema CRUD - Gestión de Usuarios

**Tercer Parcial - Construye Aplicaciones Web**  
**Docente:** Claudia Esther Domínguez Brígido

---

## 📋 Descripción del Proyecto

Sistema completo de gestión de usuarios con las 4 operaciones CRUD (Create, Read, Update, Delete) desarrollado en PHP y MySQL, diseñado para ejecutarse en entorno local usando XAMPP.

---

## 🎯 Actividades Implementadas

### ✅ Actividad 1: Crear Registros (CREATE)
- Formulario para agregar nuevos usuarios
- Validación de datos en cliente y servidor
- Archivos: `crear.php`, `guardar.php`

### ✅ Actividad 2: Leer Registros (READ)
- Tabla con listado de todos los usuarios
- Diseño responsive con CSS moderno
- Archivos: `index.php`, `estilo.css`

### ✅ Actividad 3: Actualizar Registros (UPDATE)
- Formulario para editar usuarios existentes
- Carga de datos actuales
- Archivos: `editar.php`, `actualizar.php`

### ✅ Actividad 4: Eliminar Registros (DELETE)
- Eliminación de usuarios con confirmación
- Mensajes de éxito/error
- Archivo: `eliminar.php`

---

## 📁 Estructura de Archivos

```
crud/
│
├── conexion.php       ← Conexión a la base de datos
├── index.php          ← Página principal (READ)
├── crear.php          ← Formulario crear usuario (CREATE)
├── guardar.php        ← Procesa creación
├── editar.php         ← Formulario editar usuario (UPDATE)
├── actualizar.php     ← Procesa actualización
├── eliminar.php       ← Elimina usuario (DELETE)
├── estilo.css         ← Estilos CSS
├── database.sql       ← Script de base de datos
└── README.md          ← Este archivo
```

---

## 🚀 Instalación Paso a Paso

### Paso 1: Requisitos Previos
- ✅ XAMPP instalado
- ✅ Navegador web moderno
- ✅ Editor de código (opcional)

### Paso 2: Descargar/Crear los Archivos
1. Crea una carpeta llamada `crud` en: `C:\xampp\htdocs\`
2. Copia todos los archivos PHP, CSS y SQL dentro de esta carpeta

### Paso 3: Crear la Base de Datos

**OPCIÓN A - Usando phpMyAdmin (Recomendado):**
1. Abre XAMPP Control Panel
2. Inicia **Apache** y **MySQL**
3. Abre tu navegador y ve a: `http://localhost/phpmyadmin`
4. Haz clic en la pestaña **"SQL"**
5. Abre el archivo `database.sql` con un editor de texto
6. Copia TODO el contenido
7. Pégalo en el área de texto de phpMyAdmin
8. Haz clic en **"Continuar"**
9. Deberías ver: ✅ "La consulta se ha ejecutado correctamente"

**OPCIÓN B - Importar el archivo:**
1. En phpMyAdmin, haz clic en **"Importar"**
2. Haz clic en **"Seleccionar archivo"**
3. Selecciona `database.sql`
4. Haz clic en **"Continuar"**

### Paso 4: Verificar la Instalación
1. En phpMyAdmin, verifica que exista la base de datos **"crud_usuarios"**
2. Haz clic en ella
3. Deberías ver la tabla **"usuarios"** con 10 registros de prueba

### Paso 5: Ejecutar la Aplicación
1. Asegúrate de que Apache y MySQL estén corriendo en XAMPP
2. Abre tu navegador
3. Ve a: `http://localhost/crud/index.php`
4. ¡Deberías ver la aplicación funcionando! 🎉

---

## 🖥️ Cómo Usar la Aplicación

### Ver Usuarios (READ)
- La página principal (`index.php`) muestra todos los usuarios en una tabla
- Puedes ver: ID, nombre, correo, edad y fecha de registro

### Crear Usuario (CREATE)
1. Haz clic en el botón **"➕ Agregar Nuevo Usuario"**
2. Completa el formulario:
   - Nombre (mínimo 3 caracteres)
   - Correo (debe ser válido)
   - Edad (entre 1 y 120 años)
3. Haz clic en **"💾 Guardar Usuario"**
4. Serás redirigido a la página principal con un mensaje de éxito

### Editar Usuario (UPDATE)
1. En la tabla de usuarios, haz clic en **"✏️ Editar"**
2. Modifica los campos que desees
3. Haz clic en **"💾 Guardar Cambios"**
4. Los datos se actualizarán

### Eliminar Usuario (DELETE)
1. En la tabla de usuarios, haz clic en **"🗑️ Eliminar"**
2. Confirma la eliminación en el diálogo
3. El usuario será eliminado permanentemente

---

## 🛠️ Características Técnicas

### Seguridad
- ✅ Uso de **Prepared Statements** para prevenir SQL Injection
- ✅ Validación de datos en cliente y servidor
- ✅ Protección contra XSS con `htmlspecialchars()`
- ✅ Verificación de correos duplicados

### Validaciones
- Campo nombre: mínimo 3 caracteres, máximo 100
- Campo correo: formato válido, único en la base de datos
- Campo edad: número entre 1 y 120
- Todos los campos son obligatorios

### Base de Datos
- Motor: **InnoDB** (soporta transacciones)
- Codificación: **UTF-8** (utf8mb4) - soporta emojis y caracteres especiales
- Índices en campos `correo` y `nombre` para búsquedas rápidas

### Diseño
- ✅ Interfaz moderna con gradientes y sombras
- ✅ Responsive (se adapta a móviles)
- ✅ Animaciones suaves
- ✅ Mensajes de éxito/error visibles

---

## 🔧 Solución de Problemas

### Error: "No se puede conectar a la base de datos"
**Solución:**
1. Verifica que MySQL esté corriendo en XAMPP
2. Verifica que la base de datos `crud_usuarios` exista
3. Revisa las credenciales en `conexion.php`

### Error: "Call to undefined function mysqli_connect()"
**Solución:**
1. Abre el archivo `C:\xampp\php\php.ini`
2. Busca la línea `;extension=mysqli`
3. Quita el punto y coma: `extension=mysqli`
4. Guarda y reinicia Apache en XAMPP

### La página muestra código PHP en lugar de ejecutarlo
**Solución:**
1. Asegúrate de acceder vía `http://localhost/crud/` (no abrir directamente el archivo)
2. Verifica que Apache esté corriendo
3. Verifica que los archivos tengan extensión `.php` (no `.txt`)

### Los estilos CSS no se aplican
**Solución:**
1. Verifica que `estilo.css` esté en la misma carpeta que los archivos PHP
2. Verifica que el nombre sea exacto: `estilo.css` (no `estilos.css`)
3. Presiona `Ctrl + F5` para recargar sin caché

---

## 📊 Estructura de la Base de Datos

### Tabla: usuarios

| Campo | Tipo | Descripción |
|-------|------|-------------|
| **id** | INT | Identificador único (auto-increment) |
| **nombre** | VARCHAR(100) | Nombre completo del usuario |
| **correo** | VARCHAR(100) | Correo electrónico (único) |
| **edad** | INT | Edad del usuario |
| **fecha_registro** | DATE | Fecha de registro |

### Restricciones
- ✅ `id`: PRIMARY KEY, AUTO_INCREMENT
- ✅ `correo`: UNIQUE (no se permiten duplicados)
- ✅ Todos los campos son NOT NULL (obligatorios)

---

## 📝 Checklist de Funcionalidad

Use este checklist para verificar que todo funciona:

- [ ] XAMPP instalado y funcionando
- [ ] Base de datos creada correctamente
- [ ] Tabla usuarios con 10 registros de prueba
- [ ] Página principal muestra los usuarios
- [ ] Se pueden crear nuevos usuarios
- [ ] Los datos se guardan correctamente
- [ ] Se pueden editar usuarios existentes
- [ ] Los cambios se reflejan en la base de datos
- [ ] Se pueden eliminar usuarios
- [ ] Aparece confirmación antes de eliminar
- [ ] Los estilos CSS se aplican correctamente
- [ ] No hay errores en la consola del navegador
- [ ] Los mensajes de éxito/error aparecen
- [ ] Las validaciones funcionan

---

## 🎓 Conceptos Aprendidos

Este proyecto te permite practicar:
- ✅ Conexión a bases de datos con MySQLi
- ✅ Operaciones CRUD completas
- ✅ Prepared Statements (seguridad)
- ✅ Validación de formularios
- ✅ Diseño responsive con CSS
- ✅ Mensajes de feedback al usuario
- ✅ Redirecciones en PHP
- ✅ Manejo de errores

---

## 📞 Soporte

Si tienes problemas:
1. Revisa la sección **"Solución de Problemas"**
2. Verifica los logs de error de Apache en: `C:\xampp\apache\logs\error.log`
3. Revisa los logs de MySQL en: `C:\xampp\mysql\data\mysql_error.log`
4. Consulta con tu docente

---

## 📄 Licencia

Este proyecto es material educativo para el curso **"Construye Aplicaciones Web"**.

---

## ✨ Próximos Pasos

Después de completar este proyecto local, las siguientes actividades son:

### Actividad 5: Oracle Cloud
- Crear cuenta en Oracle Cloud
- Configurar máquina virtual con Ubuntu

### Actividad 6: Instalación LAMP
- Instalar Apache, MySQL y PHP en el servidor

### Actividad 7: Dominio
- Registrar dominio gratuito
- Configurar DNS

### Actividad 8: Migración
- Exportar base de datos local
- Importar en servidor remoto

### Actividad 9: Despliegue
- Subir archivos al servidor
- Validar funcionamiento

### Actividad 10: Laravel
- Instalar Laravel
- Crear proyecto básico

---

**¡Felicidades por completar el CRUD local!** 🎉

Ahora estás listo para llevarlo a la nube y compartirlo con el mundo.

---

*Desarrollado para el Tercer Parcial | 2025*