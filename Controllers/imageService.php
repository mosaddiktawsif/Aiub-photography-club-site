<?php


function image_upload_error_text($code) {
    switch ($code) {
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE: return 'is larger than the server upload limit';
        case UPLOAD_ERR_PARTIAL:   return 'was only partly uploaded';
        case UPLOAD_ERR_NO_FILE:   return 'was not selected';
        default:                   return 'could not be uploaded';
    }
}


function image_check(array $f) {
    $name = isset($f['name']) ? $f['name'] : 'file';
    if (!isset($f['error']) || $f['error'] !== UPLOAD_ERR_OK) {
        return '"' . $name . '" ' . image_upload_error_text(isset($f['error']) ? $f['error'] : -1) . '.';
    }
    if ($f['size'] > MAX_UPLOAD_BYTES) {
        return '"' . $name . '" is larger than ' . fmt_bytes(MAX_UPLOAD_BYTES) . '.';
    }
    if (!is_uploaded_file($f['tmp_name'])) return '"' . $name . '" was not a valid upload.';
    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png'], true)) return '"' . $name . '" must be a JPG or PNG image.';
    $info = @getimagesize($f['tmp_name']);
    if (!$info || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG], true)) {
        return '"' . $name . '" is not a valid JPG/PNG image.';
    }
    if ($info[0] * $info[1] > 60000000) return '"' . $name . '" has too many pixels (max ~60 megapixels).';
    return '';
}

function image_resize($img, $w, $h, $max, $png) {
    if ($w <= $max && $h <= $max) return $img;
    $scale = $max / max($w, $h);
    $nw = max(1, (int) round($w * $scale));
    $nh = max(1, (int) round($h * $scale));
    $out = imagecreatetruecolor($nw, $nh);
    if ($png) {
        imagealphablending($out, false);
        imagesavealpha($out, true);
        imagefill($out, 0, 0, imagecolorallocatealpha($out, 0, 0, 0, 127));
    }
    imagecopyresampled($out, $img, 0, 0, 0, 0, $nw, $nh, $w, $h);
    imagedestroy($img);
    return $out;
}

/**
 * Validate, compress and store one uploaded image.
 * @return array|null ['path','thumb','size'] (paths relative to /uploads) or null (+ $err set)
 */
function image_store(array $f, $folder, &$err, $maxDim = null) {
    $err = image_check($f);
    if ($err !== '') return null;
    $maxDim = $maxDim ?: MAX_IMAGE_DIM;
    @ini_set('memory_limit', '384M');

    $info = getimagesize($f['tmp_name']);
    $isPng = ($info[2] === IMAGETYPE_PNG);
    $img = $isPng ? @imagecreatefrompng($f['tmp_name']) : @imagecreatefromjpeg($f['tmp_name']);
    if (!$img) { $err = '"' . $f['name'] . '" could not be read as an image.'; return null; }

    // honour camera rotation for JPEGs
    if (!$isPng && function_exists('exif_read_data')) {
        $exif = @exif_read_data($f['tmp_name']);
        $o = isset($exif['Orientation']) ? (int) $exif['Orientation'] : 1;
        $angle = [3 => 180, 6 => -90, 8 => 90];
        if (isset($angle[$o])) { $r = imagerotate($img, $angle[$o], 0); if ($r) { imagedestroy($img); $img = $r; } }
    }
    $w = imagesx($img); $h = imagesy($img);

    $dir = UPLOAD_PATH . '/' . $folder;
    $thumbDir = UPLOAD_PATH . '/thumbs';
    foreach ([$dir, $thumbDir] as $d) if (!is_dir($d)) @mkdir($d, 0755, true);
    if (!is_writable($dir) || !is_writable($thumbDir)) { $err = 'The uploads folder is not writable.'; imagedestroy($img); return null; }

    $ext  = $isPng ? 'png' : 'jpg';
    $base = bin2hex(random_bytes(12)) . '.' . $ext;
    $main = image_resize($img, $w, $h, $maxDim, $isPng);
    $mainPath = $dir . '/' . $base;
    $ok = $isPng ? imagepng($main, $mainPath, 7) : (imageinterlace($main, true) !== null && imagejpeg($main, $mainPath, JPEG_QUALITY));
    if (!$ok) { $err = 'Could not save "' . $f['name'] . '".'; imagedestroy($main); return null; }

    $mw = imagesx($main); $mh = imagesy($main);
    $thumb = image_resize($main, $mw, $mh, THUMB_DIM, $isPng);   // destroys $main when it resizes
    $thumbName = 't_' . $base;
    $isPng ? imagepng($thumb, $thumbDir . '/' . $thumbName, 7) : imagejpeg($thumb, $thumbDir . '/' . $thumbName, 78);
    imagedestroy($thumb);
    if ($thumb !== $main && is_resource($main)) { /* already freed by image_resize */ }

    return ['path' => $folder . '/' . $base, 'thumb' => 'thumbs/' . $thumbName, 'size' => (int) filesize($mainPath)];
}

function image_delete($path, $thumb = '') {
    foreach ([$path, $thumb] as $p) {
        if ($p && strpos($p, '..') === false) {
            $full = UPLOAD_PATH . '/' . $p;
            if (is_file($full)) @unlink($full);
        }
    }
}

/** Turn $_FILES['photos'] (multiple) into a list of single-file arrays, skipping empty slots. */
function files_normalize($key) {
    $out = [];
    if (empty($_FILES[$key]) || !is_array($_FILES[$key]['name'])) return $out;
    foreach ($_FILES[$key]['name'] as $i => $name) {
        if ($_FILES[$key]['error'][$i] === UPLOAD_ERR_NO_FILE) continue;
        $out[] = ['name' => $name, 'type' => $_FILES[$key]['type'][$i], 'tmp_name' => $_FILES[$key]['tmp_name'][$i],
                  'error' => $_FILES[$key]['error'][$i], 'size' => $_FILES[$key]['size'][$i]];
    }
    return $out;
}
