<?php
session_start();

if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header("Location: iniciosesion.php");
    exit();
}

require 'loginapp.php';
$conexion = mysqli_connect($db_hostname, $db_username, $db_password, $db_database, $db_port);

$COSTE_FIJO_PRODUCTO = 20;

if (isset($_POST['guardar_usuario'])) {
    $codigo     = (int) $_POST['cod'];
    $nombre     = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $email      = mysqli_real_escape_string($conexion, $_POST['email']);
    $contrasena = $_POST['pass'];
    $rol        = mysqli_real_escape_string($conexion, $_POST['rol']);

    $nombre_foto = 'default.png';
    $hay_foto_nueva = false;

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {

        $directorio = "uploads/";
        if (!is_dir($directorio)) {
            mkdir($directorio, 0777, true);
        }

        $extension = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $extensiones_permitidas = array('png', 'jpg', 'jpeg');

        if (in_array($extension, $extensiones_permitidas)) {
            $nombre_foto = "user_" . time() . "_" . $codigo . "." . $extension;
            move_uploaded_file($_FILES['foto']['tmp_name'], $directorio . $nombre_foto);
            $hay_foto_nueva = true;
        }
    }

    if (!empty($contrasena)) {
        $contrasena_cifrada = md5($contrasena);
    } else {
        $contrasena_cifrada = '';
    }

    $resultado_comprobar = mysqli_query($conexion, "SELECT CodUsuario FROM usuarios WHERE CodUsuario = '$codigo'");

    if (mysqli_num_rows($resultado_comprobar) > 0) {
        if (!empty($contrasena_cifrada)) {
            $trozo_contrasena = ", contrasenia='$contrasena_cifrada'";
        } else {
            $trozo_contrasena = "";
        }

        if ($hay_foto_nueva == true) {
            $trozo_foto = ", foto='$nombre_foto'";
        } else {
            $trozo_foto = "";
        }

        $consulta = "UPDATE usuarios
                     SET Nombre='$nombre', email='$email', rol='$rol' $trozo_contrasena $trozo_foto
                     WHERE CodUsuario='$codigo'";
    } else {
        $dni_provisional = "TEMP" . $codigo;
        $consulta = "INSERT INTO usuarios (CodUsuario, DNI, Nombre, email, contrasenia, rol, foto)
                     VALUES ('$codigo', '$dni_provisional', '$nombre', '$email', '$contrasena_cifrada', '$rol', '$nombre_foto')";
    }

    mysqli_query($conexion, $consulta);
    header("Location: paneladmin.php?seccion=usuarios");
    exit();
}

if (isset($_GET['del_user'])) {
    $id_borrar = (int) $_GET['del_user'];
    mysqli_query($conexion, "DELETE FROM usuarios WHERE CodUsuario = '$id_borrar'");
    header("Location: paneladmin.php?seccion=usuarios");
    exit();
}

if (isset($_POST['guardar_producto'])) {
    $cod_producto = (int) $_POST['codp'];
    $marca        = mysqli_real_escape_string($conexion, $_POST['marca']);
    $precio       = (float) $_POST['precio'];
    $stock        = (int) $_POST['stock'];

    $consulta = "INSERT INTO productos (CodProd, Marca, Precio, stock)
                 VALUES ('$cod_producto', '$marca', '$precio', '$stock')
                 ON DUPLICATE KEY UPDATE Marca='$marca', Precio='$precio', stock='$stock'";
    mysqli_query($conexion, $consulta);
    header("Location: paneladmin.php?seccion=productos");
    exit();
}

if (isset($_GET['del_prod'])) {
    $id_producto = (int) $_GET['del_prod'];
    mysqli_query($conexion, "DELETE FROM productos WHERE CodProd = '$id_producto'");
    header("Location: paneladmin.php?seccion=productos");
    exit();
}

if (isset($_GET['seccion'])) {
    $seccion_actual = $_GET['seccion'];
} else {
    $seccion_actual = '';
}

$datos_editar_usuario = null;
if (isset($_GET['edit_user'])) {
    $id_editar = (int) $_GET['edit_user'];
    $resultado = mysqli_query($conexion, "SELECT * FROM usuarios WHERE CodUsuario = '$id_editar'");
    if ($resultado && mysqli_num_rows($resultado) > 0) {
        $datos_editar_usuario = mysqli_fetch_assoc($resultado);
        $seccion_actual = 'usuarios';
    }
}

$datos_editar_producto = null;
if (isset($_GET['edit_prod'])) {
    $id_editar_prod = (int) $_GET['edit_prod'];
    $resultado_prod = mysqli_query($conexion, "SELECT * FROM productos WHERE CodProd = '$id_editar_prod'");
    if ($resultado_prod && mysqli_num_rows($resultado_prod) > 0) {
        $datos_editar_producto = mysqli_fetch_assoc($resultado_prod);
        $seccion_actual = 'productos';
    }
}

$lista_usuarios  = mysqli_query($conexion, "SELECT * FROM usuarios ORDER BY CodUsuario ASC");
$lista_productos = mysqli_query($conexion, "SELECT * FROM productos ORDER BY CodProd ASC");

if (isset($_GET['fecha_desde']) && $_GET['fecha_desde'] != '') {
    $fecha_desde = $_GET['fecha_desde'];
} else {
    $fecha_desde = '';
}

if (isset($_GET['fecha_hasta']) && $_GET['fecha_hasta'] != '') {
    $fecha_hasta = $_GET['fecha_hasta'];
} else {
    $fecha_hasta = '';
}

$where_fecha = '';
$where_fecha_v = '';
if ($fecha_desde != '' && $fecha_hasta != '') {
    $fd = mysqli_real_escape_string($conexion, $fecha_desde);
    $fh = mysqli_real_escape_string($conexion, $fecha_hasta);
    $where_fecha   = " WHERE FechaVenta BETWEEN '$fd' AND '$fh'";
    $where_fecha_v = " WHERE v.FechaVenta BETWEEN '$fd' AND '$fh'";
} elseif ($fecha_desde != '') {
    $fd = mysqli_real_escape_string($conexion, $fecha_desde);
    $where_fecha   = " WHERE FechaVenta >= '$fd'";
    $where_fecha_v = " WHERE v.FechaVenta >= '$fd'";
} elseif ($fecha_hasta != '') {
    $fh = mysqli_real_escape_string($conexion, $fecha_hasta);
    $where_fecha   = " WHERE FechaVenta <= '$fh'";
    $where_fecha_v = " WHERE v.FechaVenta <= '$fh'";
}

$ingresos_totales = 0;
$unidades_totales = 0;
$num_ventas = 0;

$resultado_totales = mysqli_query($conexion, "SELECT SUM(total) AS ingresos, SUM(cantidad) AS unidades, COUNT(*) AS num FROM ventas" . $where_fecha);
if ($resultado_totales) {
    $fila_totales = mysqli_fetch_assoc($resultado_totales);
    $ingresos_totales = (float) $fila_totales['ingresos'];
    $unidades_totales = (int) $fila_totales['unidades'];
    $num_ventas = (int) $fila_totales['num'];
}

$costes_totales = $unidades_totales * $COSTE_FIJO_PRODUCTO;
$beneficio_total = $ingresos_totales - $costes_totales;

if ($ingresos_totales > 0) {
    $margen = ($beneficio_total / $ingresos_totales) * 100;
} else {
    $margen = 0;
}

$ventas_por_marca = array();
$consulta_marca = "SELECT p.Marca, SUM(v.cantidad) AS uds, SUM(v.total) AS ing
                   FROM ventas v
                   INNER JOIN productos p ON v.CodProd = p.CodProd"
                   . $where_fecha_v .
                  " GROUP BY p.Marca
                   ORDER BY ing DESC";
$resultado_marca = mysqli_query($conexion, $consulta_marca);
if ($resultado_marca) {
    while ($fila = mysqli_fetch_assoc($resultado_marca)) {
        $uds = (int) $fila['uds'];
        $ing = (float) $fila['ing'];
        $cos = $uds * $COSTE_FIJO_PRODUCTO;
        $ventas_por_marca[] = array(
            'marca'     => $fila['Marca'],
            'uds'       => $uds,
            'ingresos'  => $ing,
            'costes'    => $cos,
            'beneficio' => $ing - $cos
        );
    }
}

$max_ingresos_marca = 0;
foreach ($ventas_por_marca as $m) {
    if ($m['ingresos'] > $max_ingresos_marca) {
        $max_ingresos_marca = $m['ingresos'];
    }
}
if ($max_ingresos_marca == 0) {
    $max_ingresos_marca = 1;
}

$top_productos = array();
$consulta_top = "SELECT p.CodProd, p.Descripción, p.Marca, SUM(v.cantidad) AS uds, SUM(v.total) AS ing
                 FROM ventas v
                 INNER JOIN productos p ON v.CodProd = p.CodProd"
                 . $where_fecha_v .
                " GROUP BY p.CodProd
                 ORDER BY ing DESC
                 LIMIT 5";
$resultado_top = mysqli_query($conexion, $consulta_top);
if ($resultado_top) {
    $pos = 1;
    while ($fila = mysqli_fetch_assoc($resultado_top)) {
        $uds = (int) $fila['uds'];
        $ing = (float) $fila['ing'];
        $cos = $uds * $COSTE_FIJO_PRODUCTO;
        $top_productos[] = array(
            'pos'       => $pos,
            'nombre'    => $fila['Marca'] . ' - ' . $fila['Descripción'],
            'uds'       => $uds,
            'ingresos'  => $ing,
            'costes'    => $cos,
            'beneficio' => $ing - $cos
        );
        $pos++;
    }
}

$historial_ventas = array();
$consulta_historial = "SELECT v.CodVenta, v.FechaVenta, v.cantidad, v.total,
                              u.Nombre AS nombre_user, u.foto AS foto_user,
                              p.Descripción AS nombre_prod, p.Marca AS marca_prod
                       FROM ventas v
                       LEFT JOIN usuarios u  ON v.CodUsuario = u.CodUsuario
                       LEFT JOIN productos p ON v.CodProd    = p.CodProd"
                       . $where_fecha_v .
                      " ORDER BY v.FechaVenta DESC, v.CodVenta DESC";
$resultado_historial = mysqli_query($conexion, $consulta_historial);
if ($resultado_historial) {
    while ($fila = mysqli_fetch_assoc($resultado_historial)) {
        $uds = (int) $fila['cantidad'];
        $ing = (float) $fila['total'];
        $cos = $uds * $COSTE_FIJO_PRODUCTO;
        $historial_ventas[] = array(
            'cod_venta'   => $fila['CodVenta'],
            'fecha'       => $fila['FechaVenta'],
            'usuario'     => $fila['nombre_user'] ? $fila['nombre_user'] : 'Usuario eliminado',
            'foto'        => $fila['foto_user'],
            'producto'    => ($fila['marca_prod'] ? $fila['marca_prod'] . ' - ' : '') . ($fila['nombre_prod'] ? $fila['nombre_prod'] : 'Producto eliminado'),
            'uds'         => $uds,
            'ingresos'    => $ing,
            'costes'      => $cos,
            'beneficio'   => $ing - $cos
        );
    }
}

function obtener_foto($foto_bd) {
    if (empty($foto_bd)) {
        return 'uploads/default.png';
    }
    if (strlen($foto_bd) < 255 && file_exists('uploads/' . $foto_bd)) {
        return 'uploads/' . $foto_bd;
    }
    if (strlen($foto_bd) >= 255) {
        return 'data:image/jpeg;base64,' . base64_encode($foto_bd);
    }
    return 'uploads/default.png';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel admin - FightFuel</title>
    <link rel="stylesheet" href="paneladmin.css">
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
        <p class="texto-carga">Panel administrador</p>
        <div class="barra-carga">
            <div class="barra-carga-relleno"></div>
        </div>
        <p class="subtexto-carga">SISTEMA FIGHTFUEL v1.0</p>
    </div>

    <header class="cabecera-admin">
        <h1>COMISIONADO: <?php echo strtoupper(htmlspecialchars($_SESSION['nombre'])); ?></h1>
        <a href="Salir.php" class="boton-salir">CERRAR SESION</a>
    </header>

    <main class="contenedor-admin">

        <?php if ($seccion_actual == ''): ?>

            <h2 class="titulo-seleccion">PANEL DEL COMISIONADO</h2>
            <p class="subtitulo-seleccion">Selecciona la zona del octagono que quieres gestionar</p>
            <div class="rejilla-secciones">
                <a href="paneladmin.php?seccion=usuarios" class="tarjeta-seccion">
                    <div class="icono-seccion">👥</div>
                    <h3>GUERREROS</h3>
                    <p>Alta, baja y modificacion de usuarios registrados en el sistema</p>
                </a>
                <a href="paneladmin.php?seccion=productos" class="tarjeta-seccion">
                    <div class="icono-seccion">🥊</div>
                    <h3>ARMERIA</h3>
                    <p>Gestion del catalogo de productos y stock de la tienda</p>
                </a>
                <a href="paneladmin.php?seccion=ventas" class="tarjeta-seccion">
                    <div class="icono-seccion">💰</div>
                    <h3>BOTIN</h3>
                    <p>Estadisticas, ingresos, costes y beneficios de la tienda</p>
                </a>
            </div>

        <?php else: ?>

            <div class="cabecera-seccion">
                <a href="paneladmin.php" class="enlace-volver-seccion">‹ VOLVER AL PANEL</a>
                <div class="pestanas-admin">
                    <a href="paneladmin.php?seccion=usuarios"  class="pestana <?php echo $seccion_actual == 'usuarios'  ? 'pestana-activa' : ''; ?>">GUERREROS</a>
                    <a href="paneladmin.php?seccion=productos" class="pestana <?php echo $seccion_actual == 'productos' ? 'pestana-activa' : ''; ?>">ARMERIA</a>
                    <a href="paneladmin.php?seccion=ventas"    class="pestana <?php echo $seccion_actual == 'ventas'    ? 'pestana-activa' : ''; ?>">BOTIN</a>
                </div>
            </div>

            <?php if ($seccion_actual == 'usuarios'): ?>

            <section class="caja-panel">
                <h2 class="titulo-panel">Gestion de guerreros</h2>

                <form method="POST" enctype="multipart/form-data" class="form-admin">
                    <input type="number" name="cod" placeholder="ID guerrero" required
                           value="<?php echo $datos_editar_usuario ? $datos_editar_usuario['CodUsuario'] : ''; ?>"
                           <?php echo $datos_editar_usuario ? 'readonly' : ''; ?>>

                    <input type="text" name="nombre" placeholder="Nombre completo"
                           value="<?php echo $datos_editar_usuario ? htmlspecialchars($datos_editar_usuario['Nombre']) : ''; ?>" required>

                    <input type="email" name="email" placeholder="Email"
                           value="<?php echo $datos_editar_usuario ? htmlspecialchars($datos_editar_usuario['email']) : ''; ?>" required>

                    <input type="text" name="pass" placeholder="Contraseña (vacio = no cambiar)">

                    <select name="rol">
                        <option value="usuario" <?php echo ($datos_editar_usuario && $datos_editar_usuario['rol'] == 'usuario') ? 'selected' : ''; ?>>GUERRERO</option>
                        <option value="admin"   <?php echo ($datos_editar_usuario && $datos_editar_usuario['rol'] == 'admin')   ? 'selected' : ''; ?>>ADMIN</option>
                    </select>

                    <label class="campo-archivo">
                        Foto:
                        <input type="file" name="foto" accept="image/*">
                    </label>

                    <div class="acciones-form">
                        <button type="submit" name="guardar_usuario" class="boton-principal">
                            <?php echo $datos_editar_usuario ? 'GUARDAR CAMBIOS' : 'AÑADIR GUERRERO'; ?>
                        </button>
                        <?php if ($datos_editar_usuario): ?>
                            <a href="paneladmin.php?seccion=usuarios" class="enlace-cancelar">Cancelar</a>
                        <?php endif; ?>
                    </div>
                </form>

                <div class="tabla-scroll">
                    <table>
                        <thead>
                            <tr>
                                <th>FOTO</th>
                                <th>ID</th>
                                <th>NOMBRE</th>
                                <th>EMAIL</th>
                                <th>ROL</th>
                                <th>ACCIONES</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($fila = mysqli_fetch_assoc($lista_usuarios)): ?>
                                <tr>
                                    <td>
                                        <img src="<?php echo obtener_foto($fila['foto']); ?>" class="mini-foto" alt="">
                                    </td>
                                    <td><?php echo $fila['CodUsuario']; ?></td>
                                    <td class="resaltado"><?php echo htmlspecialchars($fila['Nombre']); ?></td>
                                    <td><?php echo htmlspecialchars($fila['email']); ?></td>
                                    <td class="rol-tag"><?php echo strtoupper($fila['rol']); ?></td>
                                    <td class="acciones-td">
                                        <a href="paneladmin.php?edit_user=<?php echo $fila['CodUsuario']; ?>" class="enlace-editar">Editar</a>
                                        <a href="paneladmin.php?del_user=<?php echo $fila['CodUsuario']; ?>"
                                           class="enlace-eliminar"
                                           onclick="return confirm('¿Seguro que quieres eliminar este usuario?');">Eliminar</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <?php elseif ($seccion_actual == 'productos'): ?>

            <section class="caja-panel">
                <h2 class="titulo-panel">Armeria de combate</h2>

                <form method="POST" class="form-admin">
                    <input type="number" name="codp" placeholder="ID producto" required
                           value="<?php echo $datos_editar_producto ? $datos_editar_producto['CodProd'] : ''; ?>"
                           <?php echo $datos_editar_producto ? 'readonly' : ''; ?>>

                    <input type="text" name="marca" placeholder="Marca / Articulo"
                           value="<?php echo $datos_editar_producto ? htmlspecialchars($datos_editar_producto['Marca']) : ''; ?>" required>

                    <input type="number" step="0.01" name="precio" placeholder="Precio (€)"
                           value="<?php echo $datos_editar_producto ? $datos_editar_producto['Precio'] : ''; ?>" required>

                    <input type="number" name="stock" placeholder="Stock"
                           value="<?php echo $datos_editar_producto ? $datos_editar_producto['stock'] : ''; ?>" required>

                    <div class="acciones-form">
                        <button type="submit" name="guardar_producto" class="boton-principal">
                            <?php echo $datos_editar_producto ? 'GUARDAR CAMBIOS' : 'GUARDAR EN ALMACEN'; ?>
                        </button>
                        <?php if ($datos_editar_producto): ?>
                            <a href="paneladmin.php?seccion=productos" class="enlace-cancelar">Cancelar</a>
                        <?php endif; ?>
                    </div>
                </form>

                <div class="tabla-scroll">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>PRODUCTO</th>
                                <th>PRECIO</th>
                                <th>STOCK</th>
                                <th>ACCIONES</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($producto = mysqli_fetch_assoc($lista_productos)): ?>
                                <tr>
                                    <td><?php echo $producto['CodProd']; ?></td>
                                    <td class="resaltado"><?php echo htmlspecialchars($producto['Marca']); ?></td>
                                    <td class="precio-celda"><?php echo number_format($producto['Precio'], 2); ?> €</td>
                                    <td><?php echo $producto['stock']; ?></td>
                                    <td class="acciones-td">
                                        <a href="paneladmin.php?edit_prod=<?php echo $producto['CodProd']; ?>" class="enlace-editar">Editar</a>
                                        <a href="paneladmin.php?del_prod=<?php echo $producto['CodProd']; ?>"
                                           class="enlace-eliminar"
                                           onclick="return confirm('¿Seguro que quieres borrar este producto?');">Borrar</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <?php elseif ($seccion_actual == 'ventas'): ?>

            <section class="caja-panel panel-ventas">
                <h2 class="titulo-panel">Gestor de botin</h2>
                <p class="nota-margen">Coste fijo aplicado por unidad vendida: <?php echo $COSTE_FIJO_PRODUCTO; ?> €</p>

                <div class="bloque-filtro">
                    <form method="GET" action="paneladmin.php" class="filtro-fechas">
                        <input type="hidden" name="seccion" value="ventas">
                        <div class="campo-fecha">
                            <label>Desde</label>
                            <input type="date" name="fecha_desde" value="<?php echo htmlspecialchars($fecha_desde); ?>">
                        </div>
                        <div class="campo-fecha">
                            <label>Hasta</label>
                            <input type="date" name="fecha_hasta" value="<?php echo htmlspecialchars($fecha_hasta); ?>">
                        </div>
                        <button type="submit" class="boton-filtrar">APLICAR</button>
                        <a href="paneladmin.php?seccion=ventas" class="boton-reset">RESET</a>
                    </form>
                    <div class="atajos-fecha">
                        <a href="paneladmin.php?seccion=ventas&fecha_desde=<?php echo date('Y-m-d'); ?>&fecha_hasta=<?php echo date('Y-m-d'); ?>">HOY</a>
                        <a href="paneladmin.php?seccion=ventas&fecha_desde=<?php echo date('Y-m-d', strtotime('-7 days')); ?>&fecha_hasta=<?php echo date('Y-m-d'); ?>">7 DIAS</a>
                        <a href="paneladmin.php?seccion=ventas&fecha_desde=<?php echo date('Y-m-d', strtotime('-30 days')); ?>&fecha_hasta=<?php echo date('Y-m-d'); ?>">30 DIAS</a>
                        <a href="paneladmin.php?seccion=ventas&fecha_desde=<?php echo date('Y-m-01'); ?>&fecha_hasta=<?php echo date('Y-m-t'); ?>">ESTE MES</a>
                        <a href="paneladmin.php?seccion=ventas&fecha_desde=<?php echo date('Y-01-01'); ?>&fecha_hasta=<?php echo date('Y-12-31'); ?>">ESTE AÑO</a>
                    </div>
                    <?php if ($fecha_desde != '' || $fecha_hasta != ''): ?>
                        <div class="filtro-activo">
                            FILTRO ACTIVO:
                            <?php if ($fecha_desde != '' && $fecha_hasta != ''): ?>
                                del <strong><?php echo date('d/m/Y', strtotime($fecha_desde)); ?></strong> al <strong><?php echo date('d/m/Y', strtotime($fecha_hasta)); ?></strong>
                            <?php elseif ($fecha_desde != ''): ?>
                                desde <strong><?php echo date('d/m/Y', strtotime($fecha_desde)); ?></strong>
                            <?php else: ?>
                                hasta <strong><?php echo date('d/m/Y', strtotime($fecha_hasta)); ?></strong>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="rejilla-kpis">
                    <div class="tarjeta-kpi kpi-ingresos">
                        <span class="kpi-etiqueta">INGRESOS</span>
                        <span class="kpi-valor"><?php echo number_format($ingresos_totales, 2); ?> €</span>
                        <span class="kpi-info"><?php echo $num_ventas; ?> ventas registradas</span>
                    </div>
                    <div class="tarjeta-kpi kpi-coste">
                        <span class="kpi-etiqueta">COSTES</span>
                        <span class="kpi-valor">-<?php echo number_format($costes_totales, 2); ?> €</span>
                        <span class="kpi-info"><?php echo $unidades_totales; ?> uds × <?php echo $COSTE_FIJO_PRODUCTO; ?>€</span>
                    </div>
                    <div class="tarjeta-kpi <?php echo $beneficio_total >= 0 ? 'kpi-beneficio' : 'kpi-perdida'; ?>">
                        <span class="kpi-etiqueta"><?php echo $beneficio_total >= 0 ? 'BENEFICIO NETO' : 'PERDIDAS'; ?></span>
                        <span class="kpi-valor"><?php echo number_format($beneficio_total, 2); ?> €</span>
                        <span class="kpi-info">margen <?php echo number_format($margen, 1); ?> %</span>
                    </div>
                    <div class="tarjeta-kpi kpi-unidades">
                        <span class="kpi-etiqueta">UNIDADES</span>
                        <span class="kpi-valor"><?php echo $unidades_totales; ?></span>
                        <span class="kpi-info">total vendidas</span>
                    </div>
                </div>

                <h3 class="subtitulo-grafica">DESGLOSE POR MARCA</h3>

                <?php if (count($ventas_por_marca) > 0): ?>
                    <div class="grafica-marcas">
                        <?php foreach ($ventas_por_marca as $marca): ?>
                            <?php
                                $ancho_ing = ($marca['ingresos']  / $max_ingresos_marca) * 100;
                                $ancho_cos = ($marca['costes']    / $max_ingresos_marca) * 100;
                                $ancho_ben = (abs($marca['beneficio']) / $max_ingresos_marca) * 100;
                                $clase_ben = $marca['beneficio'] >= 0 ? 'barra-rel-beneficio' : 'barra-rel-coste';
                                $valor_ben = $marca['beneficio'] >= 0 ? 'valor-beneficio' : 'valor-coste';
                            ?>
                            <div class="bloque-marca">
                                <div class="cabecera-marca">
                                    <span class="nombre-marca"><?php echo htmlspecialchars($marca['marca']); ?></span>
                                    <span class="unidades-marca"><?php echo $marca['uds']; ?> uds vendidas</span>
                                </div>

                                <div class="fila-barra">
                                    <span class="etiq-barra">Ingresos</span>
                                    <div class="barra-bg"><div class="barra-rel barra-rel-ingresos" style="width: <?php echo $ancho_ing; ?>%;"></div></div>
                                    <span class="valor-barra valor-ingresos">+<?php echo number_format($marca['ingresos'], 2); ?> €</span>
                                </div>

                                <div class="fila-barra">
                                    <span class="etiq-barra">Costes</span>
                                    <div class="barra-bg"><div class="barra-rel barra-rel-coste" style="width: <?php echo $ancho_cos; ?>%;"></div></div>
                                    <span class="valor-barra valor-coste">-<?php echo number_format($marca['costes'], 2); ?> €</span>
                                </div>

                                <div class="fila-barra">
                                    <span class="etiq-barra">Beneficio</span>
                                    <div class="barra-bg"><div class="barra-rel <?php echo $clase_ben; ?>" style="width: <?php echo $ancho_ben; ?>%;"></div></div>
                                    <span class="valor-barra <?php echo $valor_ben; ?>"><?php echo number_format($marca['beneficio'], 2); ?> €</span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="texto-vacio-ventas">Aun no hay ventas registradas en la tienda</p>
                <?php endif; ?>

                <h3 class="subtitulo-grafica">TOP 5 PRODUCTOS MAS VENDIDOS</h3>
                <div class="tabla-scroll">
                    <table class="tabla-top">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>PRODUCTO</th>
                                <th>UDS</th>
                                <th>INGRESOS</th>
                                <th>COSTES</th>
                                <th>BENEFICIO</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($top_productos) > 0): ?>
                                <?php foreach ($top_productos as $prod): ?>
                                    <tr>
                                        <td class="pos-top">#<?php echo $prod['pos']; ?></td>
                                        <td class="resaltado"><?php echo htmlspecialchars($prod['nombre']); ?></td>
                                        <td><?php echo $prod['uds']; ?></td>
                                        <td class="valor-ingresos">+<?php echo number_format($prod['ingresos'], 2); ?> €</td>
                                        <td class="valor-coste">-<?php echo number_format($prod['costes'], 2); ?> €</td>
                                        <td class="<?php echo $prod['beneficio'] >= 0 ? 'valor-beneficio' : 'valor-coste'; ?>">
                                            <?php echo number_format($prod['beneficio'], 2); ?> €
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="6" style="text-align:center; padding:20px;">Aun no hay ventas registradas</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <h3 class="subtitulo-grafica">HISTORIAL DE VENTAS (<?php echo count($historial_ventas); ?>)</h3>
                <div class="tabla-scroll">
                    <table class="tabla-historial">
                        <thead>
                            <tr>
                                <th>Nº</th>
                                <th>FECHA</th>
                                <th>GUERRERO</th>
                                <th>PRODUCTO</th>
                                <th>UDS</th>
                                <th>INGRESO</th>
                                <th>COSTE</th>
                                <th>BENEFICIO</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($historial_ventas) > 0): ?>
                                <?php foreach ($historial_ventas as $venta): ?>
                                    <tr>
                                        <td class="pos-top">#<?php echo str_pad($venta['cod_venta'], 4, '0', STR_PAD_LEFT); ?></td>
                                        <td><?php echo date('d/m/Y', strtotime($venta['fecha'])); ?></td>
                                        <td class="celda-usuario">
                                            <img src="<?php echo obtener_foto($venta['foto']); ?>" class="mini-foto" alt="">
                                            <span><?php echo htmlspecialchars($venta['usuario']); ?></span>
                                        </td>
                                        <td class="resaltado"><?php echo htmlspecialchars($venta['producto']); ?></td>
                                        <td><?php echo $venta['uds']; ?></td>
                                        <td class="valor-ingresos">+<?php echo number_format($venta['ingresos'], 2); ?> €</td>
                                        <td class="valor-coste">-<?php echo number_format($venta['costes'], 2); ?> €</td>
                                        <td class="<?php echo $venta['beneficio'] >= 0 ? 'valor-beneficio' : 'valor-coste'; ?>">
                                            <?php echo number_format($venta['beneficio'], 2); ?> €
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="8" style="text-align:center; padding:20px;">No hay ventas en este periodo</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <?php endif; ?>

        <?php endif; ?>

    </main>

<?php mysqli_close($conexion); ?>

    <script src="cargando.js"></script>
</body>
</html>
