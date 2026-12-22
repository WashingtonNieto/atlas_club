<?php
$dir = __DIR__ . '/img/icons';
if (!is_dir($dir)) {
    mkdir($dir, 0755, true);
}

function crearIcono(int $size, string $ruta): void {
    $img = imagecreatetruecolor($size, $size);

    // Colores de marca Atlas: Fondo #111827, Acento #f59e0b (ámbar/dorado)
    $bg      = imagecolorallocate($img, 17, 24, 39);
    $accent  = imagecolorallocate($img, 245, 158, 11);
    $white   = imagecolorallocate($img, 255, 255, 255);

    imagefill($img, 0, 0, $bg);

    // Aro exterior decorativo dorado
    $grosor = max(4, (int)($size * 0.04));
    imagesetthickness($img, $grosor);
    $margen = (int)($size * 0.08);
    imageellipse($img, (int)($size / 2), (int)($size / 2), $size - $margen * 2, $size - $margen * 2, $accent);

    // Inicial "A" minimalista centrada usando polígonos (no requiere fuentes .ttf)
    $cx = $size / 2;
    $topY = $size * 0.24;
    $botY = $size * 0.76;
    $halfW = $size * 0.26;
    $stroke = $size * 0.085;

    // Pata izquierda
    imagefilledpolygon($img, [
        $cx - $stroke * 0.3, $topY,
        $cx + $stroke * 0.3, $topY,
        $cx - $halfW + $stroke, $botY,
        $cx - $halfW, $botY
    ], $white);

    // Pata derecha
    imagefilledpolygon($img, [
        $cx - $stroke * 0.3, $topY,
        $cx + $stroke * 0.3, $topY,
        $cx + $halfW, $botY,
        $cx + $halfW - $stroke, $botY
    ], $white);

    // Barra transversal dorada
    imagefilledrectangle(
        $img,
        (int)($cx - $halfW * 0.58),
        (int)($size * 0.55),
        (int)($cx + $halfW * 0.58),
        (int)($size * 0.62),
        $accent
    );

    imagepng($img, $ruta);
    imagedestroy($img);
}

crearIcono(192, $dir . '/icon-192.png');
crearIcono(512, $dir . '/icon-512.png');

echo '<h3>✅ Iconos creados correctamente en public/img/icons/</h3>';
echo '<p>Ya puedes eliminar este archivo (generar_iconos.php) antes de subir a Hostinger.</p>';
echo '<img src="img/icons/icon-192.png" style="border-radius:16px; margin-right:16px;">';
echo '<img src="img/icons/icon-512.png" width="192" style="border-radius:16px;">';
