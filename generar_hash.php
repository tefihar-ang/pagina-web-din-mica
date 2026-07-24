<?php
/**
 * Ejecuta este archivo UNA SOLA VEZ (desde el navegador o con
 * `php generar_hash.php` en la terminal) para generar el hash de tu
 * contraseña de administrador.
 *
 * 1. Cambia $password_en_texto_plano por la contraseña que quieras usar.
 * 2. Ábrelo en el navegador (http://localhost/tu-proyecto/generar_hash.php)
 *    o corre `php generar_hash.php` en la terminal.
 * 3. Copia el hash que te muestre y pégalo en config.php en
 *    $ADMIN_PASS_HASH.
 * 4. BORRA este archivo del servidor, ya cumplió su función.
 */

$password_en_texto_plano = '123456'; // <-- cámbiala por tu contraseña real

echo password_hash($password_en_texto_plano, PASSWORD_DEFAULT);
