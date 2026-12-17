# File Manager Pro

**WordPress root file manager for experienced site administrators.**

File Manager Pro v3.1.5 (by SRKPics) provides a WordPress admin interface for browsing and maintaining website files, including file and folder operations, file uploads, ZIP archive handling, search, text editing, and encrypted file revisions.

> **Security notice:** This is a high-privilege administrative tool. Full-access file editing can change `wp-config.php`, PHP files, plugins, themes, or WordPress core. Use only on websites you administer, protect administrator accounts with MFA, and take off-site backups first. Password verification and other controls do not eliminate the risk of compromising or breaking a site. An independent security audit and live compatibility testing are pending.

## Features

- Explore folders and files within the WordPress installation.
- Upload and download files, create folders and text files.
- Rename, copy, move, and delete eligible files and folders.
- Compress and extract ZIP archives (PHP ZipArchive required).
- Search, sort, and navigate files from the WordPress admin dashboard.
- Use administrator-verified text editing and encrypted revisions where authorized.
- View security activity records and restore supported file revisions.
- Select multiple files and folders for batch operations.

## Requirements

- WordPress 6.2 or later
- PHP 7.4 or later
- PHP ZipArchive for ZIP operations
- OpenSSL for encrypted revisions
- Administrator permissions and an appropriately configured WordPress installation

## Installation

1. Create a ZIP containing the `file-manager-pro/` plugin folder.
2. In WordPress, go to **Plugins → Add New Plugin → Upload Plugin**.
3. Upload the ZIP and activate it.
4. Open **File Manager Pro** in the admin dashboard.
5. For protected operations, complete administrator password verification when prompted.

## Safe usage

1. Back up the website files and database off-site before editing.
2. Restrict plugin access to trusted administrators and use MFA.
3. Test modifications on a staging site before production.
4. Review WordPress user accounts, plugin versions, and activity regularly.
5. Deactivate and remove the plugin when it is no longer needed.

## SEO / repository summary

**Suggested SEO title:** File Manager Pro for WordPress – Secure Admin File Manager & ZIP Tools

**Meta description:** Manage WordPress files and folders, upload and extract ZIP archives, edit text files with administrator verification, and track encrypted revisions using File Manager Pro.

**Suggested GitHub description:** WordPress file manager plugin with administrator-verified editing, ZIP compression/extraction, multi-file operations, activity logs and encrypted revisions.

**Suggested repository topics:** `wordpress`, `wordpress-plugin`, `file-manager`, `file-editor`, `zip-extraction`, `wordpress-admin`, `php`, `developer-tools`, `file-management`

## Version

- **3.1.5** – compact file cards, context actions, double-click opening and range selection.
- **3.1.4** – full-root editing, encrypted revisions and administrator password re-verification.

## License

GPL-2.0-or-later. See the plugin header and `readme.txt`.

## Disclaimer

This code is published as supplied, without a claim of independent security certification. Review and test the plugin before deploying on a live website.
