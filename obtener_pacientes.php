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

$sql = "SELECT * FROM pacientes";
$result = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($result)) {

    echo "<div>";
    echo "<h3>" . $row['nombre'] . "</h3>";
    echo "<p>Glucosa: " . $row['glucosa'] . "</p>";
    echo "<p>Presión: " . $row['presion'] . "</p>";
    echo "</div>";
}
?>