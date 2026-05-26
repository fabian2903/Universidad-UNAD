<?php
session_start();

$usuario = $_POST['usuario'];
$password = $_POST['password'];

if($usuario == "admin" && $password == "12345") {

    $_SESSION['admin'] = $usuario;

    header("Location: index.php");

} else {

    echo "
    <script>
        alert('Usuario o contraseña incorrectos');
        window.location='login.php';
    </script>
    ";
}
?>