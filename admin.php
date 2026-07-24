<?php
include 'config.php';
// Login ya no es obligatorio: cualquier usuario puede entrar directo como admin.
// (antes: exigirAdmin();)
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrador - Mis Recetas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>🍳 Panel de Administración</h1>
    <p>Administra tus recetas de cocina de forma rápida y sencilla.</p>
</header>

<nav>
    <a href="index.php">🏠 Inicio</a>
    <a href="admin.php">📋 Administrador</a>
    <a href="categorias.php">📂 Ver Categorías</a>
    <a href="admin_categorias.php">🛠️ Administrar Categorías</a>
</nav>

<div class="container">
    <?php
    $mensaje = '';

    // --- Eliminar (por POST, con CSRF) ---
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['eliminar'])) {
        if (!csrfValido($_POST['csrf_token'] ?? null)) {
            $mensaje = "<div class='mensaje' style='background:#f8d7da;'>Token inválido, intenta de nuevo.</div>";
        } else {
            $id = (int)$_POST['eliminar'];
            $stmt = $pdo->prepare("DELETE FROM recetas WHERE id = ?");
            $stmt->execute([$id]);
            $mensaje = "<div class='mensaje' style='background:#f8d7da;'>Receta eliminada</div>";
        }
    }

    // --- Guardar / Editar ---
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['guardar'])) {
        if (!csrfValido($_POST['csrf_token'] ?? null)) {
            $mensaje = "<div class='mensaje' style='background:#f8d7da;'>Token inválido, recarga la página e intenta de nuevo.</div>";
        } else {
            $id             = isset($_POST['id']) ? (int)$_POST['id'] : 0;
            $categoria_id   = (int)$_POST['categoria_id'];
            $titulo         = trim($_POST['titulo'] ?? '');
            $ingredientes   = trim($_POST['ingredientes'] ?? '');
            $preparacion    = trim($_POST['preparacion'] ?? '');
            $tiempo         = (int)($_POST['tiempo_preparacion'] ?? 30);
            $porciones      = (int)($_POST['porciones'] ?? 4);
            $imagen         = $_POST['imagen_actual'] ?? '';
            $errorArchivo   = '';

            $resultadoImagen = subirImagen($_FILES['imagen'] ?? ['error' => UPLOAD_ERR_NO_FILE]);
            if (!$resultadoImagen['ok']) {
                $errorArchivo = $resultadoImagen['error'];
            } elseif ($resultadoImagen['nombre'] !== null) {
                $imagen = $resultadoImagen['nombre'];
            }

            if ($errorArchivo) {
                $mensaje = "<div class='mensaje' style='background:#f8d7da;'>" . htmlspecialchars($errorArchivo) . "</div>";
            } elseif ($titulo === '' || $ingredientes === '' || $preparacion === '') {
                $mensaje = "<div class='mensaje' style='background:#f8d7da;'>Completa todos los campos obligatorios.</div>";
            } else {
                if ($id > 0) {
                    $stmt = $pdo->prepare("UPDATE recetas SET categoria_id=?, titulo=?, imagen=?, ingredientes=?, preparacion=?, tiempo_preparacion=?, porciones=? WHERE id=?");
                    $stmt->execute([$categoria_id, $titulo, $imagen, $ingredientes, $preparacion, $tiempo, $porciones, $id]);
                } else {
                    $stmt = $pdo->prepare("INSERT INTO recetas (categoria_id, titulo, imagen, ingredientes, preparacion, tiempo_preparacion, porciones, es_propia) VALUES (?, ?, ?, ?, ?, ?, ?, 1)");
                    $stmt->execute([$categoria_id, $titulo, $imagen, $ingredientes, $preparacion, $tiempo, $porciones]);
                }
                $mensaje = "<div class='mensaje' style='background:#d4edda;'>¡Operación realizada con éxito!</div>";
            }
        }
    }

    echo $mensaje;

    $edit = null;
    if (isset($_GET['edit'])) {
        $stmt = $pdo->prepare("SELECT * FROM recetas WHERE id = ?");
        $stmt->execute([(int)$_GET['edit']]);
        $edit = $stmt->fetch();
    }
    ?>

    <!-- Formulario -->
    <h2 style="text-align:center;margin:40px 0;color:#d63384;">
        <?= $edit ? '✏️ Editar Receta' : '➕ Agregar Nueva Receta' ?>
    </h2>
    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken()) ?>">
        <?php if ($edit): ?>
            <input type="hidden" name="id" value="<?= (int)$edit['id'] ?>">
            <input type="hidden" name="imagen_actual" value="<?= htmlspecialchars($edit['imagen']) ?>">
        <?php endif; ?>

        <select name="categoria_id" required>
            <?php
            $cats = $pdo->query("SELECT * FROM categorias")->fetchAll();
            foreach ($cats as $c) {
                $selected = ($edit && $edit['categoria_id'] == $c['id']) ? 'selected' : '';
                echo "<option value='" . (int)$c['id'] . "' $selected>" . htmlspecialchars($c['nombre']) . "</option>";
            }
            ?>
        </select>

        <input type="text" name="titulo" value="<?= htmlspecialchars($edit['titulo'] ?? '') ?>" placeholder="Título" required>
        <input type="file" name="imagen" accept="image/jpeg,image/png,image/webp,image/gif">

        <?php if ($edit && $edit['imagen']): ?>
            <div style="text-align:center;margin:15px 0;">
                <img src="imagenes/<?= htmlspecialchars($edit['imagen']) ?>"
                     width="180"
                     style="border-radius:15px;box-shadow:0 8px 20px rgba(0,0,0,.2);">
            </div>
        <?php endif; ?>

        <textarea name="ingredientes" rows="6" placeholder="Un ingrediente por línea" required><?= htmlspecialchars($edit['ingredientes'] ?? '') ?></textarea>
        <textarea name="preparacion" rows="8" placeholder="Un paso por línea" required><?= htmlspecialchars($edit['preparacion'] ?? '') ?></textarea>

        <input type="number" name="tiempo_preparacion" value="<?= (int)($edit['tiempo_preparacion'] ?? 30) ?>" min="1">
        <input type="number" name="porciones" value="<?= (int)($edit['porciones'] ?? 4) ?>" min="1">

        <button type="submit" name="guardar"><?= $edit ? 'Guardar Cambios' : 'Guardar Receta' ?></button>
    </form>

    <hr>
    <h2>Mis Recetas Creadas</h2>
    <div style="display:flex; flex-wrap:wrap; gap:15px;">
        <?php
        $stmt = $pdo->query("SELECT r.*, c.nombre as categoria FROM recetas r
                            JOIN categorias c ON r.categoria_id = c.id
                            WHERE r.es_propia = 1
                            ORDER BY r.fecha_creacion DESC");

        while ($r = $stmt->fetch()) {
            $titulo = htmlspecialchars($r['titulo']);
            $categoria = htmlspecialchars($r['categoria']);
            $tokenBorrar = htmlspecialchars(csrfToken());

            $img = imagenReceta($r);
            if ($img['tipo'] === 'imagen') {
                $miniatura = "<img src='" . htmlspecialchars($img['src']) . "' alt='{$titulo}'>";
            } else {
                $miniatura = "<div style='height:180px;background:#ffe4a8;display:flex;align-items:center;justify-content:center;font-size:2.5rem;'>🍽️</div>";
            }

            echo "
            <div class='card'>
                {$miniatura}
                <div style='padding:15px;'>
                    <h3>{$titulo}</h3>
                    <small>{$categoria}</small><br><br>
                    <a href='receta.php?id={$r['id']}' style='color:#28a745;'>Ver</a> |
                    <a href='admin.php?edit={$r['id']}' class='btn-edit'>Editar</a> |
                    <form method='POST' style='display:inline;' onsubmit=\"return confirm('¿Eliminar esta receta?');\">
                        <input type='hidden' name='csrf_token' value='{$tokenBorrar}'>
                        <input type='hidden' name='eliminar' value='{$r['id']}'>
                        <button type='submit' class='btn-delete' style='background:none;border:none;color:#c0392b;cursor:pointer;padding:0;'>Eliminar</button>
                    </form>
                </div>
            </div>";
        }
        ?>
    </div>
</div>
</body>
</html>
