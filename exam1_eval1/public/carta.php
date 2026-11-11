<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/config.php';
require_once __DIR__ . '/../src/funciones.php';
require __DIR__ . '/../src/datos.php';

$carta = devolverCarta();
$hoy = time();
//Para falsear fechas puedo usar mktime
$hoy = mktime(16, 30, 0, 11, 10, 2026);  // martes 10/11/2026 16:30
$nohoy = mktime(16, 30, 0, 11, 14, 2026);  // sábado 14/11/2026 16:30
$nohoy = mktime(18, 0, 0, 11, 10, 2026);   // martes 10/11/2026 18:00
//-- fin falsarius de fechas
$grupos = agruparPorCategoria($carta);
$titulo = 'Carta · ' . NOMBRE_CAFETERIA;

exportarCarta($carta);

?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title><?= $titulo ?></title>
  <link rel="stylesheet" href="css/equipo.css">
</head>
<body>
  <h1><?= $titulo ?></h1>
  <p>Hoy es <?= date('d/m/Y H:i',$hoy) ?><?= esHoraFeliz($hoy) ? ' · ¡Hora feliz en bebidas frías!' : '' ?></p>
  <?php foreach ($grupos as $categoria => $productos): ?>
    <h2><?= htmlspecialchars($categoria) ?> (<?= count($productos) ?>)</h2>
    <table>
      <?php foreach ($productos as $codigo => $p): ?>
        <tr>
          <td><?= $codigo ?></td>
          <td><?= htmlspecialchars($p['nombre']) ?></td>
          <td><?= formatearPrecio(precioVigente($p)) ?></td>
          <td class="<?= claseStock($p['stock']) ?>"><?= estadoStock($p['stock']) ?></td>
        </tr>
      <?php endforeach; ?>
    </table>
  <?php endforeach; ?>
  <footer>
    <p>Generado con PHP <?= PHP_VERSION ?> · Tu IP: <?= htmlspecialchars($_SERVER['REMOTE_ADDR'] ?? 'desconocida') ?></p>
  </footer>
</body>
</html>
