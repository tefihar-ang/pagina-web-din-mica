<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categorías - Mundo del Sabor</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>🍳 Mundo del Sabor</h1>
        <p>Explora nuestras categorías</p>
    </header>

    <nav>
        <a href="index.php">Inicio</a>
        <a href="recetas.php">Recetas</a>
        <a href="categorias.php">Categorías</a>
        <a href="admin.php">Administrador</a>
    </nav>

    <h2 style="text-align:center; margin:50px 0 30px;">Categorías Disponibles</h2>

    <div class="cards">
        <?php
        $stmt = $pdo->query("SELECT * FROM categorias ORDER BY nombre");
        while ($cat = $stmt->fetch()) {
            // Contar recetas por categoría
            $countStmt = $pdo->prepare("SELECT COUNT(*) FROM recetas WHERE categoria_id = ?");
            $countStmt->execute([$cat['id']]);
            $count = $countStmt->fetchColumn();

            $nombre = htmlspecialchars($cat['nombre']);
            $descripcion = htmlspecialchars($cat['descripcion']);

            $img = imagenCategoria($cat);
            if ($img['tipo'] === 'imagen') {
                $portada = "<img src='" . htmlspecialchars($img['src']) . "' style='width:100%;height:230px;object-fit:cover;'>";
            } else {
                $color = htmlspecialchars($img['color']);
                $portada = "<div style='height:230px; background:{$color}; display:flex; align-items:center; justify-content:center; font-size:4rem;'>🍽️</div>";
            }

            echo "
            <div class='card'>
                {$portada}
                <div class='card-content'>
                    <h3>{$nombre}</h3>
                    <p>{$descripcion}</p>
                    <p><strong>{$count}</strong> recetas disponibles</p>
                    <a href='recetas.php?categoria={$cat['id']}'>Ver Recetas de esta categoría →</a>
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