<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gestión de Usuarios</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="container">
    <?php if (isset($_SESSION['user_id'])): ?>
    <nav>
        <a href="index.php?controller=usuario&action=perfil">Mi Perfil</a>
        <?php if ($_SESSION['user_rol'] === 'admin'): ?>
            <a href="index.php?controller=usuario&action=index">Lista de Usuarios</a>
            <a href="index.php?controller=usuario&action=create">Crear Usuario</a>
        <?php endif; ?>
        <a href="index.php?controller=usuario&action=changePassword">Cambiar Contraseña</a>
        <a href="index.php?controller=auth&action=logout">Cerrar Sesión</a>
    </nav>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['flash_success'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars($_SESSION['flash_success']) ?></div>
        <?php unset($_SESSION['flash_success']); ?>
    <?php endif; ?>
    <?php if (isset($_SESSION['flash_error'])): ?>
        <div class="alert alert-error"><?= htmlspecialchars($_SESSION['flash_error']) ?></div>
        <?php unset($_SESSION['flash_error']); ?>
    <?php endif; ?>
    <?php if (isset($_SESSION['flash_errors']) && is_array($_SESSION['flash_errors'])): ?>
        <div class="alert alert-error">
            <ul>
            <?php foreach ($_SESSION['flash_errors'] as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
            </ul>
        </div>
        <?php unset($_SESSION['flash_errors']); ?>
    <?php endif; ?>