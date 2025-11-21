Inventory System (Laravel 12)

Quick setup after creating project:

1) Copy this project folder to your machine and install dependencies:

```powershell
Set-Location 'D:\...\inventory_system'
composer install
copy .env.example .env
php artisan key:generate
```

2) Configure `.env` database settings (`DB_CONNECTION`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).

3) Run migrations and seeders:

```powershell
php artisan migrate
php artisan db:seed
```

4) Serve the app:

```powershell
php artisan serve
```

Default seeded users:
- Admin: `admin@example.com` / `password`
- Gudang: `gudang@example.com` / `password`

Notes:
- Install Laravel Breeze for nicer auth UI (`composer require laravel/breeze --dev` then `php artisan breeze:install blade`) if desired.
- To enable advanced role/permission, install `spatie/laravel-permission` and update `App\Models\User` to use `HasRoles`.
