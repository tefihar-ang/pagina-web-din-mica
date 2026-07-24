<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Todas las Recetas - Mundo del Sabor</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
<h1>🍳 Mundo del Sabor</h1>
<p>Recetas caseras deliciosas y fáciles</p>
</header>
<nav>
<a href="index.php">Inicio</a>
<a href="recetas.php">Recetas</a>
<a href="categorias.php">Categorías</a>
<a href="admin.php">Administrador</a>
</nav>
<div class="search-bar">
<form action="recetas.php" method="GET">
<input type="text" name="buscar" placeholder="Buscar recetas o ingredientes..."
value="<?= htmlspecialchars($_GET['buscar'] ?? '') ?>">
</form>
</div>

<h2 style="text-align:center; margin:40px 0;">Todas las Recetas</h2>
<div class="cards">
<?php
$buscar = isset($_GET['buscar']) ? "%" . $_GET['buscar'] . "%" : "%";
$categoria = isset($_GET['categoria']) ? (int)$_GET['categoria'] : 0;

$sql = "SELECT r.*, c.nombre as categoria FROM recetas r
        JOIN categorias c ON r.categoria_id = c.id
        WHERE (r.titulo LIKE ? OR r.ingredientes LIKE ?)";
$params = [$buscar, $buscar];

if ($categoria > 0) {
    $sql .= " AND r.categoria_id = ?";
    $params[] = $categoria;
}

$sql .= " ORDER BY r.fecha_creacion DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

while ($r = $stmt->fetch()) {
    $titulo = htmlspecialchars($r['titulo']);
    $categoriaNombre = htmlspecialchars($r['categoria']);

    $img = imagenReceta($r);
    if ($img['tipo'] === 'imagen') {
        $miniatura = "<img src='" . htmlspecialchars($img['src']) . "' alt='{$titulo}'>";
    } else {
        $miniatura = "<div style='height:230px;background:#ffe4a8;display:flex;align-items:center;justify-content:center;font-size:3rem;'>🍽️</div>";
    }

    echo "
    <div class='card'>
        {$miniatura}
        <div class='card-content'>
            <h3>{$titulo}</h3>
            <p>{$categoriaNombre}</p>
            <p><small>{$r['tiempo_preparacion']} min • {$r['porciones']} porciones</small></p>
            <a href='receta.php?id={$r['id']}'>Ver Receta Completa →</a>
        </div>
    </div>";
}
?>
</div>

<footer>
<p>&copy; 2026 Mundo del Sabor - Todos los derechos reservados</p>
</footer>
</body>
</html>