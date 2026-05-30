<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión - FightFuel</title>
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
        <p class="texto-carga">Cargando</p>
        <div class="barra-carga">
            <div class="barra-carga-relleno"></div>
        </div>
        <p class="subtexto-carga">SISTEMA FIGHTFUEL v1.0</p>
    </div>

    <div class="caja-login">
        <div class="logo-redondo">
            <img src="LOGO.png" alt="Logo">
        </div>

        <h2>ACCESO AL OCTÁGONO</h2>

        <form method="POST" action="Comprobacionlogin.php">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="tucorreo@ejemplo.com" required>

            <label for="contrasenia">Contraseña</label>
            <input type="password" id="contrasenia" name="contrasenia" placeholder="Contraseña" required>

            <button type="submit" class="boton-rojo">ENTRAR A PELEAR</button>
        </form>

        <p class="pie-login">
            ¿Eres nuevo? <a href="Registro1.php">Regístrate aquí</a>
        </p>
    </div>

    <script src="cargando.js"></script>
</body>
</html>
