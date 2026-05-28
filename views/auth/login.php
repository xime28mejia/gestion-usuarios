<?php require_once __DIR__ . '/../layout/header.php'; ?>
<div class="form-container">
    <h2>Iniciar Sesión</h2>
    <form action="index.php?controller=auth&action=login" method="POST">
        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Contraseña:</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit">Ingresar</button>
    </form>
    <p>¿No tienes cuenta? <a href="index.php?controller=auth&action=showRegister">Regístrate aquí</a></p>
</div>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>