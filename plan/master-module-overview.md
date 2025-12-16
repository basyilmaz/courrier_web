# Master Modül Overview

- Bu repo, Master modülünün kaynak kodunu ve kurulum/tümleştirme dokümantasyonunu içerir. Tam bir Laravel uygulaması değildir; yeni bir Laravel 11 projesi oluşturup bu modülü taşımanız gerekir.
- Ayrıntılı kurulum ve taşıma adımları: `docs/laravel-setup-guide.md`.
- Manuel doğrulama senaryoları: `docs/master-module-smoke-tests.md`.
- Yapı analizi özeti: `docs/project-structure-report.md`.

## Kullanıcının Yapması Gerekenler
- `docs/laravel-setup-guide.md` içindeki adımlarla `C:\YazilimProjeler\kurye-platform` konumunda yeni bir Laravel 11 projesi kur.
- Bu repodaki Master modül dosyalarını yeni projedeki eşdeğer path’lere kopyala (modules, routes, middleware, blade layout, migration, seeders, Feature testleri).
- Yeni projede `config/app.php` provider listesine `Modules\Master\Providers\MasterServiceProvider::class` ekle; `app/Http/Kernel.php` içinde `master.super_admin` alias’ını `EnsureUserIsSuperAdmin::class` ile tanımla.
- Kopyalama ve konfigürasyon tamamlandıktan sonra yeni projede:
  - `php artisan migrate:fresh --seed`
  - `php artisan test`

## Master Modül Dosyaları (kaynak repo yolu)
- `modules/Master/module.json`
- `modules/Master/Providers/MasterServiceProvider.php`
- `modules/Master/Http/Controllers/AuditLogController.php`
- `modules/Master/Http/Controllers/MasterDashboardController.php`
- `modules/Master/Http/Controllers/SystemModuleController.php`
- `modules/Master/Http/Requests/SystemModuleRequest.php`
- `modules/Master/Models/AuditLog.php`
- `modules/Master/Models/SystemModule.php`
- `modules/Master/Database/migrations/2025_12_03_000010_create_system_modules_table.php`
- `modules/Master/Database/migrations/2025_12_03_000020_create_audit_logs_table.php`
- `resources/views/layouts/master.blade.php`
- `modules/Master/Resources/views/dashboard.blade.php`
- `modules/Master/Resources/views/audit/index.blade.php`
- `modules/Master/Resources/views/modules/index.blade.php`
- `routes/master.php`
- `app/Http/Middleware/EnsureUserIsSuperAdmin.php`
- `database/migrations/2025_12_03_000001_add_is_super_admin_to_users_table.php`
- `database/seeders/SuperAdminSeeder.php`
- `database/seeders/SystemModuleSeeder.php`
- `database/seeders/DatabaseSeeder.php` (Master entegrasyonlu)
- `tests/Feature/MasterModule/*`

## Codex ile Çalışma Akışı
- Bu repo üzerinde kodları güncelle, dokümantasyonu güncel tut.
- Yeni Laravel projesine taşıma yaparken dosya eşleşmelerini ve konfigürasyon eklerini kontrol et.
- Smoke testleri (`docs/master-module-smoke-tests.md`) yeni projede elle uygula; sonuçları gerektiğinde güncelle.
