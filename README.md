# Sistema de Gestión de Usuarios con Roles

## Instalación

1. Clonar el repositorio en `htdocs` (XAMPP) o `www` (WAMP)
2. Importar el archivo `database.sql` en phpMyAdmin (crea la base de datos `usuarios_mvc`)
3. Configurar la conexión en `config/Database.php` (usuario/contraseña de MySQL)
4. Asegurar que el servidor web apunte a la carpeta `public/`
5. Acceder a `http://localhost/gestion-usuarios/public/`

## Credenciales

- **Administrador**: admin@sistema.com / password
- **Usuario normal**: registrarse en la aplicación

## Características

- Login, logout y registro de usuarios
- CRUD completo de usuarios (solo administradores)
- Roles: admin (acceso total) y user (solo su perfil)
- Edición de perfil propio (nombre, email)
- Cambio de contraseña
- Validaciones y mensajes flash
- Diseño responsive

## Estructura MVC

- **Modelos**: Acceso a datos (PDO) y lógica de negocio
- **Vistas**: Plantillas PHP separadas (layout, auth, usuarios)
- **Controladores**: Reciben peticiones y cargan modelos/vistas
- **Middleware**: Verifica autenticación y roles
- **Front Controller**: Enrutamiento simple

## Seguridad

- Contraseñas encriptadas con bcrypt
- Prepared statements contra SQL injection
- Sanitización de salidas con `htmlspecialchars()`
- Protección de rutas por sesión y roles

## Capturas

### Login
![Login](screenshots/login.png)

### Registro
![Registro](screenshots/registro_usu.png)

### Lista de Usuarios
![Usuarios](screenshots/list_usuarios.png)

### Crear Usuario
![Nuevo Usuario](screenshots/new_usuario.png)

### Perfil
![Perfil](screenshots/perfil.png)

### Cambiar Contraseña
![Contraseña](screenshots/contrasenia.png)


