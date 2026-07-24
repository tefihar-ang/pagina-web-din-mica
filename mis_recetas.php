<?php
// Se agrega el include para que este archivo no truene si se abre directo
require_once 'config.php';

$stmt = $pdo->query("SELECT r.*, c.nombre as categoria FROM recetas r
JOIN categorias c ON r.categoria_id = c.id
ORDER BY r.fecha_creacion DESC LIMIT 12");

while ($r = $stmt->fetch()) {
    $titulo = htmlspecialchars($r['titulo']);
    $categoria = htmlspecialchars($r['categoria']);

    $img = imagenReceta($r);
    if ($img['tipo'] === 'imagen') {
        $miniatura = "<img src='" . htmlspecialchars($img['src']) . "' alt='{$titulo}'>";
    } else {
        $miniatura = "<div style='height:180px;background:#ffe4a8;display:flex;align-items:center;justify-content:center;font-size:2.5rem;'>🍽️</div>";
    }

    echo "
    <div class='card' style='display:inline-block; margin:10px; width:280px;'>
        {$miniatura}
        <div style='padding:12px;'>
            <strong>{$titulo}</strong><br>
            <small>{$categoria}</small><br>
            <a href='receta.php?id={$r['id']}'>Ver receta</a>
        </div>
    </div>";
}