<?php
session_start();

if(isset($_SESSION['admin'])) {
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login Administrador</title>

    <link rel="stylesheet" href="auth.css">
</head>
<body>

<div class="login-container">

    <div class="login-card">

        <h1>Administrador</h1>

        <p>Sistema Inteligente de Salud</p>

        <form action="validar_login.php" method="POST">

            <input type="text"
                   name="usuario"
                   placeholder="Usuario"
                   required>

            <input type="password"
                   name="password"
                   placeholder="Contraseña"
                   required>

            <button type="submit">
                Iniciar Sesión
            </button>

        </form>

    </div>

</div>

<script src="auth.js"></script>

</body>
</html>