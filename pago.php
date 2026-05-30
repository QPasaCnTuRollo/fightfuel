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

$total_carrito = 0;
$num_articulos = 0;
foreach ($_SESSION['carrito'] as $articulo) {
    $total_carrito += $articulo['precio'];
    $num_articulos++;
}

$gastos_envio = 4.99;
$total_final = $total_carrito + $gastos_envio;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pago seguro - FightFuel</title>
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
        <p class="texto-carga">Pasarela segura</p>
        <div class="barra-carga">
            <div class="barra-carga-relleno"></div>
        </div>
        <p class="subtexto-carga">SISTEMA FIGHTFUEL v1.0</p>
    </div>

    <header class="cabecera-pago">
        <a href="tienda.php" class="enlace-volver-pago">‹ VOLVER A LA TIENDA</a>
        <div class="logo-pago">
            <img src="LOGO.png" alt="FightFuel">
            <span>PAGO SEGURO</span>
        </div>
        <div class="ssl-tag">🔒 SSL 256-bits</div>
    </header>

    <main class="contenedor-pago">

        <section class="caja-resumen">
            <h2 class="titulo-pago">RESUMEN DEL PEDIDO</h2>

            <ul class="lista-resumen">
                <?php foreach ($_SESSION['carrito'] as $articulo): ?>
                    <li>
                        <div class="info-articulo">
                            <span class="nombre-articulo"><?php echo htmlspecialchars($articulo['nombre']); ?></span>
                            <span class="talla-articulo">Talla: <?php echo htmlspecialchars($articulo['talla']); ?></span>
                        </div>
                        <span class="precio-articulo"><?php echo number_format($articulo['precio'], 2); ?> €</span>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="totales-resumen">
                <div class="fila-total">
                    <span>Subtotal (<?php echo $num_articulos; ?> articulos)</span>
                    <span><?php echo number_format($total_carrito, 2); ?> €</span>
                </div>
                <div class="fila-total">
                    <span>Gastos de envio</span>
                    <span><?php echo number_format($gastos_envio, 2); ?> €</span>
                </div>
                <div class="fila-total fila-grande">
                    <span>TOTAL</span>
                    <span class="precio-final"><?php echo number_format($total_final, 2); ?> €</span>
                </div>
            </div>
        </section>

        <section class="caja-metodos">
            <h2 class="titulo-pago">SELECCIONA TU METODO DE PAGO</h2>

            <div class="rejilla-metodos">
                <button type="button" class="boton-metodo activo" data-metodo="tarjeta" onclick="elegirMetodo('tarjeta')">
                    <div class="logos-tarjeta">
                        <span class="badge-visa">VISA</span>
                        <span class="badge-master"></span>
                    </div>
                    <span class="nombre-metodo">Tarjeta</span>
                </button>

                <button type="button" class="boton-metodo" data-metodo="paypal" onclick="elegirMetodo('paypal')">
                    <div class="logo-paypal">
                        <span class="pp-pa">Pay</span><span class="pp-pal">Pal</span>
                    </div>
                    <span class="nombre-metodo">PayPal</span>
                </button>

                <button type="button" class="boton-metodo" data-metodo="apple" onclick="elegirMetodo('apple')">
                    <div class="logo-apple">
                        <span class="apple-icono"></span><span>Pay</span>
                    </div>
                    <span class="nombre-metodo">Apple Pay</span>
                </button>

                <button type="button" class="boton-metodo" data-metodo="google" onclick="elegirMetodo('google')">
                    <div class="logo-google">
                        <span class="g-azul">G</span><span class="g-rojo">o</span><span class="g-naranja">o</span><span class="g-azul">g</span><span class="g-verde">l</span><span class="g-rojo">e</span><span class="g-gris"> Pay</span>
                    </div>
                    <span class="nombre-metodo">Google Pay</span>
                </button>

                <button type="button" class="boton-metodo" data-metodo="bizum" onclick="elegirMetodo('bizum')">
                    <div class="logo-bizum">bizum</div>
                    <span class="nombre-metodo">Bizum</span>
                </button>
            </div>

            <form method="POST" action="procesarpago.php" id="form-pago">
                <input type="hidden" name="metodo_pago" id="input-metodo" value="tarjeta">

                <div id="bloque-tarjeta" class="bloque-metodo bloque-activo">
                    <h3 class="subtitulo-metodo">DATOS DE LA TARJETA</h3>
                    <div class="campos-tarjeta">
                        <div class="campo-form campo-ancho">
                            <label>Numero de tarjeta</label>
                            <input type="text" id="num-tarjeta" name="num_tarjeta" maxlength="19" placeholder="0000 0000 0000 0000" oninput="formatearNumero(this)">
                        </div>
                        <div class="campo-form">
                            <label>Titular</label>
                            <input type="text" name="titular" placeholder="NOMBRE APELLIDO" style="text-transform: uppercase;">
                        </div>
                        <div class="campo-form">
                            <label>Caducidad (MM/AA)</label>
                            <input type="text" id="caducidad" name="caducidad" maxlength="5" placeholder="MM/AA" oninput="formatearCaducidad(this)">
                        </div>
                        <div class="campo-form">
                            <label>CVV</label>
                            <input type="text" name="cvv" maxlength="4" placeholder="123" pattern="[0-9]*" inputmode="numeric">
                        </div>
                    </div>
                </div>

                <div id="bloque-paypal" class="bloque-metodo">
                    <div class="bloque-redireccion">
                        <p>Seras redirigido a <strong>PayPal</strong> para completar el pago de forma segura.</p>
                        <p class="texto-secundario">Inicia sesion en tu cuenta PayPal para confirmar.</p>
                    </div>
                </div>

                <div id="bloque-apple" class="bloque-metodo">
                    <div class="bloque-redireccion">
                        <p>Confirma el pago con <strong>Touch ID</strong> o <strong>Face ID</strong> en tu dispositivo Apple.</p>
                        <p class="texto-secundario">Asegurate de tener una tarjeta configurada en Wallet.</p>
                    </div>
                </div>

                <div id="bloque-google" class="bloque-metodo">
                    <div class="bloque-redireccion">
                        <p>Confirma el pago con tu cuenta de <strong>Google Pay</strong>.</p>
                        <p class="texto-secundario">Recibiras una notificacion en tu telefono para autorizar.</p>
                    </div>
                </div>

                <div id="bloque-bizum" class="bloque-metodo">
                    <div class="bloque-redireccion">
                        <p>Introduce tu numero de telefono asociado a <strong>Bizum</strong>.</p>
                        <div class="campos-tarjeta">
                            <div class="campo-form campo-ancho">
                                <label>Numero de telefono</label>
                                <input type="tel" name="telefono_bizum" maxlength="9" placeholder="600000000" pattern="[0-9]{9}">
                            </div>
                        </div>
                        <p class="texto-secundario">Recibiras una notificacion en tu app del banco.</p>
                    </div>
                </div>

                <div class="acciones-pago">
                    <a href="tienda.php" class="boton-cancelar-pago">CANCELAR</a>
                    <button type="submit" class="boton-pagar">
                        PAGAR <?php echo number_format($total_final, 2); ?> €
                    </button>
                </div>
            </form>
        </section>

    </main>

    <script>
        function elegirMetodo(metodo) {
            var botones = document.querySelectorAll('.boton-metodo');
            for (var i = 0; i < botones.length; i++) {
                botones[i].classList.remove('activo');
            }
            document.querySelector('[data-metodo="' + metodo + '"]').classList.add('activo');

            var bloques = document.querySelectorAll('.bloque-metodo');
            for (var i = 0; i < bloques.length; i++) {
                bloques[i].classList.remove('bloque-activo');
            }
            document.getElementById('bloque-' + metodo).classList.add('bloque-activo');

            document.getElementById('input-metodo').value = metodo;
        }

        function formatearNumero(campo) {
            var valor = campo.value.replace(/\s/g, '').replace(/\D/g, '');
            var formato = '';
            for (var i = 0; i < valor.length; i++) {
                if (i > 0 && i % 4 == 0) formato += ' ';
                formato += valor[i];
            }
            campo.value = formato;
        }

        function formatearCaducidad(campo) {
            var valor = campo.value.replace(/\D/g, '');
            if (valor.length >= 3) {
                campo.value = valor.substring(0, 2) + '/' + valor.substring(2, 4);
            } else {
                campo.value = valor;
            }
        }
    </script>

    <script src="cargando.js"></script>
</body>
</html>
