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
$cod_usuario = $usuario['CodUsuario'];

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

if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = array();
}

if (isset($_GET['cancelar_pedido'])) {
    $_SESSION['carrito'] = array();
    header("Location: tienda.php");
    exit();
}

if (isset($_POST['anadir_al_carrito'])) {
    $articulo = array(
        'id'     => $_POST['id_prod'],
        'nombre' => $_POST['nombre_prod'],
        'talla'  => $_POST['talla_prod'],
        'precio' => (float) $_POST['precio_prod']
    );
    $_SESSION['carrito'][] = $articulo;

    $categoria_pasada = $_POST['cat_actual'];
    header("Location: tienda.php?cat=" . urlencode($categoria_pasada));
    exit();
}

if (isset($_POST['finalizar_compra'])) {
    if (!empty($_SESSION['carrito'])) {
        header("Location: pago.php");
        exit();
    }
}

$total_carrito = 0;
foreach ($_SESSION['carrito'] as $articulo) {
    $total_carrito = $total_carrito + $articulo['precio'];
}

$productos = array();
$resultado_productos = mysqli_query($conexion, "SELECT * FROM productos");
while ($fila = mysqli_fetch_assoc($resultado_productos)) {
    $productos[] = array(
        'id'         => $fila['CodProd'],
        'nombre'     => $fila['Descripción'],
        'precio'     => (float) $fila['Precio'],
        'categorias' => explode(',', $fila['categorias']),
        'tallas'     => explode(',', $fila['tallas']),
        'imagen'     => $fila['imagen']
    );
}

if (isset($_GET['cat'])) {
    $categoria_actual = $_GET['cat'];
} else {
    $categoria_actual = '';
}

mysqli_close($conexion);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda - FightFuel</title>
    <link rel="stylesheet" href="principal.css">
    <link rel="stylesheet" href="tienda.css">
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
        <p class="texto-carga">Preparando la tienda</p>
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
            <a href="principal.php" class="btn-nav">NUTRICION</a>
            <a href="tienda.php" class="btn-nav activo">TIENDA</a>
            <a href="Salir.php" class="btn-nav btn-rojo">SALIR</a>
        </nav>
    </header>

    <div class="barra-carrito">
        <div class="info-carrito">
            <span>Total pedido:</span>
            <strong class="precio-total"><?php echo number_format($total_carrito, 2); ?> €</strong>
            <span class="num-articulos">(<?php echo count($_SESSION['carrito']); ?> articulos)</span>
        </div>
        <div class="botones-carrito">
            <a href="tienda.php?cancelar_pedido=1" class="btn-cancelar">CANCELAR</a>
            <button type="button" onclick="abrirResumen()" class="btn-comprar">VER RESUMEN</button>
        </div>
    </div>

    <main class="contenedor-pagina">

        <?php if (isset($_GET['compra_ok'])): ?>
            <div class="aviso-exito">
                ¡Pedido realizado con exito!
            </div>
        <?php endif; ?>

        <?php if ($categoria_actual == ''): ?>

            <h2 class="titulo-seccion">SELECCIONA TU DISCIPLINA</h2>
            <div class="rejilla-categorias">
                <a href="tienda.php?cat=Boxeo" class="tarjeta-categoria">
                    <img src="Boxeo.png" alt="Boxeo">
                    <h3>BOXEO</h3>
                </a>
                <a href="tienda.php?cat=Muay Thai" class="tarjeta-categoria">
                    <img src="MuayThai.png" alt="Muay Thai">
                    <h3>MUAY THAI</h3>
                </a>
                <a href="tienda.php?cat=BJJ" class="tarjeta-categoria">
                    <img src="BJJ.png" alt="BJJ">
                    <h3>JIU JITSU</h3>
                </a>
                <a href="tienda.php?cat=MMA" class="tarjeta-categoria">
                    <img src="MMA.png" alt="MMA">
                    <h3>MMA</h3>
                </a>
            </div>

        <?php else: ?>

            <div class="cabecera-productos">
                <h2 class="titulo-seccion">EQUIPAMIENTO: <?php echo strtoupper(htmlspecialchars($categoria_actual)); ?></h2>
                <a href="tienda.php" class="enlace-volver">‹ Volver a disciplinas</a>
            </div>

            <div class="rejilla-productos">
                <?php foreach ($productos as $producto): ?>
                    <?php if (in_array($categoria_actual, $producto['categorias'])): ?>
                        <article class="tarjeta-producto">
                            <div class="imagen-producto">
                                <img src="<?php echo htmlspecialchars($producto['imagen']); ?>" alt="<?php echo htmlspecialchars($producto['nombre']); ?>">
                            </div>
                            <h3><?php echo htmlspecialchars($producto['nombre']); ?></h3>
                            <p class="precio-producto"><?php echo number_format($producto['precio'], 2); ?> €</p>

                            <?php
                                $tallas_json   = htmlspecialchars(json_encode($producto['tallas']), ENT_QUOTES);
                                $nombre_para_js = htmlspecialchars($producto['nombre'], ENT_QUOTES);
                                $cat_para_js   = htmlspecialchars($categoria_actual, ENT_QUOTES);
                            ?>
                            <button class="btn-anadir-prod"
                                    onclick="abrirModalTalla(<?php echo $producto['id']; ?>, '<?php echo $nombre_para_js; ?>', <?php echo $producto['precio']; ?>, '<?php echo $tallas_json; ?>', '<?php echo $cat_para_js; ?>')">
                                AÑADIR AL CARRITO
                            </button>
                        </article>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>

        <?php endif; ?>

    </main>
    <div id="modal-talla" class="modal">
        <div class="modal-caja">
            <h3 id="modal-nombre">Producto</h3>
            <p id="modal-precio">0,00 €</p>

            <form method="POST" action="tienda.php">
                <input type="hidden" name="id_prod"     id="input-id">
                <input type="hidden" name="nombre_prod" id="input-nombre">
                <input type="hidden" name="precio_prod" id="input-precio">
                <input type="hidden" name="cat_actual"  id="input-cat">

                <label for="select-talla">Selecciona tu talla</label>
                <select name="talla_prod" id="select-talla" required></select>

                <div class="modal-botones">
                    <button type="button" onclick="cerrarModalTalla()" class="btn-cancelar">VOLVER</button>
                    <button type="submit" name="anadir_al_carrito" class="btn-comprar">CONFIRMAR</button>
                </div>
            </form>
        </div>
    </div>
    <div id="modal-resumen" class="modal">
        <div class="modal-caja modal-resumen">
            <h3>TU CARRITO DE COMBATE</h3>

            <?php if (empty($_SESSION['carrito'])): ?>
                <p class="texto-vacio">Tu carrito esta vacio, guerrero.</p>
            <?php else: ?>
                <ul class="lista-carrito">
                    <?php foreach ($_SESSION['carrito'] as $articulo): ?>
                        <li>
                            <span><?php echo htmlspecialchars($articulo['nombre']); ?> (Talla: <?php echo htmlspecialchars($articulo['talla']); ?>)</span>
                            <strong><?php echo number_format($articulo['precio'], 2); ?> €</strong>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <p class="total-pagar">Total a pagar: <strong><?php echo number_format($total_carrito, 2); ?> €</strong></p>
            <?php endif; ?>

            <div class="modal-botones">
                <button type="button" onclick="cerrarResumen()" class="btn-cancelar">SEGUIR COMPRANDO</button>
                <?php if (!empty($_SESSION['carrito'])): ?>
                    <form method="POST" action="tienda.php" style="margin:0;">
                        <button type="submit" name="finalizar_compra" class="btn-comprar">IR A PAGAR ›</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        function abrirModalTalla(id, nombre, precio, tallasJson, categoria) {
            document.getElementById('modal-nombre').innerText = nombre;
            document.getElementById('modal-precio').innerText = precio.toFixed(2) + ' €';

            document.getElementById('input-id').value     = id;
            document.getElementById('input-nombre').value = nombre;
            document.getElementById('input-precio').value = precio;
            document.getElementById('input-cat').value    = categoria;

            var selectorTalla = document.getElementById('select-talla');
            selectorTalla.innerHTML = '';

            var tallas = JSON.parse(tallasJson);
            for (var i = 0; i < tallas.length; i++) {
                var opcion = document.createElement('option');
                opcion.value = tallas[i];
                opcion.text  = tallas[i];
                selectorTalla.appendChild(opcion);
            }

            document.getElementById('modal-talla').style.display = 'flex';
        }

        function cerrarModalTalla() {
            document.getElementById('modal-talla').style.display = 'none';
        }

        function abrirResumen() {
            document.getElementById('modal-resumen').style.display = 'flex';
        }

        function cerrarResumen() {
            document.getElementById('modal-resumen').style.display = 'none';
        }
    </script>

    <script src="cargando.js"></script>
</body>
</html>
