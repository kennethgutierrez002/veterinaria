<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Veterinaria Vida Animal</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="/veterinaria_w3/style.css">
</head>
<body>
<nav class="w3-bar w3-deep-purple w3-card">
    <a href="/veterinaria_w3/index.php" class="w3-bar-item w3-button w3-hover-purple"><b>🐾 Vida Animal</b></a>
    <a href="/veterinaria_w3/clientes/index.php" class="w3-bar-item w3-button">Clientes</a>
    <a href="/veterinaria_w3/mascotas/index.php" class="w3-bar-item w3-button">Mascotas</a>
    <a href="/veterinaria_w3/citas/index.php"
   class="w3-bar-item w3-button">
   Citas
</a>
    <a href="/veterinaria_w3/veterinarios/index.php" class="w3-bar-item w3-button">Veterinarios</a>
</nav>
<div class="contenido">
