# Laravel Kurulum Rehberi (Yeni Proje için)

## Varsayımlar
- Windows + PowerShell kullanıyorsun.
- Kaynak repo yolu: `C:\YazilimProjeler\kurye_031222025`.
- Yeni Laravel projesini `C:\YazilimProjeler\kurye-platform` altında oluşturacaksın.
- PHP (>=8.2) ve Composer kurulu.

## Kolay Yol: Otomatik Kurulum (setup-kurye-master.ps1)
- PowerShell’i yönetici olmadan aç.
- Komutlar:
```powershell
cd C:\YazilimProjeler\kurye_031222025
.\scripts\setup-kurye-master.ps1
```
- Script, `C:\YazilimProjeler\kurye-platform` altında Laravel 11 kurar, Master modül dosyalarını kopyalar, `php artisan migrate:fresh --seed` ve `php artisan test` komutlarını çalıştırmayı dener.
- Çıktıda `config/app.php` ve `app/Http/Kernel.php` için yapılması gereken manuel eklemeleri hatırlatır; bu adımları takip et.

## Adım Adım Komutlar (PowerShell)
1) Üst klasöre geç:
```powershell
cd C:\YazilimProjeler
```
Bu dizin, yeni Laravel projesinin oluşturulacağı kök klasör.

2) Laravel 11 projesini oluştur:
```powershell
composer create-project laravel/laravel kurye-platform "11.*"
```
Laravel iskeletini indirir ve `kurye-platform` klasörünü yaratır.

3) Yeni projeye gir:
```powershell
cd C:\YazilimProjeler\kurye-platform
```
Tüm sonraki komutları bu dizinde çalıştır.

4) `.env` dosyasını hazırla ve uygulama anahtarını üret:
```powershell
copy .env.example .env   # Eğer .env yoksa
php artisan key:generate
```
`key:generate` APP_KEY üretir; kopyalama işlemi sadece .env henüz yoksa yapılmalı.

5) Veritabanı ayarlarını yap ve migrate/seed çalıştır:
```powershell
# .env içindeki DB_ ayarlarını el ile güncelle (host, port, database, user, password)
php artisan migrate:fresh --seed
```
Önce `.env` içinde DB bilgilerini düzenle, sonra migrasyonlar ve seed işlemleri tek komutla çalışır.

6) Testleri çalıştır:
```powershell
php artisan test
```
Hazır kurulumun temel Feature testlerini ve birim testlerini doğrular.

## Mevcut Master Modül Dosyalarının Taşınması
Kaynak (bu repo) → Hedef (yeni Laravel projesi) kopyalamalarını aşağıdaki eşleşmelere göre yap. Gerekli dizinler yoksa oluşturabilirsin.

- `C:\YazilimProjeler\kurye_031222025\modules\Master\...` → `C:\YazilimProjeler\kurye-platform\modules\Master\...`
- `C:\YazilimProjeler\kurye_031222025\routes\master.php` → `C:\YazilimProjeler\kurye-platform\routes\master.php`
- `C:\YazilimProjeler\kurye_031222025\app\Http\Middleware\EnsureUserIsSuperAdmin.php` → `C:\YazilimProjeler\kurye-platform\app\Http\Middleware\EnsureUserIsSuperAdmin.php`
- `C:\YazilimProjeler\kurye_031222025\resources\views\layouts\master.blade.php` → `C:\YazilimProjeler\kurye-platform\resources\views\layouts\master.blade.php`
- `C:\YazilimProjeler\kurye_031222025\database\migrations\2025_12_03_000001_add_is_super_admin_to_users_table.php` → `C:\YazilimProjeler\kurye-platform\database\migrations\2025_12_03_000001_add_is_super_admin_to_users_table.php`
- `C:\YazilimProjeler\kurye_031222025\database\seeders\SuperAdminSeeder.php` → `C:\YazilimProjeler\kurye-platform\database\seeders\SuperAdminSeeder.php`
- `C:\YazilimProjeler\kurye_031222025\database\seeders\SystemModuleSeeder.php` → `C:\YazilimProjeler\kurye-platform\database\seeders\SystemModuleSeeder.php`
- `C:\YazilimProjeler\kurye_031222025\database\seeders\DatabaseSeeder.php` → `C:\YazilimProjeler\kurye-platform\database\seeders\DatabaseSeeder.php` (Master entegrasyonlu sürüm)
- `C:\YazilimProjeler\kurye_031222025\tests\Feature\MasterModule\...` → `C:\YazilimProjeler\kurye-platform\tests\Feature\MasterModule\...`

> Kopyalama sonrası `composer dump-autoload` gerekmez; Laravel 11’de PSR-4 autoload otomatik yüklenir, ancak gerekirse çalıştırabilirsin.

## `config/app.php` ve `app/Http/Kernel.php` Notları
Yeni Laravel projesinde varsayılan provider ve alias listelerini koru; yalnızca Master modül eklerini yap.

- `config/app.php` içindeki `providers` listesine şu satırı ekle:
```php
Modules\Master\Providers\MasterServiceProvider::class,
```
- `app/Http/Kernel.php` içindeki `$routeMiddleware` dizisine şu alias’ı ekle:
```php
'master.super_admin' => \App\Http\Middleware\EnsureUserIsSuperAdmin::class,
```
Değişikliklerden sonra `routes/master.php` içindeki rotalar bu alias ile korunmuş olur.
