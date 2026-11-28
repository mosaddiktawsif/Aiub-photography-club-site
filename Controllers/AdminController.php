<?php

require_once __DIR__ . '/bootstrap.php';
require_post();
$admin = require_admin();

$action = isset($_POST['action']) ? $_POST['action'] : '';
$id     = (int) (isset($_POST['id']) ? $_POST['id'] : 0);

switch ($action) {

    // exhibitions 
    case 'exhibition_create': {
        $title = post_str('title', 150);
        $type  = post_str('type', 30);
        $cat   = post_str('category', 30);
        $dl    = post_str('deadline', 10);
        $desc  = post_str('description', 1000);
        $errors = [];
        if (mb_strlen($title) < 3) $errors[] = 'Exhibition title is required (at least 3 characters).';
        if (!in_array($type, EXHIBITION_TYPES, true)) $errors[] = 'Choose a valid exhibition type.';
        if ($cat !== 'Any' && !in_array($cat, CATEGORIES, true)) $errors[] = 'Choose a valid category.';
        if (!valid_date($dl)) $errors[] = 'Choose a valid deadline date.';
        elseif ($dl < date('Y-m-d')) $errors[] = 'The deadline cannot be in the past.';
        if ($errors) { foreach ($errors as $er) flash('error', $er); old_set($_POST); redirect('Views/admin/exhibitions.php'); }
        exhibition_create($title, $type, $cat, $dl, $desc, $admin['id']);
        old_clear();
        flash('success', 'Exhibition created.');
        redirect('Views/admin/exhibitions.php');
    }
    case 'exhibition_toggle': {
        $e = exhibition_find($id);
        if ($e) {
            exhibition_set_status($id, $e['status'] === 'open' ? 'closed' : 'open');
            flash('success', 'Exhibition ' . ($e['status'] === 'open' ? 'closed' : 'reopened') . '.');
        }
        redirect('Views/admin/exhibitions.php');
    }
    case 'exhibition_delete': {
        exhibition_delete($id);
        flash('success', 'Exhibition deleted (its submissions were kept).');
        redirect('Views/admin/exhibitions.php');
    }

    //  review submissions 
    case 'review': {
        $kind     = post_str('kind', 10);
        $decision = post_str('decision', 10);
        $note     = post_str('note', 255);
        if (!in_array($decision, SUBMISSION_STATUSES, true)) { flash('error', 'Invalid decision.'); redirect('Views/admin/review.php'); }
        if ($kind === 'story' && story_find($id)) {
            story_set_status($id, $decision, $note);
        } elseif ($kind === 'photo' && submission_find($id)) {
            submission_set_status($id, $decision, $note);
        } else {
            flash('error', 'Submission not found.');
            redirect('Views/admin/review.php');
        }
        flash('success', 'Marked as ' . $decision . '.');
        redirect('Views/admin/review.php?' . ($kind === 'story' ? 'tab=stories' : 'tab=photos') . '&status=' . urlencode(post_str('back_status', 10)));
    }

    //user management
    case 'user_update': {
        $u = user_find($id);
        if (!$u) { flash('error', 'User not found.'); redirect('Views/admin/users.php'); }
        $name  = post_str('name', 100);
        $email = strtolower(post_str('email', 150));
        $role  = post_str('role', 10);
        $pr    = post_str('photo_role', 30);
        $errors = [];
        if (mb_strlen($name) < 2) $errors[] = 'Name is required.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email.';
        elseif (user_email_taken($email, $id)) $errors[] = 'That email belongs to another user.';
        if (!in_array($role, ['member', 'admin'], true)) $errors[] = 'Invalid role.';
        if (!in_array($pr, PHOTO_ROLES, true)) $errors[] = 'Invalid photography category.';
        if ($id === (int) $admin['id'] && $role !== 'admin') $errors[] = 'You cannot remove your own admin role.';
        if ($errors) { foreach ($errors as $er) flash('error', $er); redirect('Views/admin/users.php?edit=' . $id); }
        user_admin_update($id, $name, $email, $role, $pr);
        flash('success', 'User updated.');
        redirect('Views/admin/users.php');
    }
    case 'user_block':
    case 'user_unblock': {
        if ($id === (int) $admin['id']) { flash('error', 'You cannot block yourself.'); redirect('Views/admin/users.php'); }
        $u = user_find($id);
        if (!$u) { flash('error', 'User not found.'); redirect('Views/admin/users.php'); }
        if ($action === 'user_block' && $u['role'] === 'admin' && user_count_admins() <= 1) {
            flash('error', 'You cannot block the last admin.');
            redirect('Views/admin/users.php');
        }
        user_set_status($id, $action === 'user_block' ? 'blocked' : 'active');
        flash('success', $u['name'] . ($action === 'user_block' ? ' has been blocked.' : ' has been unblocked.'));
        redirect('Views/admin/users.php');
    }

    //  blog
    case 'blog_save': {
        $title   = post_str('title', 160);
        $content = sanitize_html(isset($_POST['content']) ? (string) $_POST['content'] : '');
        $existing = $id ? blog_find($id) : null;
        $back = 'Views/admin/blog.php' . ($id ? '?edit=' . $id : '');
        $errors = [];
        if (mb_strlen($title) < 3) $errors[] = 'Blog title is required (at least 3 characters).';
        if (mb_strlen(trim(strip_tags($content))) < 10) $errors[] = 'Blog content is too short.';
        if ($id && !$existing) $errors[] = 'Blog post not found.';

        $image = $existing ? $existing['image_path'] : null;
        $newImage = null;
        if (!$errors && !empty($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $newImage = image_store($_FILES['image'], 'blog', $imgErr, 1400);
            if (!$newImage) $errors[] = $imgErr;
        }
        if ($errors) { foreach ($errors as $er) flash('error', $er); old_set($_POST); redirect($back); }

        if ($newImage) {
            if ($image) image_delete($image, preg_replace('#^blog/#', 'thumbs/t_', $image));
            $image = $newImage['path'];
            image_delete('', $newImage['thumb']);              // blog posts do not need the thumbnail
        } elseif ($existing && !empty($_POST['remove_image']) && $image) {
            image_delete($image, preg_replace('#^blog/#', 'thumbs/t_', $image));
            $image = null;
        }
        if ($existing) { blog_update($id, $title, $content, $image); flash('success', 'Blog post updated.'); }
        else           { blog_create($title, $content, $image, $admin['id']); flash('success', 'Blog post published.'); }
        old_clear();
        redirect('Views/admin/blog.php');
    }
    case 'blog_delete': {
        $b = blog_find($id);
        if ($b) {
            if ($b['image_path']) image_delete($b['image_path'], preg_replace('#^blog/#', 'thumbs/t_', $b['image_path']));
            blog_delete($id);
            flash('success', 'Blog post deleted.');
        }
        redirect('Views/admin/blog.php');
    }

    // notices
    case 'notice_save': {
        $title = post_str('title', 160);
        $body  = post_str('body', 2000);
        $back  = 'Views/admin/notices.php' . ($id ? '?edit=' . $id : '');
        if (mb_strlen($title) < 3 || mb_strlen($body) < 3) {
            flash('error', 'Notice title and message are required.');
            old_set($_POST);
            redirect($back);
        }
        if ($id && notice_find($id)) { notice_update($id, $title, $body); flash('success', 'Notice updated.'); }
        else                         { notice_create($title, $body, $admin['id']); flash('success', 'Notice posted.'); }
        old_clear();
        redirect('Views/admin/notices.php');
    }
    case 'notice_delete': {
        notice_delete($id);
        flash('success', 'Notice deleted.');
        redirect('Views/admin/notices.php');
    }

    // results 
    case 'result_create': {
        $exId  = (int) (isset($_POST['exhibition_id']) ? $_POST['exhibition_id'] : 0);
        $name  = post_str('participant_name', 100);
        $email = strtolower(post_str('participant_email', 150));
        $award = post_str('award', 100);
        $photo = post_str('photo_title', 120);
        $errors = [];
        if (!$exId || !exhibition_find($exId)) $errors[] = 'Choose an exhibition.';
        if (mb_strlen($name) < 2) $errors[] = 'Participant name is required.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid participant email.';
        if ($award === '') $errors[] = 'Award / position is required (e.g. "1st Place").';
        if ($errors) { foreach ($errors as $er) flash('error', $er); old_set($_POST); redirect('Views/admin/results.php'); }
        result_create($exId, $name, $email, $award, $photo);
        old_clear();
        flash('success', 'Result published.');
        redirect('Views/admin/results.php');
    }
    case 'result_delete': {
        result_delete($id);
        flash('success', 'Result removed.');
        redirect('Views/admin/results.php');
    }

    default:
        redirect('Views/dashboard.php');
}
