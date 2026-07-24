<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Receta - Mundo del Sabor</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
<h1>🍳 Mundo del Sabor</h1>
</header>
<nav>
<a href="index.php">Inicio</a>
<a href="recetas.php">Recetas</a>
<a href="categorias.php">Categorías</a>
<a href="admin.php">Administrador</a>
</nav>

<?php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT r.*, c.nombre as categoria FROM recetas r JOIN categorias c ON r.categoria_id = c.id WHERE r.id = ?");
$stmt->execute([$id]);
$r = $stmt->fetch();

function lineasALista($texto) {
    $items = explode("\n", trim($texto));
    $html = "<ul class='lista-ingredientes'>";
    foreach ($items as $item) {
        $item = trim($item);
        if ($item !== '') $html .= "<li>" . htmlspecialchars($item) . "</li>";
    }
    return $html . "</ul>";
}

if ($r):
    $img = imagenReceta($r);
?>

<div class="receta-card">
    <div class="receta-top">
        <div class="receta-foto">
            <?php if ($img['tipo'] === 'imagen'): ?>
                <img src="<?= htmlspecialchars($img['src']) ?>" alt="<?= htmlspecialchars($r['titulo']) ?>">
            <?php else: ?>
                <div style="width:100%;aspect-ratio:1/1;background:#ffe4a8;display:flex;align-items:center;justify-content:center;font-size:3.5rem;border-radius:50% 50% 45% 55% / 55% 45% 55% 45%;">🍽️</div>
            <?php endif; ?>
        </div>

        <div class="receta-datos">
            <p class="receta-categoria"><?= htmlspecialchars($r['categoria']) ?></p>
            <h2><?= htmlspecialchars($r['titulo']) ?></h2>
            <h4>Ingredientes:</h4>
            <?= lineasALista($r['ingredientes']) ?>
        </div>
    </div>

    <div class="receta-info-box">
        <h4>Datos de la receta</h4>
        <div class="info-grid">
            <div><span>⏱️ Tiempo</span><strong><?= (int)$r['tiempo_preparacion'] ?> min</strong></div>
            <div><span>🍽️ Porciones</span><strong><?= (int)$r['porciones'] ?></strong></div>
            <div><span>📂 Categoría</span><strong><?= htmlspecialchars($r['categoria']) ?></strong></div>
        </div>
    </div>

    <div class="receta-preparacion">
        <h4>Preparación</h4>
        <p><?= nl2br(htmlspecialchars($r['preparacion'])) ?></p>
    </div>
</div>

<p style="text-align:center; margin:20px 0 50px;">
    <a href="javascript:history.back()" class="volver">← Volver</a>
</p>

<?php else: ?>
    <div class="alerta alerta-error" style="max-width:500px; margin:50px auto;">Receta no encontrada.</div>
<?php endif; ?>

<footer>
<p>&copy; 2026 Mundo del Sabor - Todos los derechos reservados</p>
</footer>
</body>
</html>