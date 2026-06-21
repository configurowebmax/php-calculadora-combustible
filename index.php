<?php
header('Content-Type: text/html; charset=utf-8');
$costo = null; $litros = null;
if ($_POST) {
    $km = (float)($_POST['km'] ?? 0); $consumo = (float)($_POST['consumo'] ?? 0); $precio = (float)($_POST['precio'] ?? 0);
    $litros = $consumo > 0 ? $km / $consumo : 0;
    $costo = $litros * $precio;
}
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Calculadora Combustible y Gastos de Viaje | ConfiguroWeb</title>
<meta name="description" content="Calcula cuánto gastaras en combustible en tu viaje. Estima litros y costo total.">
<meta name="keywords" content="calculadora combustible, gasto gasolina, costo viaje, consumo vehiculo">
<link rel="canonical" href="https://demoscweb.com/github/php-calculadora-combustible/">
<link rel="stylesheet" href="assets/style.css"></head><body>
<header><h1>⛽ Calculadora de Combustible</h1>
<p class="subtitle">Estima el gasto de tu viaje</p></header>
<main><form method="POST">
<label for="km">Distancia del viaje (km)</label><input type="number" step="any" name="km" id="km" value="<?php echo htmlspecialchars($_POST['km']??''); ?>" required>
<label for="consumo">Consumo del vehiculo (km/l)</label><input type="number" step="any" name="consumo" id="consumo" value="<?php echo htmlspecialchars($_POST['consumo']??''); ?>" placeholder="12" required>
<label for="precio">Precio del combustible ($/l)</label><input type="number" step="any" name="precio" id="precio" value="<?php echo htmlspecialchars($_POST['precio']??''); ?>" placeholder="1.5" required>
<button type="submit" class="btn-primary">Calcular gasto</button></form>
<?php if ($costo !== null): ?>
<div class="resultado"><span class="etiqueta">Costo Total del Viaje</span><div class="valor">$<?php echo number_format($costo,2); ?></div></div>
<?php if ($litros > 0): ?>
<p style="text-align:center;margin-top:1rem;color:#94a3b8">Litros necesarios: <strong><?php echo round($litros,2); ?> L</strong></p>
<?php endif; ?>
<?php endif; ?>
<section class="info"><h2>Como se calcula</h2>
<p class="formula">Litros = Distancia / Consumo · Costo = Litros x Precio</p></section>
</main><footer><p>Desarrollado por <a href="https://configuroweb.com" target="_blank">ConfiguroWeb</a></p>
<p>&copy; <?php echo date('Y'); ?> ConfiguroWeb</p></footer></body></html>