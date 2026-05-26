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

$host = "localhost";
$user = "root";
$password = "1086926499";
$database = "salud_edge";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Error de conexión: " . mysqli_connect_error());
}

?>