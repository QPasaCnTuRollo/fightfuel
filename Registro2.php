<?php
session_start();
require 'loginapp.php';

$conexion = mysqli_connect($db_hostname, $db_username, $db_password, $db_database, $db_port);

$mensaje_error = "";

if (!$conexion) {
    $mensaje_error = "No se pudo conectar a la base de datos.";
} else {

    $dni       = mysqli_real_escape_string($conexion, $_POST['DNI']);
    $nombre    = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $apellido  = mysqli_real_escape_string($conexion, $_POST['apellido']);
    $apellido2 = mysqli_real_escape_string($conexion, $_POST['apellido2']);
    $email     = mysqli_real_escape_string($conexion, $_POST['email']);
    $fecha_nac = $_POST['fechaNac'];
    $genero    = $_POST['genero'];
    $contrasena = $_POST['contrasenia'];

    $contrasena_cifrada = md5($contrasena);

    $nombre_foto = "default.png";

    if (isset($_FILES['foto_perfil']) && $_FILES['foto_perfil']['error'] == 0) {

        $directorio = "uploads/";
        if (!is_dir($directorio)) {
            mkdir($directorio, 0777, true);
        }

        $extension = strtolower(pathinfo($_FILES['foto_perfil']['name'], PATHINFO_EXTENSION));
        $extensiones_permitidas = array('png', 'jpg', 'jpeg');

        if (in_array($extension, $extensiones_permitidas)) {
            $nombre_foto = "user_" . time() . "_" . $dni . "." . $extension;
            move_uploaded_file($_FILES['foto_perfil']['tmp_name'], $directorio . $nombre_foto);
        } else {
            $mensaje_error = "Solo se permiten imagenes PNG o JPG.";
        }
    }

    if ($mensaje_error == "") {

        $consulta_comprobar = "SELECT email FROM usuarios WHERE email = '$email'";
        $resultado_comprobar = mysqli_query($conexion, $consulta_comprobar);

        if (mysqli_num_rows($resultado_comprobar) > 0) {
            $mensaje_error = "Este email ya esta registrado.";
        } else {
            $consulta_insertar = "INSERT INTO usuarios (DNI, Nombre, Apellido, Apellido2, email, contrasenia, FechaNac, genero, foto)
                                  VALUES ('$dni', '$nombre', '$apellido', '$apellido2', '$email', '$contrasena_cifrada', '$fecha_nac', '$genero', '$nombre_foto')";

            if (mysqli_query($conexion, $consulta_insertar)) {

                $id_usuario = mysqli_insert_id($conexion);

                $_SESSION['CodUsuario'] = $id_usuario;
                $_SESSION['email']      = $email;
                $_SESSION['nombre']     = $_POST['nombre'];
                $_SESSION['rol']        = 'usuario';

                header("Location: Datos.php");
                exit();
            } else {
                $mensaje_error = "Error al guardar los datos: " . mysqli_error($conexion);
            }
        }
    }

    mysqli_close($conexion);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error en el registro - FightFuel</title>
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
        <p class="texto-carga">Registrando</p>
        <div class="barra-carga">
            <div class="barra-carga-relleno"></div>
        </div>
        <p class="subtexto-carga">SISTEMA FIGHTFUEL v1.0</p>
    </div>

    <div class="caja-login">
        <div class="logo-redondo">
            <img src="LOGO.png" alt="Logo">
        </div>

        <h2>NO HEMOS PODIDO REGISTRARTE</h2>

        <div class="aviso-error">
            <?php echo htmlspecialchars($mensaje_error); ?>
        </div>

        <a href="Registro1.php" class="boton-rojo" style="display:block; text-decoration:none;">VOLVER AL REGISTRO</a>
    </div>

    <script src="cargando.js"></script>
</body>
</html>
