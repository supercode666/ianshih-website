<?php
error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
ini_set('display_errors', '0');
header('Content-Type: application/json');

// Check if request exceeded post_max_size
if (empty($_POST) && isset($_SERVER['CONTENT_LENGTH']) && (int)$_SERVER['CONTENT_LENGTH'] > 0) {
    echo json_encode([
        'success' => false,
        'error' => 'File payload (' . round((int)$_SERVER['CONTENT_LENGTH']/1024/1024, 2) . 'MB) exceeds server upload limit (' . ini_get('post_max_size') . ').'
    ]);
    exit;
}

$dataDir = __DIR__ . '/../data/';
$imgDir  = __DIR__ . '/../assets/img/';
$blurDir = $imgDir . 'blur/';

if (!is_dir($dataDir)) mkdir($dataDir, 0755, true);
if (!is_dir($imgDir))  mkdir($imgDir, 0755, true);
if (!is_dir($blurDir)) mkdir($blurDir, 0755, true);

$photosFile     = $dataDir . 'photos.json';
$categoriesFile = $dataDir . 'categories.json';
$videosFile     = $dataDir . 'videos.json';
$experienceFile = $dataDir . 'experience.json';

function readJson($path) {
    if (!file_exists($path)) return [];
    $data = json_decode(file_get_contents($path), true);
    return is_array($data) ? $data : [];
}

function writeJson($path, $data) {
    file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT));
}

function generateBlurThumbnail($srcPath, $filename) {
    global $imgDir, $blurDir;
    $blurDataFile = __DIR__ . '/../assets/blur_data.json';
    $blurData = file_exists($blurDataFile) ? json_decode(file_get_contents($blurDataFile), true) : [];

    $data = @file_get_contents($srcPath);
    if (!$data) return;

    $im = @imagecreatefromstring($data);
    if ($im) {
        $w = imagesx($im);
        $h = imagesy($im);
        $thumbW = 20;
        $thumbH = (int)max(1, round(20 * ($h / $w)));
        $thumb = imagecreatetruecolor($thumbW, $thumbH);
        imagecopyresampled($thumb, $im, 0, 0, 0, 0, $thumbW, $thumbH, $w, $h);

        for ($i = 0; $i < 3; $i++) {
            imagefilter($thumb, IMG_FILTER_GAUSSIAN_BLUR);
        }

        imagejpeg($thumb, $blurDir . $filename, 40);

        ob_start();
        imagejpeg($thumb, null, 40);
        $raw = ob_get_clean();

        $blurData[$filename] = 'data:image/jpeg;base64,' . base64_encode($raw);
        file_put_contents($blurDataFile, json_encode($blurData, JSON_PRETTY_PRINT));
    }
}

function optimizeImage($filePath) {
    if (!file_exists($filePath)) return;
    
    $processed = false;

    // Try macOS sips if exec function is enabled
    if (function_exists('exec')) {
        @exec(sprintf('sips -Z 1400 -s format jpeg -s formatOptions 82 %s --out %s 2>&1', escapeshellarg($filePath), escapeshellarg($filePath)), $out, $ret);
        if (isset($ret) && $ret === 0) {
            $processed = true;
        }
    }

    // Standard Production Linux / cPanel GD Fallback
    if (!$processed && function_exists('imagecreatefromstring')) {
        $data = @file_get_contents($filePath);
        $im = $data ? @imagecreatefromstring($data) : null;
        if ($im) {
            $w = imagesx($im);
            $h = imagesy($im);
            $maxDim = 1400;
            if ($w > $maxDim || $h > $maxDim) {
                $ratio = min($maxDim / $w, $maxDim / $h);
                $newW = (int)round($w * $ratio);
                $newH = (int)round($h * $ratio);
                $resized = imagecreatetruecolor($newW, $newH);
                imagecopyresampled($resized, $im, 0, 0, 0, 0, $newW, $newH, $w, $h);
                imagejpeg($resized, $filePath, 82);
            } else {
                imagejpeg($im, $filePath, 82);
            }
        }
    }
}

function parseYouTubeId($url) {
    if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/|youtube\.com/shorts/)([^"&?/ ]{11})%i', $url, $match)) {
        return $match[1];
    }
    return (strlen(trim($url)) === 11) ? trim($url) : '';
}

$action = $_REQUEST['action'] ?? '';

switch ($action) {
    case 'get_data':
        echo json_encode([
            'success' => true,
            'categories' => readJson($categoriesFile),
            'photos' => readJson($photosFile),
            'videos' => readJson($videosFile),
            'experience' => readJson($experienceFile)
        ]);
        exit;

    case 'add_category':
        $name   = trim($_POST['name'] ?? '');
        $prefix = strtolower(trim($_POST['prefix'] ?? ''));

        if (!$name) {
            echo json_encode(['success' => false, 'error' => 'Category name is required.']);
            exit;
        }

        $key = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $name));
        if (!$prefix) $prefix = substr($key, 0, 1);

        $categories = readJson($categoriesFile);
        foreach ($categories as $c) {
            if ($c['key'] === $key) {
                echo json_encode(['success' => false, 'error' => 'Category already exists.']);
                exit;
            }
        }

        $newCat = ['key' => $key, 'name' => $name, 'prefix' => $prefix];
        $categories[] = $newCat;
        writeJson($categoriesFile, $categories);

        echo json_encode(['success' => true, 'category' => $newCat]);
        exit;

    case 'add_photo':
        $catKey = trim($_POST['category'] ?? '');
        $alt    = trim($_POST['alt'] ?? 'Photo');

        if (!isset($_FILES['image'])) {
            echo json_encode(['success' => false, 'error' => 'No image file uploaded.']);
            exit;
        }

        $errCode = $_FILES['image']['error'];
        if ($errCode !== UPLOAD_ERR_OK) {
            $errMsgs = [
                UPLOAD_ERR_INI_SIZE   => 'The uploaded file exceeds PHP upload limit (upload_max_filesize).',
                UPLOAD_ERR_FORM_SIZE  => 'The uploaded file exceeds max form size.',
                UPLOAD_ERR_PARTIAL    => 'The file was only partially uploaded.',
                UPLOAD_ERR_NO_FILE    => 'No file was selected for upload.',
                UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary upload directory on server.',
                UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk. Check permissions.',
                UPLOAD_ERR_EXTENSION  => 'A PHP extension stopped the file upload.'
            ];
            $msg = $errMsgs[$errCode] ?? ('Upload failed with error code: ' . $errCode);
            echo json_encode(['success' => false, 'error' => $msg]);
            exit;
        }

        $categories = readJson($categoriesFile);
        $prefix = 'p';
        foreach ($categories as $c) {
            if ($c['key'] === $catKey) {
                $prefix = $c['prefix'];
                break;
            }
        }

        $photos = readJson($photosFile);
        $catCount = 0;
        foreach ($photos as $p) {
            if (($p['cat'] ?? '') === $catKey) {
                $catCount++;
            }
        }
        $nextIndex = $catCount + 1;
        $autoFileName = $prefix . $nextIndex . '.jpg';
        $targetPath   = $imgDir . $autoFileName;

        if (!move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
            echo json_encode(['success' => false, 'error' => 'Failed to save uploaded image to assets/img/.']);
            exit;
        }

        optimizeImage($targetPath);
        generateBlurThumbnail($targetPath, $autoFileName);

        $newPhoto = [
            'id'  => 'p_' . time() . '_' . rand(100, 999),
            'src' => 'assets/img/' . $autoFileName,
            'alt' => $alt ?: ucfirst($catKey) . ' Photo ' . $nextIndex,
            'cat' => $catKey
        ];

        $photos[] = $newPhoto;
        writeJson($photosFile, $photos);

        echo json_encode(['success' => true, 'photo' => $newPhoto]);
        exit;

    case 'delete_photo':
        $id = trim($_POST['id'] ?? '');
        $photos = readJson($photosFile);
        $newPhotos = [];
        $deleted = false;

        foreach ($photos as $p) {
            if ($p['id'] === $id) {
                $deleted = true;
                if (file_exists(__DIR__ . '/../' . $p['src'])) {
                    @unlink(__DIR__ . '/../' . $p['src']);
                }
            } else {
                $newPhotos[] = $p;
            }
        }

        if ($deleted) {
            writeJson($photosFile, $newPhotos);
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Photo not found.']);
        }
        exit;

    case 'add_video':
        $title      = trim($_POST['title'] ?? '');
        $type       = trim($_POST['type'] ?? 'Short Film');
        $year       = trim($_POST['year'] ?? date('Y'));
        $duration   = trim($_POST['duration'] ?? '3:00');
        $desc       = trim($_POST['desc'] ?? '');
        $youtubeUrl = trim($_POST['youtube_url'] ?? $_POST['youtube'] ?? '');
        $youtubeId  = parseYouTubeId($youtubeUrl);
        $thumbUrl   = '';

        if (isset($_FILES['thumb']) && $_FILES['thumb']['error'] === UPLOAD_ERR_OK) {
            $vCount = count(readJson($videosFile)) + 1;
            $thumbFileName = 'v_' . $vCount . '_' . time() . '.jpg';
            $vTargetPath = $imgDir . $thumbFileName;
            if (move_uploaded_file($_FILES['thumb']['tmp_name'], $vTargetPath)) {
                optimizeImage($vTargetPath);
                $thumbUrl = 'assets/img/' . $thumbFileName;
            }
        }

        if (!$thumbUrl && $youtubeId) {
            $thumbUrl = 'https://img.youtube.com/vi/' . $youtubeId . '/hqdefault.jpg';
        }
        if (!$thumbUrl) {
            $thumbUrl = 'assets/img/v1.jpg';
        }

        if (!$title) {
            echo json_encode(['success' => false, 'error' => 'Title is required.']);
            exit;
        }

        $videos = readJson($videosFile);
        $newVid = [
            'id'          => 'v_' . time() . '_' . rand(100, 999),
            'title'       => $title,
            'type'        => $type,
            'year'        => $year,
            'thumb'       => $thumbUrl,
            'duration'    => $duration,
            'desc'        => $desc,
            'youtube_url' => $youtubeUrl,
            'youtube_id'  => $youtubeId
        ];

        $videos[] = $newVid;
        writeJson($videosFile, $videos);

        echo json_encode(['success' => true, 'video' => $newVid]);
        exit;

    case 'delete_video':
        $id = trim($_POST['id'] ?? '');
        $videos = readJson($videosFile);
        $newVideos = [];
        $deleted = false;

        foreach ($videos as $v) {
            if ($v['id'] === $id) {
                $deleted = true;
            } else {
                $newVideos[] = $v;
            }
        }

        if ($deleted) {
            writeJson($videosFile, $newVideos);
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Video not found.']);
        }
        exit;

    case 'add_experience':
        $year   = trim($_POST['year'] ?? '');
        $role   = trim($_POST['role'] ?? '');
        $org    = trim($_POST['org'] ?? '');
        $detail = trim($_POST['detail'] ?? '');
        $photo  = '';

        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $expCount = count(readJson($experienceFile)) + 1;
            $expFileName = 'exp_' . $expCount . '_' . time() . '.jpg';
            $targetPath  = $imgDir . $expFileName;
            if (move_uploaded_file($_FILES['photo']['tmp_name'], $targetPath)) {
                optimizeImage($targetPath);
                generateBlurThumbnail($targetPath, $expFileName);
                $photo = 'assets/img/' . $expFileName;
            }
        }

        if (!$role || !$year) {
            echo json_encode(['success' => false, 'error' => 'Year and Role are required.']);
            exit;
        }

        $exps = readJson($experienceFile);
        $newExp = [
            'id'     => 'exp_' . time() . '_' . rand(100, 999),
            'year'   => $year,
            'role'   => $role,
            'org'    => $org,
            'detail' => $detail,
            'photo'  => $photo
        ];

        $exps[] = $newExp;
        writeJson($experienceFile, $exps);

        echo json_encode(['success' => true, 'experience' => $newExp]);
        exit;

    case 'delete_experience':
        $id = trim($_POST['id'] ?? '');
        $exps = readJson($experienceFile);
        $newExps = [];
        $deleted = false;

        foreach ($exps as $e) {
            if ($e['id'] === $id) {
                $deleted = true;
                if (!empty($e['photo']) && file_exists(__DIR__ . '/../' . $e['photo'])) {
                    @unlink(__DIR__ . '/../' . $e['photo']);
                }
            } else {
                $newExps[] = $e;
            }
        }

        if ($deleted) {
            writeJson($experienceFile, $newExps);
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Milestone not found.']);
        }
        exit;

    default:
        echo json_encode(['success' => false, 'error' => 'Invalid action.']);
        exit;
}
