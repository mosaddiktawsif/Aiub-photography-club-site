# AIUB Photography Club Website

PHP + MySQL (MVC style) implementation of the club's PRD: registration & roles, photo submission,
exhibitions, blog / notices / results / gallery, and an admin panel with analytics.

## Run it on XAMPP (about 3 minutes)

1. Copy this folder to `C:\xampp\htdocs\` (any folder name works, e.g. `htdocs\AIUBPC`).
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open <http://localhost/phpmyadmin> → **Import** → choose `database/schema.sql` → **Go**.
   (This creates the `aiub_photography` database, all tables and a starter admin account.)
4. Open <http://localhost/AIUBPC/> (use your folder name).

Needs PHP 7.4+ with the `mysqli`, `gd` and `dom` extensions — all enabled in a default XAMPP.
If your MySQL root user has a password, edit `config/config.php`.

### Starter admin account
| Email | Password |
|---|---|
| `admin@aiub.edu` | `Admin@1234` |

Change this password after the first login (Admin → Users → Edit, or update `users.password_hash`).

### Email verification without a mail server
XAMPP cannot send real email, so after registering the verification link is **shown on screen**
(`DEV_SHOW_VERIFY_LINK` in `config/config.php`) and also written to `storage/mail.log`.
On a real server set `DEV_SHOW_VERIFY_LINK` to `false`; PHP `mail()` is used.

## PRD coverage

| PRD | Feature | Where |
|---|---|---|
| 1.1 | Registration, PHP validation, duplicate-email check, password ≥ 8 | `Views/register.php`, `AuthController` |
| 1.2 | Session login, "incorrect password" message, redirect to dashboard | `Views/login.php`, `AuthController` |
| 1.3 | Photography-category role stored in MySQL; dashboard content changes by role (member / admin / category) | `Views/dashboard.php` |
| 1.4 | Verification link via `mail()`, flag stored in DB, resend option | `Views/verify.php`, `helpers.php` |
| 1.5 | Dashboard: name, role, stats, submission shortcuts | `Views/dashboard.php` |
| 2.1 | Photo upload (JPG/PNG validated by content), path stored in DB | `Views/submit_photo.php`, `SubmissionController` |
| 2.2 | Exhibition selection (only open exhibitions), linked to the submission | same |
| 2.3 | Category dropdown, valid categories only; exhibitions can restrict a category | same |
| 2.4 | Submission history with status Submitted / Accepted / Rejected | `Views/history.php` |
| 2.5 | Photo story, 3–10 images, saved in folder + DB, all-or-nothing | `Views/submit_story.php` |
| 3.1 | Blog list with Read more, loaded from MySQL, paginated | `Views/blog.php`, `blog_post.php` |
| 3.2 | Admin blog create / edit / delete, cover image, rich-text editor | `Views/admin/blog.php` |
| 3.3 | Notice board sorted by date (admin can post / edit / delete) | `Views/notices.php`, `admin/notices.php` |
| 3.4 | Results page with search by name or email (emails shown masked) | `Views/results.php`, `admin/results.php` |
| 3.5 | Public gallery: accepted photos, category, photographer, lightbox | `Views/gallery.php` |
| 4.1 | Admin creates exhibitions (title, type, category, deadline), close / delete | `Views/admin/exhibitions.php` |
| 4.2 | Review submissions: preview, approve / reject with note (photos and stories) | `Views/admin/review.php` |
| 4.3 | User list, search, edit, change role, block / unblock | `Views/admin/users.php` |
| 4.4 | 5 MB limit, resize to 1920 px, recompress, thumbnails, random file names | `Controllers/imageService.php` |
| 4.5 | Analytics: users, active users, submissions, categories, 14-day chart, storage | `Views/admin/analytics.php` |

## Structure
```
index.php               landing page
config/config.php       database + app settings (the only file you may need to edit)
database/schema.sql     tables + starter data
Models/                 all SQL (prepared statements only)
Controllers/            *Controller.php = POST endpoints; bootstrap/helpers/imageService = shared code
Views/                  pages; Views/admin = admin pages; Views/partials = header/footer
Assets/                 css/style.css, js/app.js, validation.js, editor.js
uploads/                photos/, thumbs/, blog/  (must be writable)
storage/                mail.log
```

## Security notes
Passwords use `password_hash`; every query is a prepared statement; every form has a CSRF token;
uploads are verified by content, re-encoded and renamed (so uploaded code can't run) and `uploads/`
blocks script execution via `.htaccess`; blog HTML is whitelisted server-side; blocked users are
logged out on their next request; admins can't block or demote themselves.
