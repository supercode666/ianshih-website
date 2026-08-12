<?php
$dir = __DIR__ . '/assets/img/';
if (!is_dir($dir)) mkdir($dir, 0755, true);

$images = [
    'about' => [500, 600, [30, 18, 50], [50, 30, 80], 'ABOUT'],
    'w1' => [800, 1000, [40, 15, 60],  [60, 25, 90],  'Neon Nights'],
    'w2' => [800, 1000, [50, 35, 10],  [80, 60, 20],  'Golden Hour'],
    'w3' => [800, 1000, [10, 35, 45],  [15, 55, 70],  'Cloud Atlas'],
    'w4' => [800, 1000, [50, 15, 35],  [80, 25, 55],  'Film Grain'],
    'w5' => [800, 1000, [10, 40, 30],  [20, 65, 50],  'Quiet Chaos'],
    'w6' => [800, 1000, [50, 12, 20],  [80, 20, 35],  'Soft Focus'],
    'w7' => [800, 1000, [30, 20, 55],  [50, 35, 85],  'Raw Concrete'],
    'w8' => [800, 1000, [10, 40, 40],  [20, 60, 60],  'Magic Realism'],
];

foreach ($images as $name => [$w, $h, $c1, $c2, $label]) {
    $path = $dir . $name . '.jpg';
    if (file_exists($path)) continue;

    $img = imagecreatetruecolor($w, $h);
    for ($y = 0; $y < $h; $y++) {
        $r = $y / $h;
        $color = imagecolorallocate(
            $img,
            (int)($c1[0] + ($c2[0]-$c1[0]) * $r),
            (int)($c1[1] + ($c2[1]-$c1[1]) * $r),
            (int)($c1[2] + ($c2[2]-$c1[2]) * $r)
        );
        imageline($img, 0, $y, $w, $y, $color);
    }
    // noise
    for ($i = 0; $i < $w * $h * 0.003; $i++) {
        $px = rand(0, $w-1); $py = rand(0, $h-1);
        $n = imagecolorallocatealpha($img, rand(40,80), rand(30,70), rand(50,90), 90);
        imagesetpixel($img, $px, $py, $n);
    }
    $tc = imagecolorallocate($img, 180, 160, 200);
    imagestring($img, 4, (int)($w/2 - strlen($label)*4), (int)($h/2), $label, $tc);
    imagejpeg($img, $path, 82);
    imagedestroy($img);
    echo "Created: {$name}.jpg\n";
}
echo "Done.\n";
