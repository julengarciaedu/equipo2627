<?php

declare(strict_types=1);
require_once __DIR__ . '/../src/config.php';
require_once __DIR__ . '/../src/funciones.php';
require __DIR__ . '/../src/datos.php';

$carta = devolverCarta();
$pedido = ['C02' => 2, 'F01' => 1, 'B01' => 2, 'B03' => 1, 'X99' => 1];
$lineas = [];

$hoy = time();
//Para falsear fechas puedo usar mktime
$hoy = mktime(16, 30, 0, 11, 10, 2026);  // martes 10/11/2026 16:30
$nohoy = mktime(16, 30, 0, 11, 14, 2026);  // sábado 14/11/2026 16:30
$nohoy = mktime(18, 0, 0, 11, 10, 2026);   // martes 10/11/2026 18:00
//-- fin falsarius de fechas

foreach ($pedido as $codigo => $cantidad) {
    $producto = $carta[$codigo] ?? null;
    $lineas[] = [
        'codigo'   => $codigo,
        'nombre'   => $producto['nombre'] ?? 'Producto no disponible',
        'precio'   => $producto !== null ? precioVigente($producto, $hoy) : 0.0,
        'cantidad' => $producto !== null ? $cantidad : 0,
    ];
}
$base = 0.0;
foreach ($lineas as $l) {
    $base += $l['precio'] * $l['cantidad'];
}
$descuento = $base >= 20 ? round($base * 0.15, 2) : 0.0;
$baseFinal = $base - $descuento;
$iva = round($baseFinal * 0.10, 2);
$total = $baseFinal + $iva;
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Ticket · <?= NOMBRE_CAFETERIA ?></title>
     <link rel="stylesheet" href="css/equipo.css">
</head>

<body>
    <h1>Ticket mesa 5</h1>
    <table>
        <?php for ($i = 0; $i < count($lineas); $i++): $l = $lineas[$i]; ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= htmlspecialchars($l['nombre']) ?></td>
                <td><?= $l['cantidad'] ?></td>
                <td><?= formatearPrecio($l['precio']) ?></td>
                <td><?= formatearPrecio($l['precio'] * $l['cantidad']) ?></td>
            </tr>
        <?php endfor; ?>
    </table>
    <p>Base: <?= formatearPrecio($base) ?> · Descuento: <?= formatearPrecio($descuento) ?> · IVA 10 %: <?= formatearPrecio($iva) ?> · Total: <?= formatearPrecio($total) ?></p>
</body>

</html>