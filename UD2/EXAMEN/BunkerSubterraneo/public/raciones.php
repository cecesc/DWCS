<?php
session_start();

$catalogo = require_once __DIR__ . '/../src/datos.php';
require_once __DIR__ . '/../src/funciones.php';

// Filtro GET opcional por tipo
$tipo_filtro = $_GET['tipo'] ?? '';
$tipos_validos = ['agua', 'proteina', 'medico', 'todos'];
$error_filtro = '';

$visibles = [];
if ($tipo_filtro !== '' && !in_array($tipo_filtro, $tipos_validos, true)) {
    $error_filtro = "El tipo seleccionado no es válido. Mostrando catálogo completo.";
    $visibles = $catalogo;
} else {
    foreach ($catalogo as $r) {
        if ($tipo_filtro !== '' && $tipo_filtro !== 'todos' && $r['tipo'] !== $tipo_filtro) {
            continue;
        }
        $visibles[] = $r;
    }
}

// Recuperamos mensaje flash de la sesión y lo borramos
$alerta = $_SESSION['alerta'] ?? '';
unset($_SESSION['alerta']);

// Datos de la cesta actual
$cesta = $_SESSION['cesta'] ?? [];
$calorias_brutas  = calcularCaloriasTotales($catalogo, $cesta);
$calorias_finales = aplicarBonoSupervivencia($calorias_brutas);

// Lectura del historial persistente en JSON
$ruta_json = __DIR__ . '/../datos/lotes.json';
$historial = leerLotesJson($ruta_json);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Raciones · Búnker Aegis</title>
</head>
<body>
    <h1>Suministros de Supervivencia · Búnker Aegis</h1>

    <?php if ($alerta !== ''): ?>
        <p><strong>Notificación:</strong> <?= htmlspecialchars($alerta, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <?php if ($error_filtro !== ''): ?>
        <p><em><?= htmlspecialchars($error_filtro, ENT_QUOTES, 'UTF-8') ?></em></p>
    <?php endif; ?>

    <!-- Filtro GET -->
    <form method="GET" action="raciones.php">
        <label>Filtrar por tipo:
            <select name="tipo">
                <option value="todos" <?= $tipo_filtro === 'todos' ? 'selected' : '' ?>>Todos</option>
                <option value="agua" <?= $tipo_filtro === 'agua' ? 'selected' : '' ?>>Agua</option>
                <option value="proteina" <?= $tipo_filtro === 'proteina' ? 'selected' : '' ?>>Proteína</option>
                <option value="medico" <?= $tipo_filtro === 'medico' ? 'selected' : '' ?>>Médico</option>
            </select>
        </label>
        <button type="submit">Filtrar</button>
    </form>

    <!-- Catálogo de raciones -->
    <table border="1" cellpadding="6" style="margin-top:10px;">
        <tr>
            <th>Código</th><th>Nombre</th><th>Tipo</th><th>Calorías (kcal)</th><th>Stock</th><th>Solicitar</th>
        </tr>
        <?php foreach ($visibles as $r): ?>
            <tr>
                <td><?= htmlspecialchars($r['codigo'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($r['nombre'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($r['tipo'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= $r['calorias'] ?></td>
                <td><?= $r['stock'] ?></td>
                <td>
                    <form method="POST" action="procesar.php">
                        <input type="hidden" name="accion" value="anadir">
                        <input type="hidden" name="codigo" value="<?= htmlspecialchars($r['codigo'], ENT_QUOTES, 'UTF-8') ?>">
                        <input type="number" name="cantidad" value="1" min="1" max="<?= $r['stock'] ?>" style="width:55px;">
                        <button type="submit">Añadir</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <hr>
    <h2>Cesta de Raciones Actual (Sesión)</h2>
    <?php if (empty($cesta)): ?>
        <p>No hay raciones seleccionadas en la cesta.</p>
    <?php else: ?>
        <table border="1" cellpadding="6">
            <tr>
                <th>Ración</th><th>Cantidad</th><th>Calorías unit.</th><th>Subtotal (kcal)</th>
            </tr>
            <?php foreach ($cesta as $cod => $cant): ?>
                <?php $item = buscarRacion($catalogo, $cod); ?>
                <?php if ($item !== null): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['nombre'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= $cant ?></td>
                        <td><?= $item['calorias'] ?></td>
                        <td><?= $item['calorias'] * $cant ?></td>
                    </tr>
                <?php endif; ?>
            <?php endforeach; ?>
        </table>

        <ul>
            <li><strong>Calorías brutas totales:</strong> <?= $calorias_brutas ?> kcal</li>
            <li><strong>Calorías finales (con bono > 5000 kcal):</strong> <?= number_format($calorias_finales, 2, ',', '.') ?> kcal</li>
        </ul>

        <!-- Botón POST para vaciar cesta -->
        <form method="POST" action="procesar.php" style="display:inline-block; margin-right:15px;">
            <input type="hidden" name="accion" value="vaciar">
            <button type="submit">Vaciar cesta</button>
        </form>

        <!-- Formulario POST para confirmar lote -->
        <form method="POST" action="procesar.php" style="display:inline-block;">
            <input type="hidden" name="accion" value="confirmar">
            <label>Responsable del lote:
                <input type="text" name="responsable" required>
            </label>
            <button type="submit">Confirmar lote</button>
        </form>
    <?php endif; ?>

    <hr>
    <h2>Historial de Lotes Confirmados (JSON)</h2>
    <?php if (empty($historial)): ?>
        <p>Todavía no se ha confirmado ningún lote.</p>
    <?php else: ?>
        <table border="1" cellpadding="6">
            <tr>
                <th>Fecha</th><th>Responsable</th><th>Raciones (Código: Cant.)</th><th>Calorías finales</th>
            </tr>
            <?php foreach ($historial as $lote): ?>
                <tr>
                    <td><?= htmlspecialchars($lote['fecha'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                    <!-- Escape obligatorio para evitar XSS si el responsable contiene < o & -->
                    <td><?= htmlspecialchars($lote['responsable'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <?php
                        $lista = [];
                        foreach (($lote['cesta'] ?? []) as $c => $q) {
                            $lista[] = htmlspecialchars($c, ENT_QUOTES, 'UTF-8') . ": " . (int)$q;
                        }
                        echo implode(', ', $lista);
                        ?>
                    </td>
                    <td><?= number_format((float)($lote['calorias_finales'] ?? 0), 2, ',', '.') ?> kcal</td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>
