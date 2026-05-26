<?php
/*
|--------------------------------------------------------------------------
| Proyecto de Ingeniería I
|--------------------------------------------------------------------------
| Sistema Inteligente de Monitoreo y Análisis en Salud
| Universidad Nacional Abierta y a Distancia - UNAD
|
| Estudiante: Fabian Anibal Ortiz Villada
| Curso: Proyecto de Ingeniería I
| Fecha: 6/05/2026
|
| Descripción:
| Prototipo web desarrollado para el monitoreo de pacientes,
| análisis de signos vitales, alertas tempranas y visualización
| médica utilizando tecnologías web, PHP, MySQL y conceptos
| de Edge Computing e Inteligencia Artificial.
|--------------------------------------------------------------------------
*/
include 'config.php';

$nombre = $_POST['nombre'];
$edad = $_POST['edad'];
$glucosa = $_POST['glucosa'];
$presion = $_POST['presion'];
$imc = $_POST['imc'];

$sql = "INSERT INTO pacientes(nombre, edad, glucosa, presion, imc)
VALUES('$nombre','$edad','$glucosa','$presion','$imc')";

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Guardando Paciente</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family: Arial, sans-serif;
        }

        body{
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:linear-gradient(135deg,#0f4c81,#1a73e8);
        }

        .message-box{
            background:white;
            padding:40px;
            border-radius:20px;
            box-shadow:0 10px 30px rgba(0,0,0,0.2);
            text-align:center;
            width:400px;
            animation:fadeIn 0.8s ease;
        }

        .icon{
            font-size:70px;
            margin-bottom:20px;
        }

        .success{
            color:#28a745;
        }

        .error{
            color:#dc3545;
        }

        h1{
            margin-bottom:15px;
            color:#333;
        }

        p{
            color:#666;
            margin-bottom:20px;
        }

        .loader{
            width:50px;
            height:50px;
            border:5px solid #ddd;
            border-top:5px solid #1a73e8;
            border-radius:50%;
            margin:auto;
            animation:spin 1s linear infinite;
        }

        @keyframes spin{
            100%{
                transform:rotate(360deg);
            }
        }

        @keyframes fadeIn{
            from{
                opacity:0;
                transform:translateY(20px);
            }
            to{
                opacity:1;
                transform:translateY(0);
            }
        }

    </style>

</head>
<body>

<div class="message-box">

<?php

if(mysqli_query($conn, $sql)) {

    echo "
        <div class='icon success'>✔</div>
        <h1>Paciente guardado</h1>
        <p>La información fue registrada correctamente.</p>
        <div class='loader'></div>
    ";

} else {

    echo "
        <div class='icon error'>✖</div>
        <h1>Error</h1>
        <p>No se pudo guardar el paciente.</p>
    ";

}

?>

</div>

<script>

setTimeout(() => {

    window.location.href = 'index.php';

}, 3000);

</script>

</body>
</html>