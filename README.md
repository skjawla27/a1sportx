# a1sportx

A lightweight PHP + MySQL e-commerce / CMS template for a small sports store. This repo contains a public-facing site (catalog, blog, gallery, contact) and a simple admin panel for managing content, products, banners, and uploads.

## Quick Overview

- **Public site:** index.php, product.php, blog.php, gallery.php, about.php, contact.php
- **Admin panel:** a1sportx_admin/ — contains forms, lists and save endpoints for `product`, `blog`, `gallery`, and `about` content, plus authentication-related scripts.
- **Database dump:** `a1sportx.sql` — schema + sample data to import into MySQL.
- **Assets:** css/, js/, images/ and fonts/ contain theme styles, scripts and media.

## Features

- Product listing and detail pages
- Blog and gallery sections with admin CRUD pages
- Simple contact form (server-side save endpoint included)
- Admin UI for adding/editing content (`productform.php`, `blogform.php`, `galleryform.php`, `aboutform.php`)
- File upload directories kept under `a1sportx_admin/uploads/`

## Repository Structure (high level)

- `a1sportx.sql` — MySQL database dump (import to create required tables and example data)
- `index.php` — front page
- `product.php` — product listing / product detail handler
- `blog.php`, `gallery.php`, `about.php`, `contact.php` — public pages
- `a1sportx_admin/` — Admin panel and management scripts
  - `db.php` — DB connection configuration (update credentials here)
  - `productform.php`, `productlist.php`, `productsave.php` — product CRUD
  - `blogform.php`, `bloglist.php`, `blogsave.php` — blog CRUD
  - `galleryform.php`, `gallerylist.php`, `gallerysave.php` — gallery CRUD
  - `aboutform.php`, `aboutlist.php`, `aboutsave.php` — about page CRUD
  - `uploads/` — stores uploaded media (subfolders: `blog/`, `gallery/`)
- `css/`, `js/`, `images/` — static assets for layout and UI
- `README.md` — this file

## Requirements

- PHP 7.0+ (or compatible 7.x / 8.x builds) with mysqli or PDO MySQL support
- MySQL or MariaDB
- A web server (Apache, Nginx) configured to serve PHP files

## Installation / Setup

1. Create a MySQL database and user.
2. Import the database dump:

	mysql -u <db_user> -p < database_name < a1sportx.sql

3. Update database credentials in `a1sportx_admin/db.php` to match your environment.
4. Place the project into your web root (for example `/var/www/html/a1sportx`) or configure a virtual host.
5. Ensure upload directories are writable by the web server user (for example `a1sportx_admin/uploads/`):

	sudo chown -R www-data:www-data a1sportx_admin/uploads
	sudo chmod -R 755 a1sportx_admin/uploads

6. Open the site in your browser (e.g., `http://localhost/a1sportx/`).

## Admin Panel

Access the admin panel at `a1sportx_admin/index.php` (the project includes simple admin scripts for managing content). The admin directory contains the forms, save endpoints and lists used by the back-office UI.

Important admin files:

- `a1sportx_admin/db.php` — DB connection parameters (required)
- `a1sportx_admin/productform.php` / `productsave.php` / `productlist.php`
- `a1sportx_admin/blogform.php` / `blogsave.php` / `bloglist.php`
- `a1sportx_admin/galleryform.php` / `gallerysave.php` / `gallerylist.php`

Note: The admin area in this template may use a simple/legacy auth mechanism. For production use, review and harden authentication and session handling.

## Important Configuration Points

- Database credentials: edit `a1sportx_admin/db.php`.
- File upload locations: `a1sportx_admin/uploads/` — ensure proper permissions and consider validating uploaded files.
- Error logs: PHP errors may be captured by `a1sportx_admin/error_log` or your server's PHP-FPM/Apache logs.

## Security Recommendations

- Do not deploy with default/example credentials.
- Validate and sanitize all user input on the server side.
- Limit uploaded file types and verify MIME types before storing.
- Move sensitive configuration outside of web root if possible.
- Use HTTPS in production.

## Troubleshooting

- Blank pages or PHP errors: enable display_errors in a dev environment or check server error logs.
- DB connection errors: confirm credentials and that MySQL is running; verify host and port.
- File uploads failing: check folder permissions and `upload_max_filesize` / `post_max_size` in php.ini.

## Contributing

This project is a template; contributions are welcome. Open an issue or submit a pull request with improvements, bug fixes, or modernization (for example migrating to PDO, improving authentication, or sanitizing inputs).

## License & Contact

This repository does not include a license file. Treat it as "no license specified" — contact the repository owner for usage permission or clarification.

If you need help with this codebase, contact the project maintainer (see repository owner/contact on your Git host).

---
Generated README — basic setup and file map for the a1sportx project.

## Preview in GitHub Codespaces (full PHP + MySQL runtime)

You can preview the site with a full PHP+MySQL setup using GitHub Codespaces (recommended for dynamic previews). This repository includes a devcontainer that starts a PHP + Apache container and a MySQL service. The devcontainer files are in `.devcontainer/`.

Steps to use (from GitHub UI):

1. Open the repository in GitHub and click **Code → Open with Codespaces → New codespace**.
2. Codespaces will start containers defined in `.devcontainer/docker-compose.yml` and mount the repository to `/workspace` inside the `workspace` service.
3. Once the Codespace starts, open the forwarded port `80` (the Codespaces UI will show a `Ports` / `Preview` option). The site will be available at the forwarded URL.

To import the sample database into the running MySQL container from within the Codespace terminal, run:

```bash
docker-compose -f .devcontainer/docker-compose.yml exec -T db mysql -u root -proot a1sportx < a1sportx.sql
```

Notes:
- Default MySQL credentials in the devcontainer: `root` / `root` (DB `a1sportx`).
- App DB user: `a1sportx` / `secret` (created by docker-compose).
- After import, reload the site preview.

If you want, I can also add an automatic import script that runs inside the devcontainer on creation. Would you like that? (yes/no)