<?php
/** POST endpoint for: submit_photo  */
require_once __DIR__ . '/bootstrap.php';
require_post();
$user = require_verified();

$action = isset($_POST['action']) ? $_POST['action'] : '';

if ($action === 'submit_photo') {
    $title    = post_str('title', 120);
    $category = post_str('category', 30);
    $desc     = post_str('description', 1000);
    $exId     = (int) (isset($_POST['exhibition_id']) ? $_POST['exhibition_id'] : 0);
    $errors   = [];

    if (mb_strlen($title) < 3) $errors[] = 'Please give your photo a title (at least 3 characters).';
    if (!in_array($category, CATEGORIES, true)) $errors[] = 'Please choose a valid category.';
    $ex = $exId ? exhibition_find($exId) : null;
    if (!$ex || !exhibition_is_open($ex)) {
        $errors[] = 'Please choose an exhibition that is still open for submissions.';
    } elseif ($ex['category'] !== 'Any' && $ex['category'] !== $category) {
        $errors[] = 'This exhibition only accepts the "' . $ex['category'] . '" category.';
    }
    if (empty($_FILES['photo']) || $_FILES['photo']['error'] === UPLOAD_ERR_NO_FILE) {
        $errors[] = 'Please choose a photo to upload.';
    }

    $stored = null;
    if (!$errors) {
        $stored = image_store($_FILES['photo'], 'photos', $imgErr);
        if (!$stored) $errors[] = $imgErr;
    }
    if ($errors) {
        foreach ($errors as $er) flash('error', $er);
        old_set($_POST);
        redirect('Views/submit_photo.php');
    }

    try {
        submission_create($user['id'], $exId, $title, $category, $desc, $stored['path'], $stored['thumb'], $stored['size']);
    } catch (Throwable $t) {
        image_delete($stored['path'], $stored['thumb']);
        throw $t;
    }
    old_clear();
    flash('success', 'Photo submitted! You can track its status below.');
    redirect('Views/history.php');
}

if ($action === 'submit_story') {
    $title  = post_str('title', 120);
    $desc   = post_str('description', 1000);
    $files  = files_normalize('photos');
    $errors = [];

    if (mb_strlen($title) < 3) $errors[] = 'Please give your story a title (at least 3 characters).';
    if (count($files) < STORY_MIN || count($files) > STORY_MAX) {
        $errors[] = 'A photo story needs between ' . STORY_MIN . ' and ' . STORY_MAX . ' images (you chose ' . count($files) . ').';
    }
    foreach ($files as $f) {
        $m = image_check($f);
        if ($m !== '') $errors[] = $m;
    }

    $stored = [];
    if (!$errors) {
        foreach ($files as $f) {
            $s = image_store($f, 'photos', $imgErr);
            if (!$s) { $errors[] = $imgErr; break; }
            $stored[] = $s;
        }
    }
    if ($errors) {
        foreach ($stored as $s) image_delete($s['path'], $s['thumb']);   // all-or-nothing
        foreach ($errors as $er) flash('error', $er);
        old_set($_POST);
        redirect('Views/submit_story.php');
    }

    try {
        story_create($user['id'], $title, $desc, $stored);
    } catch (Throwable $t) {
        foreach ($stored as $s) image_delete($s['path'], $s['thumb']);
        throw $t;
    }
    old_clear();
    flash('success', 'Photo story submitted with ' . count($stored) . ' images!');
    redirect('Views/history.php');
}

redirect('Views/dashboard.php');
