<?php
session_start();

if(!isset($_SESSION['admin'])) {
    header("Location: login.php");
}
?>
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

$sqlGrafica = "SELECT nombre, glucosa FROM pacientes";

$resultGrafica = mysqli_query($conn, $sqlGrafica);

$nombres = [];
$glucosas = [];

while($fila = mysqli_fetch_assoc($resultGrafica)) {

    $nombres[] = $fila['nombre'];
    $glucosas[] = $fila['glucosa'];

}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Inteligente de Salud</title>

    <link rel="stylesheet" href="style.css">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<header>
    <h1>Sistema Inteligente de Monitoreo y Análisis en Salud</h1>
    <p>Edge Computing + Inteligencia Artificial</p>
</header>

<nav>
    <a href="#inicio">Inicio</a>
    <a href="#registro">Registro</a>
    <a href="#dashboard">Dashboard</a>
    <a href="#alertas">Alertas</a>

    <a href="logout.php" class="logout-btn">
        Cerrar sesión
    </a>
</nav>
<section id="inicio" class="hero">
    <div class="hero-content">
        <h2>Monitoreo Inteligente de Pacientes</h2>
        <p>
            Plataforma médica basada en Edge Computing para análisis de signos vitales,
            alertas tempranas y apoyo a decisiones médicas.
        </p>
    </div>
</section>
<section id="registro" class="card-section">

    <div class="card form-card">
        <h2>Registro de Paciente</h2>

        <form action="guardar_paciente.php" method="POST">

            <input type="text" name="nombre" placeholder="Nombre del paciente" required>

            <input type="number" name="edad" placeholder="Edad" required>

            <input type="number" name="glucosa" placeholder="Nivel de glucosa" required>

            <input type="number" name="presion" placeholder="Presión arterial" required>

            <input type="number" name="imc" placeholder="IMC" step="0.1" required>

            <button type="submit">Guardar Paciente</button>

        </form>
    </div>

</section>
<?php

// TOTAL PACIENTES
$sqlPacientes = "SELECT COUNT(*) as total FROM pacientes";
$resultPacientes = mysqli_query($conn, $sqlPacientes);
$totalPacientes = mysqli_fetch_assoc($resultPacientes);


// ALERTAS ACTIVAS (presión > 140)
$sqlAlertas = "SELECT COUNT(*) as alertas FROM pacientes WHERE presion > 140";
$resultAlertas = mysqli_query($conn, $sqlAlertas);
$totalAlertas = mysqli_fetch_assoc($resultAlertas);


// RIESGO ALTO (glucosa > 180)
$sqlRiesgo = "SELECT COUNT(*) as riesgo FROM pacientes WHERE glucosa > 180";
$resultRiesgo = mysqli_query($conn, $sqlRiesgo);
$totalRiesgo = mysqli_fetch_assoc($resultRiesgo);

?>
<section id="dashboard" class="dashboard">

    <div class="card stat-card">
        <h3>Pacientes</h3>
        <p><?php echo $totalPacientes['total']; ?></p>
    </div>

    <div class="card stat-card">
        <h3>Alertas Activas</h3>
        <p><?php echo $totalAlertas['alertas']; ?></p>
    </div>

    <div class="card stat-card">
        <h3>Riesgo Alto</h3>
        <p><?php echo $totalRiesgo['riesgo']; ?></p>
    </div>

</section>
<section class="charts-section">

    <div class="card chart-card">
        <h2>Monitoreo de Glucosa</h2>
        <canvas id="glucoseChart"></canvas>
    </div>

</section>

<section id="alertas" class="alerts-section">

<?php

// ALERTAS DE GLUCOSA
$sqlGlucosa = "SELECT nombre, glucosa 
FROM pacientes 
WHERE glucosa > 180";

$resultGlucosa = mysqli_query($conn, $sqlGlucosa);

while($paciente = mysqli_fetch_assoc($resultGlucosa)) {

    echo "

    <div class='card alert-card danger'>

        <h3>⚠ Riesgo Alto Detectado</h3>

        <p>
            <strong>{$paciente['nombre']}</strong>
            presenta glucosa crítica:
            <strong>{$paciente['glucosa']} mg/dL</strong>
        </p>

    </div>

    ";

}


// ALERTAS DE PRESIÓN
$sqlPresion = "SELECT nombre, presion 
FROM pacientes 
WHERE presion > 140";

$resultPresion = mysqli_query($conn, $sqlPresion);

while($paciente = mysqli_fetch_assoc($resultPresion)) {

    echo "

    <div class='card alert-card warning'>

        <h3>⚠ Presión Alta</h3>

        <p>
            <strong>{$paciente['nombre']}</strong>
            presenta presión elevada:
            <strong>{$paciente['presion']} mmHg</strong>
        </p>

    </div>

    ";

}

?>

</section>
<footer>
    <p>
        Proyecto de Ingeniería I - UNAD <br>
        Fabian Anibal Ortiz Villada <br>
        Meliza Alejandra Guerra Quiñonez
    </p>
</footer>
<script>

const nombresPacientes = <?php echo json_encode($nombres); ?>;

const glucosaPacientes = <?php echo json_encode($glucosas); ?>;

</script>

<script src="script.js"></script>

</body>
</html>