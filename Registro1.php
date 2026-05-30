<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - FightFuel</title>
    <link rel="stylesheet" href="inicio.css">
    <link rel="stylesheet" href="Registro.css">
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
        <p class="texto-carga">Cargando registro</p>
        <div class="barra-carga">
            <div class="barra-carga-relleno"></div>
        </div>
        <p class="subtexto-carga">SISTEMA FIGHTFUEL v1.0</p>
    </div>

    <div class="caja-login caja-registro">
        <div class="logo-redondo">
            <img src="LOGO.png" alt="Logo">
        </div>

        <h2>REGISTRO DE GUERRERO</h2>

        <form method="POST" action="Registro2.php" enctype="multipart/form-data">

            <div class="rejilla-form">
                <div>
                    <label for="DNI">DNI</label>
                    <input type="text" id="DNI" name="DNI" maxlength="9" placeholder="12345678X" required>
                </div>

                <div>
                    <label for="nombre">Nombre</label>
                    <input type="text" id="nombre" name="nombre" required>
                </div>

                <div>
                    <label for="apellido">1er apellido</label>
                    <input type="text" id="apellido" name="apellido" required>
                </div>

                <div>
                    <label for="apellido2">2º apellido</label>
                    <input type="text" id="apellido2" name="apellido2">
                </div>

                <div>
                    <label for="genero">Género</label>
                    <select id="genero" name="genero" required>
                        <option value="M">Hombre</option>
                        <option value="F">Mujer</option>
                    </select>
                </div>

                <div>
                    <label for="fechaNac">Fecha nacimiento</label>
                    <input type="date" id="fechaNac" name="fechaNac" required>
                </div>

                <div>
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div>
                    <label for="contrasenia">Contraseña</label>
                    <input type="password" id="contrasenia" name="contrasenia" required>
                </div>

                <div class="celda-completa">
                    <label for="foto_perfil">Foto de perfil</label>
                    <input type="file" id="foto_perfil" name="foto_perfil" accept="image/png, image/jpeg, image/jpg">
                </div>
            </div>

            <button type="submit" class="boton-rojo">REGISTRARSE</button>
        </form>

        <p class="pie-login">
            ¿Ya tienes cuenta? <a href="iniciosesion.php">Entrar</a>
        </p>
    </div>

    <script src="cargando.js"></script>
</body>
</html>
