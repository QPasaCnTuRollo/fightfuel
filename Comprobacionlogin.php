<?php
session_start();
require 'loginapp.php';

$conexion = mysqli_connect($db_hostname, $db_username, $db_password, $db_database, $db_port);

if (!$conexion) {
    die("Error de conexion: " . mysqli_connect_error());
}

$email = mysqli_real_escape_string($conexion, $_POST['email']);
$contrasena_introducida = $_POST['contrasenia'];

$contrasena_cifrada = md5($contrasena_introducida);

$consulta = "SELECT * FROM usuarios WHERE email = '$email' AND contrasenia = '$contrasena_cifrada'";
$resultado = mysqli_query($conexion, $consulta);

$correcto = false;
$nombre_usuario = "";
$es_admin = false;

if ($usuario = mysqli_fetch_assoc($resultado)) {

    $_SESSION['email']      = $usuario['email'];
    $_SESSION['nombre']     = $usuario['Nombre'];
    $_SESSION['rol']        = $usuario['rol'];
    $_SESSION['CodUsuario'] = $usuario['CodUsuario'];

    $correcto = true;
    $nombre_usuario = $usuario['Nombre'];

    if ($usuario['rol'] == 'admin') {
        $es_admin = true;
    }
}

mysqli_close($conexion);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesaje oficial - FightFuel</title>
    <link rel="stylesheet" href="comprobacion.css">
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
        <p class="texto-carga">Comprobando</p>
        <div class="barra-carga">
            <div class="barra-carga-relleno"></div>
        </div>
        <p class="subtexto-carga">SISTEMA FIGHTFUEL v1.0</p>
    </div>

    <main class="caja-resultado <?php echo $correcto ? 'resultado-ok' : 'resultado-ko'; ?>">

        <?php if ($correcto == true): ?>

            <h1>VICTORIA</h1>
            <h2>Peso correcto</h2>
            <p>Bienvenido, <strong><?php echo htmlspecialchars($nombre_usuario); ?></strong>. Has superado el pesaje.</p>

            <div class="botones">
                <?php if ($es_admin == true): ?>
                    <a href="paneladmin.php" class="boton-aceptar">PANEL ADMIN</a>
                <?php else: ?>
                    <a href="principal.php?bienvenida=1" class="boton-aceptar">¡VAMOS!</a>
                <?php endif; ?>
                <a href="iniciosesion.php" class="boton-volver">SALIR</a>
            </div>

        <?php else: ?>

            <h1>K.O.</h1>
            <h2>Has caido en la lona</h2>
            <p>Datos incorrectos. Vuelve a intentarlo.</p>

            <div class="botones">
                <a href="iniciosesion.php" class="boton-aceptar">REINTENTAR</a>
            </div>

        <?php endif; ?>

    </main>

    <script src="cargando.js"></script>
</body>
</html>
