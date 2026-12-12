EASTBOURNE UPDATES - INSTALLATION GUIDE
=======================================

This is a lightweight, custom PHP 8.2 + MySQL local news website starter.
It is designed for DirectAdmin shared hosting and a single administrator.

BEFORE YOU START
----------------
1. Create a MySQL database and database user in DirectAdmin.
2. Upload the contents of this ZIP into the domain's public_html directory.
3. Copy config.example.php to config.php.
4. Edit config.php with your database name, username and password.
5. Set the site URL to https://eastbourneupdates.co.uk (or your actual URL).
6. Import install.sql using phpMyAdmin.
7. Visit https://eastbourneupdates.co.uk/setup-admin.php and create your admin login.
8. DELETE setup-admin.php immediately after the administrator is created.
9. Visit /admin/login.php to sign in.

IMPORTANT CONFIGURATION
-----------------------
- Enable HTTPS/SSL in DirectAdmin before public launch.
- Ensure PHP extensions PDO MySQL, fileinfo, mbstring and iconv are enabled.
- Set PHP upload_max_filesize and post_max_size to at least 6M.
- Make /uploads writable by PHP (normally 755; use 775 only if your host requires it).
- Keep config.php private. The included .htaccess blocks direct web access to it.
- Take regular database and file backups.

ADMINISTRATION
--------------
/admin/login.php       Sign in
/admin/index.php       Dashboard
/admin/article-edit.php Create or edit a story
/admin/submissions.php Review public story suggestions

ARTICLE EDITING
---------------
The article editor supports a headline, URL slug, summary, article text,
category, draft/published status, publication date, featured image, image
description and basic SEO fields.

The story body is plain text. Separate paragraphs with a blank line.
Images: JPG, PNG or WebP, maximum 5MB.

EDITORIAL AND PRIVACY
---------------------
The About, Contact, Editorial Policy and Privacy pages are starter copy.
Review and personalise them before launch. In particular, add a real contact
email/address to the Contact and Privacy pages and make sure the privacy notice
accurately reflects your data handling.

The site does not include analytics, advertising, newsletter software,
comments, public accounts or multiple staff roles.

SECURITY NOTES
--------------
Use a unique, strong admin password. Keep PHP and hosting software updated.
Delete setup-admin.php after initial setup. Do not share the admin login.
The upload folder blocks PHP execution using its .htaccess file.
The app uses PDO prepared statements, password_hash/password_verify and CSRF
tokens for its admin and submission forms.

This is a practical first version, not a full enterprise CMS. Have the site
and its legal pages reviewed before relying on it for sensitive or high-risk
publishing.
