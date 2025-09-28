# Sekretariat IBIK
**Sekretariat IBIK** | **Laravel 12** | **TailwindCSS** | **MySQL**

## System Requirements
- **PHP**: 8.2++
- **Composer**: Dependency manager untuk PHP
- **Node.js & NPM**: Untuk mengelola dependensi frontend
- **Database**: MySQL

## Langkah-langkah Instalasi

Berikut adalah panduan langkah demi langkah untuk mengklon dan menjalankan proyek ini:

1. **Kloning Repositori**
   ```bash
   git clone https://github.com/rregar/sekretariat_ibik.git

2. **Masuk ke Direktori**
   ```bash
   cd sekretariat_ibik

3. **Instal Dependensi PHP**
   ```bash
   composer install

4. **Instal Dependensi Frontend**
   ```bash
   npm install

5. **Salin File .env.example. ke .env**

6. **Konfigurasi Database di .env**
    ```bash
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=nama_database_anda
    DB_USERNAME=username_anda
    DB_PASSWORD=password_anda

7. **Generate Application Key**
    ```bash
    php artisan key:generate

8. **Jalankan Migrasi Database**
    ```bash
    php artisan migrate:fresh --seed

9. **Link Storage**
    ```bash
    php artisan storage:link

10. **Compile Frontend**
    ```bash
    npm run dev

11. **Jalankan Server Lokal**
    ```bash
    php artisan serve