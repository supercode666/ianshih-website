<?php
// Generate tiny 20px blurred preview thumbnails for instant blur-up effect

$imgDir = __DIR__ . '/assets/img/';
$blurDir = $imgDir . 'blur/';

if (!is_dir($blurDir)) {
    mkdir($blurDir, 0755, true);
}

$files = glob($imgDir . '*.jpg');
$blurData = [];

foreach ($files as $f) {
    if (strpos($f, 'originals') !== false || strpos($f, 'blur') !== false) continue;
    $filename = basename($f);
    $nameKey = pathinfo($filename, PATHINFO_FILENAME);
    
    $im = @imagecreatefromjpeg($f);
    if (!$im) continue;

    $w = imagesx($im);
    $h = imagesy($im);
    
    // Tiny 20px thumbnail
    $thumbW = 20;
    $thumbH = (int)round(20 * ($h / $w));
    $thumb = imagecreatetruecolor($thumbW, $thumbH);
    imagecopyresampled($thumb, $im, 0, 0, 0, 0, $thumbW, $thumbH, $w, $h);

    // Apply multiple blur iterations for ultra soft LQIP preview
    for ($i = 0; $i < 3; $i++) {
        imagefilter($thumb, IMG_FILTER_GAUSSIAN_BLUR);
    }

    $blurFile = $blurDir . $filename;
    imagejpeg($thumb, $blurFile, 40);

    ob_start();
    imagejpeg($thumb, null, 40);
    $raw = ob_get_clean();

    $b64 = 'data:image/jpeg;base64,' . base64_encode($raw);
    $blurData[$filename] = $b64;

    echo "Generated blur preview for {$filename} (" . strlen($b64) . " bytes b64)\n";
}

file_put_contents(__DIR__ . '/assets/blur_data.json', json_encode($blurData, JSON_PRETTY_PRINT));
echo "Blur data saved to assets/blur_data.json\n";
