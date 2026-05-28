<?php require_once __DIR__ . '/../layout/header.php'; ?>
<div class="form-container">
    <h2>Registro de Usuario</h2>
    <form action="index.php?controller=auth&action=register" method="POST">
        <div class="form-group">
            <label>Nombre:</label>
            <input type="text" name="nombre" required>
        </div>
        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Contraseña (mínimo 6 caracteres):</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit">Registrarse</button>
    </form>
    <p>¿Ya tienes cuenta? <a href="index.php?controller=auth&action=showLogin">Inicia sesión</a></p>
</div>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>