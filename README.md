# Flash Contacts - Aplikasi Manajemen Kontak Modern

Selamat datang di Flash Contacts! Ini adalah aplikasi manajemen kontak yang dibangun dengan CodeIgniter 4, HTMX, dan Bootstrap 5. Aplikasi ini menunjukkan pendekatan "flash" dalam pengembangan web dengan interaksi real-time, operasi CRUD yang seamless, dan antarmuka yang modern tanpa reload halaman tradisional.

## Fitur Utama

### 🚀 Core Functionality
- **CRUD Kontak Lengkap**: Tambah, baca, update, dan hapus kontak dengan mudah
- **Pencarian Real-time**: Cari kontak langsung saat mengetik (dengan delay 500ms)
- **Import/Export CSV**: Kelola data massal dengan dukungan file besar
- **Flash Messages**: Notifikasi sukses/error yang auto-dismiss
- **Responsive Design**: Interface mobile-first dengan Bootstrap 5

### ⚡ Advanced Features
- **Integrasi HTMX**: Update dinamis tanpa reload halaman
- **Modal Forms**: Form add/edit dengan Bootstrap modals
- **Validasi Lengkap**: Validasi client dan server-side dengan deteksi duplikat
- **Batch Processing**: Import bulk yang efisien dengan progress tracking
- **File Upload Handling**: Proses CSV aman dengan batasan ukuran

## Teknologi yang Digunakan

- **Backend**: CodeIgniter 4 (PHP 8.1+)
- **Frontend**: Bootstrap 5 + HTMX 2.0
- **Database**: MySQL/MariaDB
- **Testing**: PHPUnit 10.5
- **Build Tool**: Composer

## Cara Install

### Prerequisites
- PHP 8.1 atau lebih tinggi
- Composer
- MySQL/MariaDB
- Web server (Apache/Nginx) atau PHP built-in server

### Langkah-langkah Instalasi

1. **Install Dependencies**
   ```bash
   composer install
   ```

2. **Konfigurasi Environment**
   ```bash
   cp env .env
   # Edit file .env:
   CI_ENVIRONMENT = development
   app.baseURL = 'http://localhost:8080/'
   # Konfigurasi database settings
   ```

3. **Setup Database**
   ```bash
   # Buat database dan jalankan migrations
   php spark migrate
   ```

4. **Set Permissions**
   ```bash
   chmod -R 777 writable/
   ```

## Menjalankan Aplikasi

**Development Server:**
```bash
php spark serve
```

**Alternative (built-in PHP server):**
```bash
php -S localhost:8080 -t public
```

Aplikasi akan tersedia di `http://localhost:8080`

## Perintah Penting

### CodeIgniter CLI (Spark)
```bash
# Start development server
php spark serve

# Database migrations
php spark migrate
php spark migrate:rollback

# Buat komponen baru
php spark make:controller ControllerName
php spark make:model ModelName
php spark make:migration MigrationName

# Clear cache
php spark cache:clear
```

### Testing
```bash
# Run semua tests
composer test
# atau
phpunit

# Run test spesifik
phpunit tests/feature/ContactsTest.php
```

### Development Tools
```bash
# Update dependencies
composer update

# Install package baru
composer require package-name

# Generate autoloader
composer dump-autoload
```

## Struktur Project

```
/app/
├── Config/          # File konfigurasi
├── Controllers/     # Application controllers
│   └── Contacts.php # Controller utama manajemen kontak
├── Database/        # Database migrations dan seeds
├── Models/          # Data models
├── Views/           # View templates
│   ├── layout.php   # Template layout utama
│   └── contacts/    # View untuk kontak
│       ├── index.php      # Halaman utama kontak
│       ├── _rows.php      # Partial table rows
│       └── _edit_form.php # Modal edit form
├── Helpers/         # Custom helper functions
└── Filters/         # Request filters

/public/             # Web root directory
/writable/           # Writable directory untuk logs, cache, uploads
/tests/              # Test files
/vendor/             # Composer dependencies
```

## Konvensi Development

### Code Style
- Ikuti PSR-12 coding standards
- Gunakan nama variabel dan method yang meaningful
- Keep controllers thin, models focused on data logic
- Gunakan dependency injection where appropriate

### File Organization
- Controllers di `app/Controllers/`
- Models di `app/Models/`
- Views organized by feature di `app/Views/`
- Database migrations di `app/Database/Migrations/`

### HTMX Patterns
- Gunakan `hx-target` untuk specify update targets
- Gunakan `hx-swap-oob="true"` untuk flash messages
- Implement proper loading states dan error handling
- Return HTML fragments untuk AJAX requests

## Requirements Server

PHP versi 8.1 atau lebih tinggi diperlukan, dengan extensions berikut:

- [intl](http://php.net/manual/en/intl.requirements.php)
- [mbstring](http://php.net/manual/en/mbstring.installation.php)
- json (enabled by default - jangan dimatikan)
- [mysqlnd](http://php.net/manual/en/mysqlnd.install.php) jika menggunakan MySQL
- [libcurl](http://php.net/manual/en/curl.requirements.php) jika menggunakan HTTP\CURLRequest library

> [!WARNING]
> - End of life PHP 7.4: 28 November 2022
> - End of life PHP 8.0: 26 November 2023
> - Jika masih menggunakan PHP 7.4 atau 8.0, upgrade segera
> - End of life PHP 8.1: 31 Desember 2025

## Troubleshooting

### Common Issues
1. **Permission Errors**: Pastikan directory `writable/` writable (755 atau 777)
2. **Database Connection**: Check `.env` database settings
3. **HTMX Not Working**: Verify CDN links dan JavaScript console
4. **CSV Import Fails**: Check file format dan size limits

### Debug Mode
Enable debug mode di `.env`:
```ini
CI_ENVIRONMENT = development
```

### Logging
Check logs di `writable/logs/log-*.php` untuk error detail.

## Kontribusi

1. Ikuti existing code conventions
2. Write tests untuk new features
3. Update documentation
4. Gunakan meaningful commit messages
5. Test thoroughly sebelum submit changes

## License

MIT License - lihat LICENSE file untuk details.