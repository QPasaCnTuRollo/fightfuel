<?php
session_start();

if (!isset($_SESSION['email'])) {
    header('Location: iniciosesion.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tus datos fisicos - FightFuel</title>
    <link rel="stylesheet" href="inicio.css">
    <link rel="stylesheet" href="cargando.css">
    <link rel="stylesheet" href="animaciones.css">
</head>
<body>
    <div id="overlay-carga" class="overlay-carga">
        <div class="contenedor-logo-carga">
            <div class="halo-carga"></div>
            <div class="anillo-carga"></div>
            <div class="anillo-medio"></div>
            <div class="anillo-interno"></div>
            <img src="LOGO.png" alt="Cargando" class="logo-carga">
        </div>
        <p class="texto-carga">Preparando tu plan</p>
        <div class="barra-carga">
            <div class="barra-carga-relleno"></div>
        </div>
        <p class="subtexto-carga">SISTEMA FIGHTFUEL v1.0</p>
    </div>

    <div class="caja-login">
        <div class="logo-redondo">
            <img src="LOGO.png" alt="Logo">
        </div>

        <h2>TUS DATOS FISICOS</h2>
        <p style="color:#aaa; font-size:0.9em; margin-bottom:15px;">
            Necesitamos estos datos para generar tu plan de guerrero.
        </p>

        <form method="POST" action="Procesadatos.php">

            <label for="peso">Peso (kg)</label>
            <input type="number" step="0.1" id="peso" name="peso" min="1" required>

            <label for="altura">Altura (cm)</label>
            <input type="number" id="altura" name="altura" min="1" required>

            <label for="actividad">Nivel de actividad</label>
            <select id="actividad" name="actividad" required>
                <option value="Sedentario">Sedentario</option>
                <option value="Moderado">Moderado</option>
                <option value="Avanzado">Avanzado</option>
            </select>

            <label for="objetivo">Objetivo</label>
            <select id="objetivo" name="objetivo" required>
                <option value="Definicion">Definicion (perder grasa)</option>
                <option value="Volumen">Volumen (ganar masa)</option>
                <option value="Fuerza">Fuerza / Mantenimiento</option>
            </select>

            <button type="submit" class="boton-rojo">CALCULAR MI PLAN</button>
        </form>
    </div>

    <script src="cargando.js"></script>
</body>
</html>
