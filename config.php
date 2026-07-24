<?php
// Inicia la sesión en un solo lugar (todas las páginas pasan por config.php)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// --- Conexión a la base de datos ---
$host = 'localhost';
$db   = 'recetas';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    // En producción no mostramos el detalle del error al usuario final
    error_log('Error de conexión a la BD: ' . $e->getMessage());
    die('No se pudo conectar a la base de datos. Intenta más tarde.');
}


function subirImagen(array $archivo, string $target_dir = 'imagenes/'): array
{
    $extensionesPermitidas = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    $tiposMimePermitidos   = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    $tamMaxBytes           = 5 * 1024 * 1024; // 5 MB

    if ($archivo['error'] === UPLOAD_ERR_NO_FILE) {
        return ['ok' => true, 'nombre' => null];
    }
    if ($archivo['error'] !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'error' => 'Ocurrió un error al subir la imagen.'];
    }
    if ($archivo['size'] > $tamMaxBytes) {
        return ['ok' => false, 'error' => 'La imagen no puede pesar más de 5 MB.'];
    }

    $ext      = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
    $mimeReal = mime_content_type($archivo['tmp_name']); // valida el contenido real, no solo el nombre

    if (!in_array($ext, $extensionesPermitidas, true) || !in_array($mimeReal, $tiposMimePermitidos, true)) {
        return ['ok' => false, 'error' => 'Formato de imagen no permitido (solo JPG, PNG, WEBP o GIF).'];
    }

    $nuevoNombre = bin2hex(random_bytes(8)) . '_' . time() . '.' . $ext;

    if (!move_uploaded_file($archivo['tmp_name'], $target_dir . $nuevoNombre)) {
        return ['ok' => false, 'error' => 'No se pudo guardar la imagen en el servidor.'];
    }

    return ['ok' => true, 'nombre' => $nuevoNombre];
}


function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrfValido(?string $token): bool
{
    return !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], (string)$token);
}

function imagenFoodishParaReceta(int $id): ?string
{
    $cacheFile = __DIR__ . '/cache/foodish_images.json';
    $cache = [];

    if (file_exists($cacheFile)) {
        $cache = json_decode(file_get_contents($cacheFile), true) ?: [];
    }

    if (!empty($cache[$id])) {
        return $cache[$id];
    }

    $contexto  = stream_context_create(['http' => ['timeout' => 2]]);
    $respuesta = @file_get_contents('https://foodish-api.com/api/', false, $contexto);

    if ($respuesta === false) {
        return null;
    }

    $datos = json_decode($respuesta, true);
    $url   = $datos['image'] ?? null;

    if (!$url) {
        return null;
    }

    $cache[$id] = $url;
    if (!is_dir(__DIR__ . '/cache')) {
        @mkdir(__DIR__ . '/cache', 0755, true);
    }
    @file_put_contents($cacheFile, json_encode($cache));

    return $url;
}

function imagenReceta(array $r): array
{
    if (!empty($r['imagen']) && file_exists(__DIR__ . '/imagenes/' . $r['imagen'])) {
        return ['tipo' => 'imagen', 'src' => 'imagenes/' . $r['imagen']];
    }

    $foodish = imagenFoodishParaReceta((int)$r['id']);
    if ($foodish) {
        return ['tipo' => 'imagen', 'src' => $foodish];
    }

    return ['tipo' => 'emoji'];
}

function imagenCategoria(array $c): array
{
    if (!empty($c['imagen']) && file_exists(__DIR__ . '/imagenes/' . $c['imagen'])) {
        return ['tipo' => 'imagen', 'src' => 'imagenes/' . $c['imagen']];
    }
    return ['tipo' => 'emoji', 'color' => $c['color'] ?? '#ffb6d9'];
}