# Versi dikunci sampai patch dan versi Alpine, supaya build hari ini dan bulan depan sama.
FROM php:8.5.14-cli-alpine3.25

# ekstensi PHP yang dibutuhkan Laravel + MySQL
RUN docker-php-ext-install pdo_mysql bcmath

# Composer disalin dari image resmi (versi dikunci)
COPY --from=composer:2.11.4 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

# 1) daftar dependensi DULU -> layer ini hanya diulang kalau composer.* berubah.
#    vendor/ tetap milik root: aplikasi cukup membacanya, tidak perlu mengubahnya.
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction

# 2) baru kodenya. --chown membuat berkas langsung milik www-data, sehingga
#    storage/ dan bootstrap/cache/ bisa ditulis tanpa menjalankan container sebagai root.
COPY --chown=www-data:www-data . .
RUN composer dump-autoload --optimize --no-dev --no-scripts

# Mulai dari sini semua perintah, termasuk CMD, berjalan sebagai www-data (uid 82, sudah ada di image php).
USER www-data
RUN mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache

# php -S bawaan hanya satu proses; beberapa worker supaya tidak antre.
# Laravel hanya menghormati variabel ini bila dipasang --no-reload.
ENV PHP_CLI_SERVER_WORKERS=4

# Port 8000 di atas 1024, jadi boleh dibuka oleh pengguna biasa.
EXPOSE 8000
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000", "--no-reload"]
