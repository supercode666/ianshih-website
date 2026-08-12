<?php
$dir = __DIR__ . '/assets/img/';
if (!is_dir($dir)) mkdir($dir, 0755, true);

$images = [
    'v1' => [800, 450, [15, 10, 30], [30, 20, 55], 'Midnight Drift'],
    'v2' => [800, 450, [20, 15, 10], [40, 30, 20], 'Still Breathing'],
    'v3' => [800, 450, [10, 15, 20], [20, 30, 40], 'Concrete & Sky'],
    'v4' => [800, 450, [25, 10, 15], [50, 20, 35], 'Golden Interval'],
];

foreach ($images as $name => [$w, $h, $c1, $c2, $label]) {
    $path = $dir . $name . '.jpg';
    if (file_exists($path)) continue;
    $img = imagecreatetruecolor($w, $h);
    for ($y = 0; $y < $h; $y++) {
        $r = $y / $h;
        $color = imagecolorallocate($img,
            (int)($c1[0] + ($c2[0]-$c1[0]) * $r),
            (int)($c1[1] + ($c2[1]-$c1[1]) * $r),
            (int)($c1[2] + ($c2[2]-$c1[2]) * $r)
        );
        imageline($img, 0, $y, $w, $y, $color);
    }
    for ($i = 0; $i < $w * $h * 0.004; $i++) {
        $px = rand(0, $w-1); $py = rand(0, $h-1);
        $n = imagecolorallocatealpha($img, rand(30,60), rand(20,50), rand(40,70), 90);
        imagesetpixel($img, $px, $py, $n);
    }
    $tc = imagecolorallocate($img, 120, 100, 70);
    imagestring($img, 4, (int)($w/2 - strlen($label)*4), (int)($h/2), $label, $tc);
    imagejpeg($img, $path, 82);
    imagedestroy($img);
    echo "Created: {$name}.jpg\n";
}
echo "Done.\n";
