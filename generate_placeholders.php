<?php
// Run once from CLI or browser to generate placeholder images:
// php generate_placeholders.php

$dir = __DIR__ . '/assets/img/';
if (!is_dir($dir)) mkdir($dir, 0755, true);

$images = [
    'hero' => [1600, 900, '#0d0d0d', '#1a1a1a', 'HERO'],
    'about' => [600, 750, '#111', '#222', 'ABOUT'],
    // landscape
    'l1' => [800, 1000, '#0e0e0e', '#181818', 'L — Mountain at dusk'],
    'l2' => [800, 1000, '#0c0e10', '#141820', 'L — Coastal fog'],
    'l3' => [800, 1000, '#100e08', '#1e1a10', 'L — Desert silence'],
    'l4' => [800, 1000, '#0a100a', '#121e12', 'L — Forest light'],
    'l5' => [800, 1000, '#0e0e12', '#181820', 'L — Alpine mirror'],
    'l6' => [800, 1000, '#100c0c', '#201414', 'L — Storm valley'],
    // portrait
    'p1' => [800, 1000, '#0d0d0d', '#1a1a1a', 'P — Wellness Event'],
    'p2' => [800, 1000, '#100e08', '#1e1a10', 'P — Morning light'],
    'p3' => [800, 1000, '#0e0e0e', '#181818', 'P — Quiet moment'],
    'p4' => [800, 1000, '#0c0c0e', '#141420', 'P — Gaze'],
    'p5' => [800, 1000, '#0d0d0d', '#1a1a1a', 'P — Still'],
    'p6' => [800, 1000, '#0e0e0e', '#181818', 'P — Fade'],
    // urban
    'u1' => [800, 1000, '#0a0a0c', '#141420', 'U — Empty streets'],
    'u2' => [800, 1000, '#0c080e', '#181020', 'U — Neon rain'],
    'u3' => [800, 1000, '#0e0e0e', '#181818', 'U — Geometry'],
    'u4' => [800, 1000, '#100c08', '#1e1810', 'U — Rooftop dusk'],
    'u5' => [800, 1000, '#0a0a0a', '#161616', 'U — Underpass'],
    'u6' => [800, 1000, '#0c0e10', '#141820', 'U — Glass towers'],
];

foreach ($images as $name => [$w, $h, $bg, $grad, $label]) {
    $path = $dir . $name . '.jpg';
    if (file_exists($path)) continue;

    $img = imagecreatetruecolor($w, $h);

    [$r1,$g1,$b1] = sscanf($bg, '#%02x%02x%02x');
    [$r2,$g2,$b2] = sscanf($grad, '#%02x%02x%02x');

    // vertical gradient
    for ($y = 0; $y < $h; $y++) {
        $ratio = $y / $h;
        $r = (int)($r1 + ($r2 - $r1) * $ratio);
        $g = (int)($g1 + ($g2 - $g1) * $ratio);
        $b = (int)($b1 + ($b2 - $b1) * $ratio);
        $col = imagecolorallocate($img, $r, $g, $b);
        imageline($img, 0, $y, $w, $y, $col);
    }

    // subtle noise
    for ($i = 0; $i < ($w * $h * 0.005); $i++) {
        $px  = rand(0, $w - 1);
        $py  = rand(0, $h - 1);
        $val = rand(25, 55);
        $c   = imagecolorallocatealpha($img, $val, $val, $val, 90);
        imagesetpixel($img, $px, $py, $c);
    }

    // centre label
    $gold = imagecolorallocate($img, 100, 80, 50);
    $cx   = (int)($w / 2);
    $cy   = (int)($h / 2);
    imagestring($img, 3, $cx - (int)(strlen($label) * 3.5), $cy, $label, $gold);

    imagejpeg($img, $path, 85);
    imagedestroy($img);
    echo "Created: {$name}.jpg\n";
}

echo "Done.\n";
