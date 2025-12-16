# Laravel Uygulamasına Entegrasyon Kılavuzu

## 1) Giriş
- Bu repo bir **modül kaynağı** deposudur; tam bir Laravel uygulaması değildir (artisan, bootstrap/app.php yok).
- İçerik: Master, Tenant, Customer, Courier, Shipment, Pricing modülleri + route dosyaları + seed/dokümantasyon.
- Kullanım: Modülleri ayrı bir Laravel 11 uygulamasına kopyalayıp orada çalıştırın.

## 2) Ön Koşullar
- PHP, Composer, Git
- Docker + Docker Compose
- Windows için PowerShell (Linux/macOS için bash örneği opsiyonel)

## 3) Adım 1 – Yeni Laravel Uygulamasını Kur
- Önerilen dizinler:
  - `C:\Projeler\kurye-modules` (bu repo)
  - `C:\Projeler\kurye-platform-app` (yeni Laravel uygulaması)
- Komutlar:
```powershell
cd C:\Projeler
composer create-project laravel/laravel kurye-platform-app
```
- Kurulum sonrası hedef uygulamada `artisan`, `bootstrap/app.php`, `config/app.php` oluşmuş olmalı.

## 4) Adım 2 – PostgreSQL Docker Container
- Bu repodaki `docker-compose.yml` örneğini kullanabilirsiniz (PostgreSQL portu 5437).
- İsterseniz aynı dosyayı hedef uygulama klasörüne kopyalayın ve çalıştırın:
```powershell
docker compose up -d db
```
- `.env` örnek ayarları (hedef Laravel uygulamasında):
```
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5437
DB_DATABASE=kurye_platform
DB_USERNAME=kurye_user
DB_PASSWORD=kurye_pass
```

## 5) Adım 3 – Modülleri Hedef Uygulamaya Kopyala
- Hedef: `kurye-platform-app`
- Kopyala:
  - `modules/` → `kurye-platform-app/modules/`
  - Route dosyaları → `kurye-platform-app/routes/`:
    - `master.php`, `tenant.php`, `tenant_customers.php`, `master_couriers.php`, `tenant_couriers.php`, `api_couriers.php`, `tenant_shipments.php`, `tenant_pricing.php`, `tenant_campaigns.php`
  - Seed dosyaları → `kurye-platform-app/database/seeders/` (çakışma varsa dikkatle birleştir):
    - `SuperAdminSeeder.php`, `SystemModuleSeeder.php`, `GeoZoneSeeder.php`, `GeoZoneMatrixSeeder.php`, vb.
  - Dokümantasyon (opsiyonel) → `kurye-platform-app/docs/`
- Hedefte var olan route dosyalarıyla çakışma riskine karşı kopyalamadan önce kontrol edin.

## 6) Adım 4 – config/app.php Düzenlemeleri
- Hedef uygulama `config/app.php` → `providers` listesine ekleyin:
```
Modules\Master\Providers\MasterServiceProvider::class,
Modules\Tenant\Providers\TenantServiceProvider::class,
Modules\Customer\Providers\CustomerServiceProvider::class,
Modules\Courier\Providers\CourierServiceProvider::class,
Modules\Shipment\Providers\ShipmentServiceProvider::class,
Modules\Pricing\Providers\PricingServiceProvider::class,
```
- Bu repo içindeki `config/app.php` içeriğini referans alarak birebir kopyalayabilirsiniz.

## 7) Adım 5 – Kernel ve Middleware Ayarları
- Hedef `app/Http/Kernel.php` → `$routeMiddleware` içine alias’lar:
```php
'master.super_admin' => \App\Http\Middleware\EnsureUserIsSuperAdmin::class,
'tenant.context' => \App\Http\Middleware\SetCurrentTenantFromRoute::class,
'tenant.member' => \App\Http\Middleware\EnsureUserBelongsToTenant::class,
```
- Laravel’in varsayılan `web` ve `api` gruplarını koruyun; sadece alias ekleyin.

## 8) Adım 6 – Route Dosyalarını Dahil Etme
- Hedef `routes/web.php` veya `RouteServiceProvider` içinden aşağıdaki dosyaları `require` edin:
```php
require base_path('routes/master.php');
require base_path('routes/tenant.php');
require base_path('routes/tenant_customers.php');
require base_path('routes/master_couriers.php');
require base_path('routes/tenant_couriers.php');
require base_path('routes/api_couriers.php');
require base_path('routes/tenant_shipments.php');
require base_path('routes/tenant_pricing.php');
require base_path('routes/tenant_campaigns.php');
```

## 9) Adım 7 – Migration ve Seed
- Hedef uygulama dizininde:
```powershell
php artisan key:generate
php artisan migrate:fresh --seed
```
- Seed içerikleri:
  - SuperAdminSeeder → `admin@local.test / password`
  - SystemModuleSeeder → temel modüller
  - GeoZoneSeeder + GeoZoneMatrixSeeder → İstanbul 9 zone + istanbul-demo tenant

## 10) Adım 8 – Testler
- Hedef uygulamada:
```powershell
php artisan test
```
- Master, Tenant, Customer, Courier, Shipment, Pricing modül testlerinin geçtiğini doğrulayın. Hata durumunda terminal çıktısı ve loglara bakın.

## 11) Sonuç
- Bu repo modül kaynağı olarak kalır; tüm artisan/migrate/test komutları **yalnızca** tam Laravel uygulamasında çalıştırılır.
- Aynı modül seti, benzer şekilde başka Laravel projelerine de kopyalanarak kullanılabilir.
