<?php
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: iniciosesion.php");
    exit();
}

if (empty($_SESSION['carrito'])) {
    header("Location: tienda.php");
    exit();
}

require 'loginapp.php';
$conexion = mysqli_connect($db_hostname, $db_username, $db_password, $db_database, $db_port);

$cod_usuario = (int) $_SESSION['CodUsuario'];
$fecha = date('Y-m-d');
$total_pagado = 0;
$num_articulos = 0;

foreach ($_SESSION['carrito'] as $producto) {
    $id_producto = (int) $producto['id'];
    $precio = (float) $producto['precio'];

    $consulta_stock = "SELECT stock FROM productos WHERE CodProd = '$id_producto'";
    $resultado_stock = mysqli_query($conexion, $consulta_stock);
    $fila_stock = mysqli_fetch_assoc($resultado_stock);

    if ($fila_stock != null && $fila_stock['stock'] > 0) {
        $consulta_venta = "INSERT INTO ventas (CodProd, CodUsuario, FechaVenta, cantidad, total)
                           VALUES ('$id_producto', '$cod_usuario', '$fecha', '1', '$precio')";
        mysqli_query($conexion, $consulta_venta);
        $total_pagado += $precio;
        $num_articulos++;
    }
}

$gastos_envio = 4.99;
$total_pagado += $gastos_envio;

$metodo_pago = isset($_POST['metodo_pago']) ? $_POST['metodo_pago'] : 'tarjeta';

$nombres_metodos = array(
    'tarjeta' => 'Tarjeta de credito',
    'paypal'  => 'PayPal',
    'apple'   => 'Apple Pay',
    'google'  => 'Google Pay',
    'bizum'   => 'Bizum'
);
$nombre_metodo = isset($nombres_metodos[$metodo_pago]) ? $nombres_metodos[$metodo_pago] : 'Pago online';

$codigo_pedido = strtoupper(substr(md5(uniqid()), 0, 10));

$_SESSION['carrito'] = array();

mysqli_close($conexion);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pago realizado - FightFuel</title>
    <link rel="stylesheet" href="pago.css">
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
        <p class="texto-carga">Procesando pago</p>
        <div class="barra-carga">
            <div class="barra-carga-relleno"></div>
        </div>
        <p class="subtexto-carga">SISTEMA FIGHTFUEL v1.0</p>
    </div>

    <main class="contenedor-exito">
        <div class="caja-exito">
            <div class="icono-exito">✓</div>
            <h1>VICTORIA POR K.O.</h1>
            <h2>Pago realizado con exito</h2>

            <div class="detalles-pago">
                <div class="fila-detalle">
                    <span>Codigo de pedido</span>
                    <strong>#<?php echo $codigo_pedido; ?></strong>
                </div>
                <div class="fila-detalle">
                    <span>Articulos pagados</span>
                    <strong><?php echo $num_articulos; ?></strong>
                </div>
                <div class="fila-detalle">
                    <span>Metodo de pago</span>
                    <strong><?php echo htmlspecialchars($nombre_metodo); ?></strong>
                </div>
                <div class="fila-detalle fila-total-exito">
                    <span>TOTAL COBRADO</span>
                    <strong><?php echo number_format($total_pagado, 2); ?> €</strong>
                </div>
            </div>

            <p class="mensaje-exito">Tu pedido ya esta en camino, guerrero. Te llegara un correo con el seguimiento.</p>

            <div class="botones-exito">
                <a href="tienda.php" class="boton-seguir">SEGUIR COMPRANDO</a>
                <a href="principal.php" class="boton-volver-principal">VOLVER AL PANEL</a>
            </div>
        </div>
    </main>

    <script src="cargando.js"></script>
</body>
</html>
