---
description: How to deploy the Arise Laravel 10 application to cPanel
---

# Deploying Arise to cPanel

Follow these steps to successfully host your Laravel 10 application on cPanel with PHP 8.1.

## 1. Prepare Your Application Locally

Before uploading, ensure your application is optimized.

1.  **Clear Caches**:
    ```bash
    php artisan config:clear
    php artisan cache:clear
    php artisan view:clear
    ```
2.  **Optimize for Production**:
    ```bash
    composer install --optimize-autoloader --no-dev
    ```
3.  **Zip the Project**:
    Compress all files EXCEPT `node_modules`, `vendor`, and the `.git` folder.

## 2. Configure cPanel Environment

1.  **Set PHP Version**:
    - Go to **Select PHP Version** in cPanel.
    - Choose **PHP 8.1**.
    - Ensure extensions like `bcmath`, `ctype`, `fileinfo`, `json`, `mbstring`, `openssl`, `pcre`, `pdo`, `tokenizer`, `xml` are enabled.
2.  **Create Database**:
    - Use **MySQL Database Wizard**.
    - Create a database and user.
    - Assign all privileges and note the credentials.

## 3. Upload and Extract

1.  **Upload Zip**:
    - Use **File Manager** to upload your zip file to the root directory (outside `public_html` is safer, but inside is common for shared hosting).
2.  **Extract**:
    - Right-click and extract the files.
3.  **Run Composer Update (Optional but recommended if vendor missing)**:
    - If you didn't include `vendor`, use the cPanel **Terminal** or **SSH** to run `composer install`.

## 4. Configure .env and Link Storage

1.  **Update .env**:
    - Edit the `.env` file in File Manager.
    - Set `APP_ENV=production`, `APP_DEBUG=false`, and `APP_URL` to your domain.
    - Update `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD`.
2.  **Create Storage Link**:
    - Open cPanel Terminal and run:
      ```bash
      php artisan storage:link
      ```
    - *Note: If no terminal access, create a route in web.php to run `Artisan::call('storage:link')`.*

## 5. Handle the Public Folder

Laravel expects the web server to point to the `public/` directory.

- **Option A (If you can change Document Root)**:
  - In cPanel **Domains**, edit the Document Root to point to `/public_html/public`.
- **Option B (Shared Hosting Workaround)**:
  - Move everything from `public/` to `public_html/`.
  - Edit `index.php` in `public_html` and update the paths to `autoload.php` and `app.php`.

## 6. Run Migrations

Run production migrations via Terminal:
```bash
php artisan migrate --force
```

## 7. Final Check
Visit your domain to ensure everything is working!
