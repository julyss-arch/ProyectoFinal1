<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Farmacia - Iniciar Sesión</title>
<link rel="stylesheet" href="assets/css/styles.css">
</head>

<body class="login-bg">

<div class="login-container">
    <div class="login-card">

        <h2 class="login-title">FARMACIA</h2>
        <p class="login-subtitle">Sistema de Gestión de Inventario</p>

        <?php if (isset($_GET['error'])): ?>
            <div class="login-error">❌ Usuario o contraseña incorrectos</div>
        <?php endif; ?>

        <form action="php/auth.php" method="POST" class="login-form">

            <label>Usuario</label>
            <input type="text" name="username" placeholder="Ingresa tu usuario" required>

            <label>Contraseña</label>
            <input type="password" name="password" placeholder="Ingresa tu contraseña" required>

            <button type="submit" class="btn-login">Ingresar</button>
        </form>

        <p class="login-footer">© 2025 Sistema Farmacéutico</p>
    </div>
</div>

</body>
</html>
