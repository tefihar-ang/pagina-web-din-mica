<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mundo del Sabor - Recetas Caseras</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
<h1>🍳 Mundo del Sabor</h1>
<p>Recetas caseras que alegran tu día</p>
</header>
<nav>
<a href="index.php">Inicio</a>
<a href="recetas.php">Recetas</a>
<a href="categorias.php">Categorías</a>
<a href="admin.php">Administrador</a>
</nav>
<div class="search-bar">
<form action="recetas.php" method="GET">
<input type="text" name="buscar" placeholder="Buscar recetas o ingredientes...">
</form>
</div>

<!-- Carrusel -->
<div class="carousel" id="carousel">
<div class="slide active"><img src="https://picsum.photos/id/1080/1200/500" alt=""></div>
<div class="slide"><img src="https://picsum.photos/id/292/1200/500" alt=""></div>
<div class="slide"><img src="https://picsum.photos/id/431/1200/500" alt=""></div>
</div>

<h2 style="text-align:center; margin:40px 0;">Recetas Destacadas</h2>
<div class="cards">
<?php
$stmt = $pdo->query("SELECT * FROM recetas ORDER BY RAND() LIMIT 8");
while ($r = $stmt->fetch()) {
    $titulo = htmlspecialchars($r['titulo']);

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
            <p>{$r['tiempo_preparacion']} min • {$r['porciones']} porciones</p>
            <a href='receta.php?id={$r['id']}'>Ver Receta →</a>
        </div>
    </div>";
}
?>
</div>

<script>
// Carrusel automático
let slideIndex = 0;
const slides = document.querySelectorAll('.slide');
setInterval(() => {
slides[slideIndex].classList.remove('active');
slideIndex = (slideIndex + 1) % slides.length;
slides[slideIndex].classList.add('active');
}, 5000);
</script>

<footer>
<p>&copy; 2026 Mundo del Sabor - Todos los derechos reservados</p>
</footer>
</body>
</html>