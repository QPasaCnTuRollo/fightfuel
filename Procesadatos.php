<?php
session_start();
require 'loginapp.php';

$conexion = mysqli_connect($db_hostname, $db_username, $db_password, $db_database, $db_port);

if (!$conexion) {
    die("Error de conexion: " . mysqli_connect_error());
}

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: Datos.php');
    exit();
}

if (!isset($_SESSION['email'])) {
    header('Location: iniciosesion.php');
    exit();
}

$email_usuario = $_SESSION['email'];

$peso      = (float) $_POST['peso'];
$altura    = (int)   $_POST['altura'];
$actividad = $_POST['actividad'];
$objetivo  = $_POST['objetivo'];

if ($peso <= 0 || $altura <= 0) {
    header('Location: Datos.php');
    exit();
}

$altura_metros = $altura / 100;
$imc = $peso / ($altura_metros * $altura_metros);

if ($imc < 18.5) {
    $estado_fisico = 'Bajo peso';
    $clase_estado  = 'estado-bajo';
} elseif ($imc < 25) {
    $estado_fisico = 'Peso normal';
    $clase_estado  = 'estado-normal';
} elseif ($imc < 30) {
    $estado_fisico = 'Sobrepeso';
    $clase_estado  = 'estado-sobre';
} else {
    $estado_fisico = 'Obesidad';
    $clase_estado  = 'estado-obeso';
}

$email_seguro = mysqli_real_escape_string($conexion, $email_usuario);
$consulta_usuario = "SELECT CodUsuario, genero, FechaNac FROM usuarios WHERE email = '$email_seguro'";
$resultado_usuario = mysqli_query($conexion, $consulta_usuario);
$datos_usuario = mysqli_fetch_assoc($resultado_usuario);

if ($datos_usuario == null) {
    header('Location: iniciosesion.php');
    exit();
}

$cod_usuario = $datos_usuario['CodUsuario'];
$genero      = $datos_usuario['genero'];
$fecha_nac   = $datos_usuario['FechaNac'];

$hoy = new DateTime();
$nacimiento = new DateTime($fecha_nac);
$edad = $hoy->diff($nacimiento)->y;

if ($genero == 'M') {
    $tmb = (10 * $peso) + (6.25 * $altura) - (5 * $edad) + 5;
} else {
    $tmb = (10 * $peso) + (6.25 * $altura) - (5 * $edad) - 161;
}

$factores = array(
    'Sedentario' => 1.2,
    'Moderado'   => 1.55,
    'Avanzado'   => 1.725
);
$calorias_mantenimiento = $tmb * $factores[$actividad];

if ($objetivo == 'Definicion') {
    $calorias_objetivo = $calorias_mantenimiento - 500;
} elseif ($objetivo == 'Volumen') {
    $calorias_objetivo = $calorias_mantenimiento + 500;
} else {
    $calorias_objetivo = $calorias_mantenimiento + 200;
}

$proteinas_gramos     = $peso * 2.2;
$grasas_gramos        = $peso * 1;
$carbohidratos_gramos = ($calorias_objetivo - ($proteinas_gramos * 4) - ($grasas_gramos * 9)) / 4;

$fecha_hoy = date('Y-m-d');
$consulta_comprobar = "SELECT CodUsuario FROM datos WHERE CodUsuario = '$cod_usuario'";
$resultado_comprobar = mysqli_query($conexion, $consulta_comprobar);

if (mysqli_num_rows($resultado_comprobar) > 0) {
    $consulta = "UPDATE datos
                 SET Peso = '$peso', Altura = '$altura', Actividad = '$actividad',
                     Objetivo = '$objetivo', Fecha = '$fecha_hoy'
                 WHERE CodUsuario = '$cod_usuario'";
} else {
    $consulta = "INSERT INTO datos (CodUsuario, Peso, Altura, Actividad, Objetivo, Fecha)
                 VALUES ('$cod_usuario', '$peso', '$altura', '$actividad', '$objetivo', '$fecha_hoy')";
}
mysqli_query($conexion, $consulta);

mysqli_close($conexion);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tu plan guerrero - FightFuel</title>
    <link rel="stylesheet" href="procesadatos.css">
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
        <p class="texto-carga">Calculando tu plan</p>
        <div class="barra-carga">
            <div class="barra-carga-relleno"></div>
        </div>
        <p class="subtexto-carga">SISTEMA FIGHTFUEL v1.0</p>
    </div>

    <div class="contenedor-plan">

        <h1>TU PLAN GUERRERO</h1>

        <div class="tarjeta-estado <?php echo $clase_estado; ?>">
            <h2>Estado: <?php echo $estado_fisico; ?></h2>
            <p class="imc">IMC: <?php echo number_format($imc, 1); ?></p>
        </div>

        <div class="tarjeta-calorias">
            <h2>Objetivo: <?php echo htmlspecialchars($objetivo); ?></h2>
            <div class="calorias-numero"><?php echo number_format($calorias_objetivo, 0); ?> kcal</div>
            <p class="actividad">Nivel de actividad: <?php echo htmlspecialchars($actividad); ?></p>
        </div>

        <h2 class="titulo-seccion">TUS MACROS DIARIOS</h2>
        <div class="rejilla-macros">
            <div class="tarjeta-macro proteinas">
                <h3>Proteinas</h3>
                <div class="valor"><?php echo number_format($proteinas_gramos, 0); ?>g</div>
                <p>Construye y recupera el musculo</p>
            </div>
            <div class="tarjeta-macro carbos">
                <h3>Carbohidratos</h3>
                <div class="valor"><?php echo number_format($carbohidratos_gramos, 0); ?>g</div>
                <p>Energia para entrenar</p>
            </div>
            <div class="tarjeta-macro grasas">
                <h3>Grasas</h3>
                <div class="valor"><?php echo number_format($grasas_gramos, 0); ?>g</div>
                <p>Salud hormonal</p>
            </div>
        </div>

        <div class="tips">
            <h3>Tips guerrero</h3>
            <ul>
                <li>Reparte los macros en 4-6 comidas al dia.</li>
                <li>Bebe al menos 3 litros de agua diarios.</li>
                <li>Duerme 7-8 horas para recuperar bien.</li>
                <li>Revisa tus resultados cada 2 semanas.</li>
            </ul>
        </div>

        <a href="principal.php?bienvenida=1" class="boton-entrar">ENTRAR AL OCTAGONO</a>

    </div>

    <script src="cargando.js"></script>
</body>
</html>
