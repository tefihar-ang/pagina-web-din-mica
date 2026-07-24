<?php
include 'config.php';
// Login ya no es obligatorio: cualquier usuario puede entrar directo como admin.
// (antes: exigirAdmin();)

$mensaje = '';

// --- Eliminar ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['eliminar'])) {
    if (!csrfValido($_POST['csrf_token'] ?? null)) {
        $mensaje = "<div class='mensaje' style='background:#f8d7da;'>Token inválido, intenta de nuevo.</div>";
    } else {
        $id = (int)$_POST['eliminar'];

        $stmt = $pdo->prepare("SELECT COUNT(*) FROM recetas WHERE categoria_id = ?");
        $stmt->execute([$id]);

        if ($stmt->fetchColumn() > 0) {
            $mensaje = "<div class='mensaje' style='background:#f8d7da;'>No puedes eliminar una categoría que todavía tiene recetas asignadas.</div>";
        } else {
            $stmt = $pdo->prepare("DELETE FROM categorias WHERE id = ?");
            $stmt->execute([$id]);
            $mensaje = "<div class='mensaje' style='background:#f8d7da;'>Categoría eliminada</div>";
        }
    }
}

// --- Guardar / Editar ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['guardar'])) {
    if (!csrfValido($_POST['csrf_token'] ?? null)) {
        $mensaje = "<div class='mensaje' style='background:#f8d7da;'>Token inválido, recarga la página e intenta de nuevo.</div>";
    } else {
        $id          = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $nombre      = trim($_POST['nombre'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $color       = trim($_POST['color'] ?? '#f8c1d9');
        $imagen      = $_POST['imagen_actual'] ?? '';
        $errorArchivo = '';

        $resultadoImagen = subirImagen($_FILES['imagen'] ?? ['error' => UPLOAD_ERR_NO_FILE]);
        if (!$resultadoImagen['ok']) {
            $errorArchivo = $resultadoImagen['error'];
        } elseif ($resultadoImagen['nombre'] !== null) {
            $imagen = $resultadoImagen['nombre'];
        }

        if ($errorArchivo) {
            $mensaje = "<div class='mensaje' style='background:#f8d7da;'>" . htmlspecialchars($errorArchivo) . "</div>";
        } elseif ($nombre === '') {
            $mensaje = "<div class='mensaje' style='background:#f8d7da;'>El nombre es obligatorio.</div>";
        } else {
            if ($id > 0) {
                $stmt = $pdo->prepare("UPDATE categorias SET nombre=?, descripcion=?, color=?, imagen=? WHERE id=?");
                $stmt->execute([$nombre, $descripcion, $color, $imagen, $id]);
            } else {
                $stmt = $pdo->prepare("INSERT INTO categorias (nombre, descripcion, color, imagen) VALUES (?, ?, ?, ?)");
                $stmt->execute([$nombre, $descripcion, $color, $imagen]);
            }
            $mensaje = "<div class='mensaje' style='background:#d4edda;'>¡Categoría guardada con éxito!</div>";
        }
    }
}

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM categorias WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrar Categorías - Mundo del Sabor</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>🍳 Administrar Categorías</h1>
</header>

<nav>
    <a href="index.php">🏠 Inicio</a>
    <a href="admin.php">📋 Recetas</a>
    <a href="admin_categorias.php">📂 Categorías</a>
</nav>

<div class="container">
    <?= $mensaje ?>

    <h2 style="text-align:center;margin:40px 0;color:#d63384;">
        <?= $edit ? '✏️ Editar Categoría' : '➕ Agregar Nueva Categoría' ?>
    </h2>
    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken()) ?>">
        <?php if ($edit): ?>
            <input type="hidden" name="id" value="<?= (int)$edit['id'] ?>">
            <input type="hidden" name="imagen_actual" value="<?= htmlspecialchars($edit['imagen'] ?? '') ?>">
        <?php endif; ?>

        <input type="text" name="nombre" value="<?= htmlspecialchars($edit['nombre'] ?? '') ?>" placeholder="Nombre de la categoría" required>
        <textarea name="descripcion" rows="3" placeholder="Descripción"><?= htmlspecialchars($edit['descripcion'] ?? '') ?></textarea>

        <label style="display:block;margin:10px 0;">
            Color de respaldo (se usa si la categoría no tiene imagen):
            <input type="color" name="color" value="<?= htmlspecialchars($edit['color'] ?? '#f8c1d9') ?>">
        </label>

        <input type="file" name="imagen" accept="image/jpeg,image/png,image/webp,image/gif">

        <?php if ($edit && !empty($edit['imagen'])): ?>
            <div style="text-align:center;margin:15px 0;">
                <img src="imagenes/<?= htmlspecialchars($edit['imagen']) ?>"
                     width="180"
                     style="border-radius:15px;box-shadow:0 8px 20px rgba(0,0,0,.2);">
            </div>
        <?php endif; ?>

        <button type="submit" name="guardar"><?= $edit ? 'Guardar Cambios' : 'Guardar Categoría' ?></button>
    </form>

    <hr>
    <h2>Categorías Existentes</h2>
    <div style="display:flex; flex-wrap:wrap; gap:15px;">
        <?php
        $stmt = $pdo->query("SELECT * FROM categorias ORDER BY nombre");
        while ($c = $stmt->fetch()) {
            $nombre = htmlspecialchars($c['nombre']);
            $tokenBorrar = htmlspecialchars(csrfToken());

            $img = imagenCategoria($c);
            if ($img['tipo'] === 'imagen') {
                $miniatura = "<img src='" . htmlspecialchars($img['src']) . "' style='width:100%;height:120px;object-fit:cover;'>";
            } else {
                $color = htmlspecialchars($img['color']);
                $miniatura = "<div style='height:120px;background:{$color};display:flex;align-items:center;justify-content:center;font-size:2.5rem;'>🍽️</div>";
            }

            echo "
            <div class='card'>
                {$miniatura}
                <div style='padding:15px;'>
                    <h3>{$nombre}</h3>
                    <a href='admin_categorias.php?edit={$c['id']}' class='btn-edit'>Editar</a> |
                    <form method='POST' style='display:inline;' onsubmit=\"return confirm('¿Eliminar esta categoría?');\">
                        <input type='hidden' name='csrf_token' value='{$tokenBorrar}'>
                        <input type='hidden' name='eliminar' value='{$c['id']}'>
                        <button type='submit' style='background:none;border:none;color:#c0392b;cursor:pointer;padding:0;'>Eliminar</button>
                    </form>
                </div>
            </div>";
        }
        ?>
    </div>
</div>
</body>
</html>
