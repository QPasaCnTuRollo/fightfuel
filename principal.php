<?php
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: iniciosesion.php");
    exit();
}

require 'loginapp.php';
$conexion = mysqli_connect($db_hostname, $db_username, $db_password, $db_database, $db_port);

$email_usuario = mysqli_real_escape_string($conexion, $_SESSION['email']);

$consulta_usuario = "SELECT * FROM usuarios WHERE email = '$email_usuario'";
$resultado_usuario = mysqli_query($conexion, $consulta_usuario);
$usuario = mysqli_fetch_assoc($resultado_usuario);

$foto_perfil = 'uploads/default.png';
if (!empty($usuario['foto'])) {
    if (strlen($usuario['foto']) < 255 && file_exists('uploads/' . $usuario['foto'])) {
        $foto_perfil = 'uploads/' . $usuario['foto'];
    } elseif (strlen($usuario['foto']) >= 255) {
        $foto_perfil = 'data:image/jpeg;base64,' . base64_encode($usuario['foto']);
    }
}

if ($usuario['genero'] == 'F') {
    $titulo_guerrero = 'GUERRERA';
} else {
    $titulo_guerrero = 'GUERRERO';
}

$cod_usuario = $usuario['CodUsuario'];

$consulta_datos = "SELECT * FROM datos WHERE CodUsuario = '$cod_usuario' ORDER BY Fecha DESC LIMIT 1";
$resultado_datos = mysqli_query($conexion, $consulta_datos);
$datos = mysqli_fetch_assoc($resultado_datos);

$edad = 25;
if (!empty($usuario['FechaNac'])) {
    $hoy = new DateTime();
    $nacimiento = new DateTime($usuario['FechaNac']);
    $edad = $hoy->diff($nacimiento)->y;
}

if (!empty($datos['Peso'])) {
    $peso = $datos['Peso'];
} else {
    $peso = 75;
}
if (!empty($datos['Altura'])) {
    $altura = $datos['Altura'];
} else {
    $altura = 175;
}
if (!empty($datos['Actividad'])) {
    $actividad = $datos['Actividad'];
} else {
    $actividad = 'Moderado';
}
if (!empty($datos['Objetivo'])) {
    $objetivo = $datos['Objetivo'];
} else {
    $objetivo = 'Volumen';
}
if (!empty($usuario['genero'])) {
    $genero = strtoupper($usuario['genero']);
} else {
    $genero = 'M';
}

if ($genero == 'M') {
    $tmb = (10 * $peso) + (6.25 * $altura) - (5 * $edad) + 5;
} else {
    $tmb = (10 * $peso) + (6.25 * $altura) - (5 * $edad) - 161;
}

$factor = 1.2;
if ($actividad == 'Moderado') {
    $factor = 1.55;
}
if ($actividad == 'Avanzado') {
    $factor = 1.725;
}

$calorias_mantenimiento = $tmb * $factor;

if ($objetivo == 'Definicion') {
    $limite_calorias = $calorias_mantenimiento - 500;
    $gramos_proteina = 2.2;
} elseif ($objetivo == 'Volumen') {
    $limite_calorias = $calorias_mantenimiento + 500;
    $gramos_proteina = 2.0;
} else {
    $limite_calorias = $calorias_mantenimiento + 200;
    $gramos_proteina = 2.0;
}

$limite_calorias = round($limite_calorias);
$limite_proteinas = round($peso * $gramos_proteina);
$limite_grasas = round($peso * 1);

$kcal_proteinas = $limite_proteinas * 4;
$kcal_grasas = $limite_grasas * 9;
$kcal_resto = $limite_calorias - ($kcal_proteinas + $kcal_grasas);
$limite_carbohidratos = round($kcal_resto / 4);

if ($limite_carbohidratos < 0) {
    $limite_carbohidratos = 50;
}

if (!isset($_SESSION['consumo'])) {
    $_SESSION['consumo'] = array('cal' => 0, 'prot' => 0, 'grasas' => 0, 'carb' => 0);
    $_SESSION['historial_comidas'] = array();
}

if (isset($_GET['reset'])) {
    $_SESSION['consumo'] = array('cal' => 0, 'prot' => 0, 'grasas' => 0, 'carb' => 0);
    $_SESSION['historial_comidas'] = array();
    header("Location: principal.php");
    exit();
}

if (isset($_POST['anadir_alimento'])) {
    $_SESSION['consumo']['cal']    += (int) $_POST['cal'];
    $_SESSION['consumo']['prot']   += (int) $_POST['prot'];
    $_SESSION['consumo']['grasas'] += (int) $_POST['grasas'];
    $_SESSION['consumo']['carb']   += (int) $_POST['carb'];

    $_SESSION['historial_comidas'][] = array(
        'nombre' => $_POST['nombre_alimento'],
        'cal'    => (int) $_POST['cal']
    );

    header("Location: principal.php");
    exit();
}

$consumido_cal    = $_SESSION['consumo']['cal'];
$consumido_prot   = $_SESSION['consumo']['prot'];
$consumido_grasas = $_SESSION['consumo']['grasas'];
$consumido_carb   = $_SESSION['consumo']['carb'];

$porcentaje_cal    = min(($consumido_cal    / $limite_calorias)     * 100, 100);
$porcentaje_prot   = min(($consumido_prot   / $limite_proteinas)    * 100, 100);
$porcentaje_grasas = min(($consumido_grasas / $limite_grasas)       * 100, 100);
$porcentaje_carb   = min(($consumido_carb   / $limite_carbohidratos) * 100, 100);

$avisos = array();
if ($consumido_cal    > $limite_calorias)     { $avisos[] = "CALORIAS"; }
if ($consumido_prot   > $limite_proteinas)    { $avisos[] = "PROTEINAS"; }
if ($consumido_grasas > $limite_grasas)       { $avisos[] = "GRASAS"; }
if ($consumido_carb   > $limite_carbohidratos) { $avisos[] = "CARBOHIDRATOS"; }

$alimentos = array(
    array('nombre' => 'Pollo a la plancha (100g)',  'cal' => 165, 'prot' => 31, 'grasas' => 3,  'carb' => 0,  'categoria' => 'proteinas'),
    array('nombre' => 'Huevos cocidos (2 uds)',     'cal' => 155, 'prot' => 12, 'grasas' => 10, 'carb' => 1,  'categoria' => 'proteinas'),
    array('nombre' => 'Batido proteina (1 scoop)',  'cal' => 120, 'prot' => 24, 'grasas' => 1,  'carb' => 3,  'categoria' => 'proteinas'),
    array('nombre' => 'Ternera magra (150g)',       'cal' => 210, 'prot' => 33, 'grasas' => 7,  'carb' => 0,  'categoria' => 'proteinas'),
    array('nombre' => 'Salmon a la plancha (150g)', 'cal' => 310, 'prot' => 30, 'grasas' => 20, 'carb' => 0,  'categoria' => 'proteinas'),
    array('nombre' => 'Yogur griego (150g)',        'cal' => 145, 'prot' => 15, 'grasas' => 5,  'carb' => 6,  'categoria' => 'proteinas'),
    array('nombre' => 'Atun al natural (1 lata)',   'cal' => 90,  'prot' => 20, 'grasas' => 1,  'carb' => 0,  'categoria' => 'proteinas'),
    array('nombre' => 'Queso cottage (100g)',       'cal' => 98,  'prot' => 11, 'grasas' => 4,  'carb' => 3,  'categoria' => 'proteinas'),

    array('nombre' => 'Arroz blanco cocido (100g)', 'cal' => 130, 'prot' => 2,  'grasas' => 0,  'carb' => 28, 'categoria' => 'carbohidratos'),
    array('nombre' => 'Avena (50g)',                'cal' => 189, 'prot' => 6,  'grasas' => 3,  'carb' => 33, 'categoria' => 'carbohidratos'),
    array('nombre' => 'Platano (1 ud)',             'cal' => 105, 'prot' => 1,  'grasas' => 0,  'carb' => 27, 'categoria' => 'carbohidratos'),
    array('nombre' => 'Brocoli cocido (100g)',      'cal' => 35,  'prot' => 2,  'grasas' => 0,  'carb' => 7,  'categoria' => 'carbohidratos'),
    array('nombre' => 'Pasta integral (100g)',      'cal' => 124, 'prot' => 5,  'grasas' => 1,  'carb' => 26, 'categoria' => 'carbohidratos'),
    array('nombre' => 'Patata asada (150g)',        'cal' => 140, 'prot' => 3,  'grasas' => 0,  'carb' => 31, 'categoria' => 'carbohidratos'),
    array('nombre' => 'Pan integral (2 rebanadas)', 'cal' => 140, 'prot' => 6,  'grasas' => 2,  'carb' => 24, 'categoria' => 'carbohidratos'),
    array('nombre' => 'Lentejas cocidas (150g)',    'cal' => 170, 'prot' => 13, 'grasas' => 1,  'carb' => 30, 'categoria' => 'carbohidratos'),

    array('nombre' => 'Aguacate (100g)',            'cal' => 160, 'prot' => 2,  'grasas' => 14, 'carb' => 8,  'categoria' => 'grasas'),
    array('nombre' => 'Almendras (30g)',            'cal' => 170, 'prot' => 6,  'grasas' => 15, 'carb' => 6,  'categoria' => 'grasas'),
    array('nombre' => 'Crema de cacahuete (20g)',   'cal' => 118, 'prot' => 5,  'grasas' => 10, 'carb' => 4,  'categoria' => 'grasas'),
    array('nombre' => 'Aceite de oliva (1 cda)',    'cal' => 119, 'prot' => 0,  'grasas' => 13, 'carb' => 0,  'categoria' => 'grasas'),
);

mysqli_close($conexion);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de entrenamiento - FightFuel</title>
    <link rel="stylesheet" href="principal.css">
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
        <p class="texto-carga">Entrando al octagono</p>
        <div class="barra-carga">
            <div class="barra-carga-relleno"></div>
        </div>
        <p class="subtexto-carga">SISTEMA FIGHTFUEL v1.0</p>
    </div>

    <header class="cabecera">
        <div class="cabecera-izq">
            <div class="foto-redonda">
                <img src="<?php echo htmlspecialchars($foto_perfil); ?>" alt="Perfil">
            </div>
            <div class="info-user">
                <span class="rol-user"><?php echo $titulo_guerrero; ?></span>
                <strong class="nombre-user"><?php echo strtoupper(htmlspecialchars($usuario['Nombre'])); ?></strong>
            </div>
        </div>

        <div class="cabecera-centro">
            <img src="LOGO.png" alt="Logo" class="logo-cabecera">
        </div>

        <nav class="cabecera-der">
            <a href="principal.php" class="btn-nav activo">NUTRICION</a>
            <a href="tienda.php" class="btn-nav">TIENDA</a>
            <a href="principal.php?reset=1" class="btn-nav btn-rojo">VACIAR</a>
            <a href="Salir.php" class="btn-nav btn-rojo">SALIR</a>
        </nav>
    </header>

    <main class="contenedor-pagina">

        <?php if (count($avisos) > 0): ?>
            <div class="aviso-limite">
                ¡ALTO AHI! Has sobrepasado tu limite en: <?php echo implode(", ", $avisos); ?>
            </div>
        <?php endif; ?>

        <section class="panel-macros">
            <h2>TUS MACROS OBJETIVO</h2>

            <div class="barra-grupo">
                <div class="barra-etiqueta">
                    <span>Calorias</span>
                    <span><?php echo $consumido_cal; ?> / <?php echo $limite_calorias; ?> kcal</span>
                </div>
                <div class="barra">
                    <div class="barra-relleno barra-cal" style="width: <?php echo $porcentaje_cal; ?>%;"></div>
                </div>
            </div>

            <div class="barra-grupo">
                <div class="barra-etiqueta">
                    <span>Proteinas</span>
                    <span><?php echo $consumido_prot; ?> / <?php echo $limite_proteinas; ?> g</span>
                </div>
                <div class="barra">
                    <div class="barra-relleno barra-prot" style="width: <?php echo $porcentaje_prot; ?>%;"></div>
                </div>
            </div>

            <div class="barra-grupo">
                <div class="barra-etiqueta">
                    <span>Grasas</span>
                    <span><?php echo $consumido_grasas; ?> / <?php echo $limite_grasas; ?> g</span>
                </div>
                <div class="barra">
                    <div class="barra-relleno barra-grasas" style="width: <?php echo $porcentaje_grasas; ?>%;"></div>
                </div>
            </div>

            <div class="barra-grupo">
                <div class="barra-etiqueta">
                    <span>Carbohidratos</span>
                    <span><?php echo $consumido_carb; ?> / <?php echo $limite_carbohidratos; ?> g</span>
                </div>
                <div class="barra">
                    <div class="barra-relleno barra-carb" style="width: <?php echo $porcentaje_carb; ?>%;"></div>
                </div>
            </div>
        </section>

        <section class="panel-historial">
            <h2>HISTORIAL DE COMBUSTIBLE</h2>
            <?php if (empty($_SESSION['historial_comidas'])): ?>
                <p class="texto-vacio">Aun no has añadido alimentos hoy.</p>
            <?php else: ?>
                <ul class="lista-historial">
                    <?php foreach ($_SESSION['historial_comidas'] as $comida): ?>
                        <li>
                            <span><?php echo htmlspecialchars($comida['nombre']); ?></span>
                            <span class="kcal-historial">+<?php echo $comida['cal']; ?> kcal</span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>
        <div class="seccion-alimentos seccion-proteinas">
            <h2 class="titulo-seccion">RECOMENDADO PARA PROTEINAS</h2>
            <div class="rejilla-alimentos">
                <?php foreach ($alimentos as $alimento): ?>
                    <?php if ($alimento['categoria'] == 'proteinas'): ?>
                        <article class="tarjeta-alimento">
                            <h3><?php echo htmlspecialchars($alimento['nombre']); ?></h3>
                            <p class="datos-nutri">
                                Cal: <?php echo $alimento['cal']; ?>
                                | P: <?php echo $alimento['prot']; ?>g
                                | G: <?php echo $alimento['grasas']; ?>g
                                | C: <?php echo $alimento['carb']; ?>g
                            </p>
                            <form method="POST" action="principal.php">
                                <input type="hidden" name="nombre_alimento" value="<?php echo htmlspecialchars($alimento['nombre']); ?>">
                                <input type="hidden" name="cal"    value="<?php echo $alimento['cal']; ?>">
                                <input type="hidden" name="prot"   value="<?php echo $alimento['prot']; ?>">
                                <input type="hidden" name="grasas" value="<?php echo $alimento['grasas']; ?>">
                                <input type="hidden" name="carb"   value="<?php echo $alimento['carb']; ?>">
                                <button type="submit" name="anadir_alimento" class="btn-anadir">AÑADIR</button>
                            </form>
                        </article>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="seccion-alimentos seccion-carbohidratos">
            <h2 class="titulo-seccion">RECOMENDADO PARA CARBOHIDRATOS</h2>
            <div class="rejilla-alimentos">
                <?php foreach ($alimentos as $alimento): ?>
                    <?php if ($alimento['categoria'] == 'carbohidratos'): ?>
                        <article class="tarjeta-alimento">
                            <h3><?php echo htmlspecialchars($alimento['nombre']); ?></h3>
                            <p class="datos-nutri">
                                Cal: <?php echo $alimento['cal']; ?>
                                | P: <?php echo $alimento['prot']; ?>g
                                | G: <?php echo $alimento['grasas']; ?>g
                                | C: <?php echo $alimento['carb']; ?>g
                            </p>
                            <form method="POST" action="principal.php">
                                <input type="hidden" name="nombre_alimento" value="<?php echo htmlspecialchars($alimento['nombre']); ?>">
                                <input type="hidden" name="cal"    value="<?php echo $alimento['cal']; ?>">
                                <input type="hidden" name="prot"   value="<?php echo $alimento['prot']; ?>">
                                <input type="hidden" name="grasas" value="<?php echo $alimento['grasas']; ?>">
                                <input type="hidden" name="carb"   value="<?php echo $alimento['carb']; ?>">
                                <button type="submit" name="anadir_alimento" class="btn-anadir">AÑADIR</button>
                            </form>
                        </article>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="seccion-alimentos seccion-grasas">
            <h2 class="titulo-seccion">RECOMENDADO PARA GRASAS</h2>
            <div class="rejilla-alimentos">
                <?php foreach ($alimentos as $alimento): ?>
                    <?php if ($alimento['categoria'] == 'grasas'): ?>
                        <article class="tarjeta-alimento">
                            <h3><?php echo htmlspecialchars($alimento['nombre']); ?></h3>
                            <p class="datos-nutri">
                                Cal: <?php echo $alimento['cal']; ?>
                                | P: <?php echo $alimento['prot']; ?>g
                                | G: <?php echo $alimento['grasas']; ?>g
                                | C: <?php echo $alimento['carb']; ?>g
                            </p>
                            <form method="POST" action="principal.php">
                                <input type="hidden" name="nombre_alimento" value="<?php echo htmlspecialchars($alimento['nombre']); ?>">
                                <input type="hidden" name="cal"    value="<?php echo $alimento['cal']; ?>">
                                <input type="hidden" name="prot"   value="<?php echo $alimento['prot']; ?>">
                                <input type="hidden" name="grasas" value="<?php echo $alimento['grasas']; ?>">
                                <input type="hidden" name="carb"   value="<?php echo $alimento['carb']; ?>">
                                <button type="submit" name="anadir_alimento" class="btn-anadir">AÑADIR</button>
                            </form>
                        </article>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>

    </main>

    <script src="cargando.js"></script>
</body>
</html>
